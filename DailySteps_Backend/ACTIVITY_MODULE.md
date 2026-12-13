# DailySteps Activity Module

The Activity module supplies learning content and checks picture order. It exposes six read-only Express routes for development. The preview has **no login**, listens only on this PC and stores no learner data. The shared server, scoring, attempt history, Laravel pages and media stay with their owners.

## Run it on Windows

Open PowerShell in the repository root on the existing `TIUN` checkout. Check the branch before continuing.

```powershell
git branch --show-current
Set-Location .\DailySteps_Backend
node -v
npm.cmd -v
npm.cmd ls --depth=0
node --test
node .\activity\dev.js
```

The tested versions were Node.js 24.11.1, npm 11.6.2 and Express 5.3.0. If Node or npm is missing, install the [Node.js LTS Windows installer](https://nodejs.org/en/download) with npm included, reopen PowerShell and repeat the version checks. The backend uses CommonJS and npm. Express declares Node 18 or newer. Use Node 24 to reproduce the tests.

This checkout already includes Express. If `node_modules` is absent in a clean copy, run `npm.cmd ci --ignore-scripts` in `DailySteps_Backend` before testing. Avoid running `npm ci` over the tracked dependency folder because it replaces that folder. The existing `npm test` script is a placeholder. Use `node --test` here.

Open [the period menu data](http://127.0.0.1:3000/api/periods) in a browser. Keep the preview running and try the following in a second PowerShell window. Stop the preview with Ctrl+C. The preview requires neither PHP nor MySQL.

```powershell
$api = 'http://127.0.0.1:3000/api'
(Invoke-RestMethod "$api/periods").data
(Invoke-RestMethod "$api/activities?period=morning").data
$activity = "$api/activities/brush-teeth"
(Invoke-RestMethod $activity).data
(Invoke-RestMethod "$activity/objects").data | ConvertTo-Json -Depth 5
(Invoke-RestMethod "$activity/tutorial").data.steps | Select-Object order, instruction
(Invoke-RestMethod "$activity/quiz").data.pictures | ConvertTo-Json -Depth 5
```

## Learning flow and API

Assignment 1 puts object recognition and guided use in a single activity. Choose a period, then an activity. Show its objects, match each purpose to its object using `objectId`, teach the steps in order, then offer the picture quiz. A retry can request a fresh shuffle.

| Period | Activity ID | Title | Objects to recognise |
| --- | --- | --- | --- |
| morning | brush-teeth | Brush Teeth | Toothbrush, toothpaste, cup of water |
| afternoon | wash-hands | Wash Hands | Tap, soap, towel |
| evening | water-plants | Water Plants | Watering can, plant |
| night | prepare-for-bed | Prepare for Bed | Pyjamas, blanket, pillow |

These are the four prototype activities. The following routes and payloads are proposed for team review.

| GET request | Contents of `data` |
| --- | --- |
| `/api/periods` | Four ordered entries with `id` and `title` |
| `/api/activities?period=morning` | Summaries with `id`, `title` and `periods`. Omit the filter to list all activities once. |
| `/api/activities/:activityId` | Summary plus `quizId`, `objectCount` and `stepCount` |
| `/api/activities/:activityId/objects` | Cards with `id`, `name`, `image` and `audio` |
| `/api/activities/:activityId/tutorial` | `activityId`, object `functions` and five `steps` with ID, one-based order, instruction, image and audio |
| `/api/activities/:activityId/quiz` | `activityId`, `quizId`, `type`, `prompt` and five shuffled `pictures`. Each picture has only `id` and `image`. |

For example, `GET /api/activities?period=morning` returns HTTP 200.

```json
{
  "data": [
    { "id": "brush-teeth", "title": "Brush Teeth", "periods": ["morning"] }
  ]
}
```

The first card in the Brush Teeth `objects` response shows how to handle missing media.

```json
{
  "id": "toothbrush",
  "name": "Toothbrush",
  "image": { "alt": "A blue toothbrush with soft white bristles.", "src": null },
  "audio": { "text": "This is a toothbrush.", "src": null }
}
```

An empty, repeated or unknown period returns HTTP 400. A malformed activity ID returns 400 and an unknown valid ID returns 404. For example, `GET /api/activities?period=today` returns the following error.

```json
{
  "error": {
    "code": "INVALID_PERIOD",
    "message": "Choose morning, afternoon, evening or night."
  }
}
```

## Architecture and storage

The design follows the Group 20 Assignment 1 report, especially the logical and process views on PDF pages 5–8 and the development and physical views on pages 9–11. At commit `c90ae68` the server and three backend route files were empty. Laravel had a welcome page and framework migrations with SQLite in its example configuration. There was no Activity schema or existing API contract.

```text
DailySteps_Backend/
  routes/activity.js              Express routes and JSON errors
  activity/
    content.json                  Four activities and their media manifest
    repository.js                 Periods, content checks and temporary in-memory lookup
    service.js                    Learning phases, shuffle and server-side validation
    dev.js                        Standalone local preview
  test/
    activity-http.test.js         HTTP workflow and fifth activity
    activity-service.test.js      Media, validation and Performance contract
  ACTIVITY_MODULE.md              This guide
```

The router calls a service. The service accepts a repository with `list(period)` and `findById(id)`, which may return promises. An omitted period returns all activities. A missing ID returns `undefined` or `null`. Return records in the same shape as the JSON, with five unique steps sorted in teaching order. A MySQL adapter can replace the fixture via `createActivityService(repository)`.

**MySQL proposal for review.** Keep a numeric key for `activities` and a unique public slug for API lookups. Give each activity one `quizzes` row with a unique string quiz ID and a unique activity foreign key. Store object fields in `activity_objects` and steps in `activity_steps` with a unique picture ID and unique position per activity. Keep the optional image and audio paths alongside each item. Performance owns attempt records.

Figure 2 assigns each activity to one routine. Each shipped example has one period. If the team approves reuse, a `routine_activities(routine_id, activity_id)` table with a unique pair can place the same definition in several routines. Preserve the selected period on each attempt. Confirm the mapping from public slug to numeric Performance activity ID with Luqman. No migrations have been applied.

## Add content and supply media

1. Add one record to [activity/content.json](activity/content.json). Give it a unique lowercase hyphenated `id`, a short `title`, one or more distinct `periods` and a unique `quizId`. Use one period per activity until the group approves reuse.
2. Add at least one entry to `objects`. Give each an `id`, `name`, short `purpose`, visual description in `alt` and spoken label in `narration`.
3. Write exactly five `steps` in teaching order. Each needs an `id`, an `instruction` that also serves as narration, and an `alt` description of the action. Use stable, non-sequential six-character IDs matching `[a-f][a-f0-9]{5}` such as `dc710b`. Keep all item IDs unique within the activity. Avoid numbers or words in picture descriptions that give away the position.
4. Leave `imageSrc` and `audioSrc` absent until files are ready. Restart the preview, run `node --test` and check the new activity through its period, objects, tutorial and quiz endpoints. Adding content requires no route or service changes.

### Media manifest for Husna

[content.json](activity/content.json) is also the item-by-item brief for **11 object pictures and 20 step pictures**. The quiz reuses the step pictures. All media are pending. For each entry, use its `alt` as the illustration brief and its narration or instruction as the optional recording script. Review the wording and pictures with the instructors.

| Item | Laravel public path template | Optional field on that JSON item |
| --- | --- | --- |
| Object or step image | `/media/activities/{activityId}/{itemId}.webp` | `imageSrc` accepts webp, png or jpg |
| Spoken prompt | `/media/activities/{activityId}/{itemId}.mp3` | `audioSrc` accepts mp3, ogg or wav |

These templates describe planned paths. After Laravel serves each approved file, set its field to the actual root-relative path. The backend validates the path pattern only. Missing or blank references become `null`. Display the name, instruction or alt description instead of a broken image. Keep the prompt text available and enable replay when audio is available. Test missing-file behaviour in Laravel too.

## Integration handoff

- **Taufiq** can mount the router once under `/api` in the shared Express app after the group's access checks. The preview already mounts it separately. Stop the preview before starting another server on port 3000. The repository tracks `node_modules`. Consider a separate group-reviewed cleanup and ignore rule.
- **Leen** supplies authenticated learner identity and role checks. This preview has neither. Use synthetic records for integration.
- **Husna** can forward requests from Laravel to Node, serve the media and keep recognition and usage together. Provide tap selection, undo and audio replay. Do not require dragging. Check touch controls, text alternatives and audio with representative learners and devices.
- **Luqman** can use the service below in the backend, decide scoring with the team and save each attempt separately. Resolve learner identity from login. Keep submitted scores and answer keys out of the client contract.

Proposed server wiring for Taufiq, where `app` is the shared Express app, is shown below. These lines have not been added to `server.js`.

```js
const { createActivityRouter } = require('./routes/activity')
const { createActivityService } = require('./activity/service')
const activities = createActivityService()
app.use('/api', createActivityRouter(activities))
```

### Server-only quiz contract

A future Performance handler can call `await activities.validateAttempt(submission)`. Pass the chosen `activityId`, `quizId`, `period` and the five `pictureIds` in the learner's chosen order. The validator rejects mismatched quizzes or periods and requires each picture exactly once. It returns those four fields plus `correctByPosition`, an array of five booleans. See the [dummy handler and retry test](test/activity-service.test.js).

The tutorial array is the single source of order. The quiz shuffles a copy, retries a fully ordered shuffle, and omits step numbers, instructions, correctness and scoring fields. Learners can revisit the tutorial and recognise the same pictures. The quiz endpoint omits an explicit key, but this is a learning exercise with an openly available tutorial.

Assignment 1 shows a 0–5 star range. **One star per correct position still needs team approval.** This module exposes no submission route, awards no stars and stores no attempts.

## Evidence for the two selected areas

On 14 December 2026, `node --test` in `DailySteps_Backend` passed **14 tests with 0 failures and 0 skips** on Windows. The local preview also returned HTTP 200 on all six GET routes and HTTP 400 on an invalid period.

| Area | What the tests demonstrate | What still needs review |
| --- | --- | --- |
| Usability / Accessibility | All four learning flows, 11 object descriptions, 20 ordered steps, prompt text and missing media fallbacks. Each quiz has five shuffled pictures with descriptions. | Actual illustrations, playback, touch interaction and learner comprehension require UI testing. |
| Modularity / Extensibility | The [HTTP suite](test/activity-http.test.js) injects a fifth activity, Pack a Bag, into two periods without changing core code. It checks lookup, tutorial, quiz and validation. A dummy Performance consumer handles repeat attempts. | Agree on the persistence schema, multi-period placement and scoring contract. |

For a short demo, show the Brush Teeth card, compare its ordered tutorial with the shuffled quiz, then run `node --test --test-name-pattern="fifth activity"` and inspect the extra record in the HTTP test. Pack a Bag exists only in that test.

**Group review.** Assignment 2, page 2, requires at least four demonstrated quality attributes for the prototype. It lists the two pairs above as two numbered examples. Confirm with the lecturer how the group should count them. This module covers the two requested areas only.
