const { after, before, test } = require('node:test');
const assert = require('node:assert/strict');
const { once } = require('node:events');
const { createHash, randomUUID } = require('node:crypto');
const express = require('express');
const argon2 = require('argon2');
const db = require('../../config/db');
const service = require('./auth.service');
const router = require('./auth.routes');

let server;
let origin;
const teacherId = randomUUID();
const account = { name: 'Sample', email: 'sample@example.invalid', password: randomUUID() };

before(async () => {
  const app = express();
  app.use(express.json());
  app.use('/auth', router);
  server = app.listen(0, '127.0.0.1');
  await once(server, 'listening');
  origin = 'http://127.0.0.1:' + server.address().port + '/auth';
});

after(() => server.close());

function register(fields) {
  return fetch(origin + '/register', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ ...account, ...fields })
  });
}

test('Teacher signup needs a configured invitation as well as the teacher role', async t => {
  const oldCode = process.env.TEACHER_REGISTRATION_CODE;
  t.after(() => {
    if (oldCode === undefined) delete process.env.TEACHER_REGISTRATION_CODE;
    else process.env.TEACHER_REGISTRATION_CODE = oldCode;
  });
  const save = t.mock.method(service, 'register', async () => ({ user_id: teacherId, role: 'teacher' }));
  const teacher = { role: 'teacher', classroom: 'Room 1', invitation_code: randomUUID() };
  delete process.env.TEACHER_REGISTRATION_CODE;
  assert.equal((await register(teacher)).status, 403);
  process.env.TEACHER_REGISTRATION_CODE = teacher.invitation_code;
  assert.equal((await register({ ...teacher, invitation_code: '' })).status, 403);
  assert.equal((await register({ ...teacher, invitation_code: randomUUID() })).status, 403);
  assert.equal(save.mock.callCount(), 0);
  assert.equal((await register(teacher)).status, 201);
  assert.equal(save.mock.callCount(), 1);
});

test('Registration checks fields and reports a missing teacher or duplicate email', async t => {
  const save = t.mock.method(service, 'register', async () => null);
  const learner = { assigned_teacher_id: teacherId };
  for (const fields of [{ role: 'other' }, { assigned_teacher_id: '' }, { password: 'a'.repeat(11) },
    { password: 'b'.repeat(129) }, { name: 'a'.repeat(121) }, { type_of_disability: 'a'.repeat(121) }]) {
    assert.equal((await register({ ...learner, ...fields })).status, 400);
  }
  assert.equal(save.mock.callCount(), 0);
  assert.equal((await (await register(learner)).json()).error.code, 'INVALID_TEACHER');
  save.mock.mockImplementation(async () => { throw Object.assign(new Error(), { code: 'ER_DUP_ENTRY' }); });
  const duplicate = await register(learner);
  assert.equal(duplicate.status, 409);
  assert.equal((await duplicate.json()).error.code, 'EMAIL_IN_USE');
});

test('Learner signup uses the assigned classroom and commits both rows together', async t => {
  const events = [];
  const connection = {
    beginTransaction: async () => events.push('begin'),
    execute: async (sql, values) => {
      if (sql.includes('FROM USERS')) {
        assert.match(sql, /role = 'teacher'/);
        assert.deepEqual(values, [teacherId]);
        return [[{ classroom: 'Room 2' }]];
      }
      events.push(values);
    },
    commit: async () => events.push('commit'),
    rollback: async () => events.push('rollback'),
    release: () => events.push('release')
  };
  t.mock.method(db, 'getConnection', async () => connection);
  const user = await service.register({
    ...account, role: 'learner', assigned_teacher_id: teacherId, classroom: 'Ignored',
    type_of_disability: 'Visual, Hearing'
  });
  const [start, row, assignment, commit, release] = events;
  assert.deepEqual([start, commit, release], ['begin', 'commit', 'release']);
  assert.equal(row[0], user.user_id);
  assert.ok(await argon2.verify(row[3], account.password));
  assert.deepEqual(row.slice(4), ['learner', 'Room 2', 'Visual, Hearing']);
  assert.deepEqual(assignment, [user.user_id, teacherId]);
});

test('Login stores only a token digest and logout revokes that same session', async t => {
  const hash = await argon2.hash(account.password);
  const user = { user_id: teacherId, name: account.name, email: account.email, role: 'teacher', classroom: 'Room 1' };
  const calls = [];
  t.mock.method(db, 'execute', async (sql, args) => {
    if (sql.includes('FROM USERS')) return [[{ ...user, password_hash: hash }]];
    calls.push({ sql, args });
  });
  assert.equal(await service.login(account.email, randomUUID()), null);
  const { token, ...profile } = await service.login(account.email, account.password);
  assert.deepEqual(profile, user);
  assert.match(token, /^[0-9a-f]{64}$/);
  const res = await fetch(origin + '/logout', { method: 'POST', headers: { Authorization: 'Bearer ' + token } });
  assert.equal(res.status, 204);
  const digest = createHash('sha256').update(token).digest();
  assert.match(calls[0].sql, /INSERT INTO AUTH_SESSIONS/);
  assert.deepEqual(calls[0].args, [digest, teacherId]);
  assert.match(calls[1].sql, /DELETE FROM AUTH_SESSIONS/);
  assert.deepEqual(calls[1].args, [digest]);
});
