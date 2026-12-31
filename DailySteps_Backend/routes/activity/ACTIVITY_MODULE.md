# Activity module

Laravel loads the learner dashboard and lessons through the Express API. The browser posts answers to Laravel with CSRF protection. Express checks the learner session and validates the picture IDs against MySQL.

## Guided routines

See [the setup guide](../../../INTEGRATION.md) for database preparation and startup.

| GET request | Returned in the data field |
| --- | --- |
| `/activity/periods` | Ordered daily periods |
| `/activity/routines?period=morning` | Routine cards for one period |
| `/activity/routines/1` | Recognition cards for the selected routine |
| `/activity/objects/101` | Ordered steps, media, picture IDs and the next object |

The seed reads `routines.json` and links each assessed object to one activity and one guided quiz. Reuse neither routine IDs nor object IDs. Media paths start with `assets/`. Give each object three or four steps. To add a lesson, add the assets and catalogue entry, then run `npm run seed`. Existing entries are preserved. Changes to an existing lesson need an explicit migration.

[assessment.js](assessment.js) checks the guided sequence and calculates first-try credit. [Performance](../performance/PERFORMANCE_MODULE.md) saves the result, mistakes, timing and points. Only submissions to `POST /performance/result` write assessment data.

## Original five-picture quizzes

Assignment 1 puts object recognition and guided use in a single activity. Choose a period, then an activity. Show its objects, match each purpose to its object using `objectId`, teach the steps in order, then offer the picture quiz. A retry can request a fresh shuffle.

| Period | Activity ID | Title | Objects to recognise |
| --- | --- | --- | --- |
| morning | brush-teeth | Brush Teeth | Toothbrush, toothpaste, cup of water |
| afternoon | wash-hands | Wash Hands | Tap, soap, towel |
| evening | water-plants | Water Plants | Watering can, plant |
| night | prepare-for-bed | Prepare for Bed | Pyjamas, blanket, pillow |

These are the four prototype activities. All six endpoints require a valid learner session.

| GET request | Contents of `data` |
| --- | --- |
| `/activity/periods` | Four ordered entries with `id` and `title` |
| `/activity/activities?period=morning` | Summaries with `id`, `title` and `periods`. Omit the filter to list all activities once. |
| `/activity/activities/:activityId` | Summary plus `quizId`, `objectCount` and `stepCount` |
| `/activity/activities/:activityId/objects` | Cards with `id`, `name`, `image` and `audio` |
| `/activity/activities/:activityId/tutorial` | `activityId`, object `functions` and five `steps` with ID, one-based order, instruction, image and audio |
| `/activity/activities/:activityId/quiz` | `activityId`, `quizId`, `type`, `prompt` and five shuffled `pictures`. Each picture has only `id` and `image`. |

For example, `GET /activity/activities?period=morning` returns HTTP 200.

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

An empty, repeated or unknown period returns HTTP 400. A malformed activity ID returns 400 and an unknown valid ID returns 404. For example, `GET /activity/activities?period=today` returns the following error.

```json
{
  "error": {
    "code": "INVALID_PERIOD",
    "message": "Choose morning, afternoon, evening or night."
  }
}
```

## Integration

[server.js](../../server.js) loads dotenv once and mounts the prebuilt Express router. The old standalone preview and its unauthenticated `/api` endpoints have been retired.

```js
const activityRouter = require('./routes/activity/activity.routes')
app.use('/activity', activityRouter)
```

- [activity.routes.js](activity.routes.js) applies the shared learner guard and handles requests and JSON errors. Missing or expired sessions return 401. An authenticated teacher receives 403.
- [activity.service.js](activity.service.js) validates the period, slug and quiz attempt. It shuffles a copy of the tutorial pictures and omits the answer, instructions and scores from the quiz payload.
- [activity.db.js](activity.db.js) uses the same [pool](../../config/db.js) as [requireRole](../../middleware/requireRole.js). Activity owns `PERIODS`, `ACTIVITIES`, `ACTIVITY_PERIODS`, `ACTIVITY_OBJECTS`, `ACTIVITY_STEPS` and `QUIZZES`.
- Keep public activity IDs as slugs. Internal foreign keys use `ACTIVITIES.id` (BIGINT UNSIGNED). Performance links `ASSESSMENT_RESULTS.quiz_id` to `QUIZZES.id` (VARCHAR(128)) and `student_id` to `USERS.user_id` (CHAR(36)).
- The server-side `validateAttempt({ activityId, quizId, period, pictureIds })` method returns one boolean per position in `correctByPosition`. Performance owns scoring and saved attempts. The six GET endpoints never write results.

## Adding a five-picture activity

Use a unique lowercase hyphenated slug, a unique quiz ID and at least one period. Add ordered objects with names, purposes, descriptions and narration. Give each activity exactly five ordered steps with distinct opaque six-character picture IDs, instructions and descriptions. Include a quiz prompt and type. Insert new records in the shared database. The seed only inserts missing records, so apply specific updates for changes to existing rows.

Keep [content.json](content.json) in sync for the tests. The [HTTP suite](activity.routes.test.js) demonstrates adding Pack a Bag to two periods without changing the routes. [Service tests](activity.service.test.js) check retries and invalid pictures. [Database tests](activity.db.test.js) check the query interface. These tests run offline with database calls replaced by test data.

### Optional images and audio for the original quizzes

[content.json](content.json) is also the item-by-item brief for **11 object pictures and 20 step pictures**. The quiz reuses the step pictures. The starter data has no media paths. For each entry, use its `alt` as the illustration brief and its narration or instruction as the optional recording script. Review the wording and pictures with the instructors.

| Item | Laravel public path template | Optional field on that JSON item |
| --- | --- | --- |
| Object or step image | `/media/activities/{activityId}/{itemId}.webp` | `imageSrc` accepts webp, png or jpg |
| Spoken prompt | `/media/activities/{activityId}/{itemId}.mp3` | `audioSrc` accepts mp3, ogg or wav |

These templates describe planned paths. After Laravel serves each approved file, set its field to the actual root-relative path. The fixture tests check this path pattern. Missing or blank references become `null`. Display the name, instruction or alt description instead of a broken image. Keep the prompt text available and enable replay when audio is available. Test missing-file behaviour in Laravel too.
