const { createHash } = require('node:crypto');
const db = require('../config/db');

function requireRole(requiredRole) {
  return async (req, res, next) => {
    const authorization = req.get('Authorization') || '';
    const match = /^Bearer ([a-f0-9]{64})$/i.exec(authorization);

    if (!match) {
      return res.status(401).json({
        error: { code: 'UNAUTHORIZED', message: 'Please log in.' }
      });
    }

    const tokenHash = createHash('sha256').update(match[1]).digest();

    try {
      const [rows] = await db.execute(
        `SELECT u.user_id, u.role
         FROM AUTH_SESSIONS AS s
         JOIN USERS AS u ON u.user_id = s.user_id
         WHERE s.token_hash = ? AND s.expires_at > UTC_TIMESTAMP()`,
        [tokenHash]
      );

      const user = rows[0];

      if (!user) {
        return res.status(401).json({
          error: { code: 'SESSION_EXPIRED', message: 'Please log in again.' }
        });
      }

      if (user.role !== requiredRole) {
        return res.status(403).json({
          error: { code: 'FORBIDDEN', message: 'Access denied for this role.' }
        });
      }

      req.user = user;
    } catch (error) {
      return res.status(500).json({
        error: { code: 'INTERNAL_ERROR', message: 'Unable to check access right now.' }
      });
    }

    next();
  };
}

module.exports = requireRole;

module.exports = requireRole;