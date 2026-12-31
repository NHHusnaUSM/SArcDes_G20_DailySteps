# Performance module

Express mounts this router at `/performance`. Laravel forwards the signed-in user's bearer token from its server-side session.

| Endpoint | Who can use it | Response |
| --- | --- | --- |
| `GET /performance/students` | Teacher | Assigned learners with attempt count, object progress and average score |
| `GET /performance/report/:studentId` | Assigned teacher | Learner details, scores, dayparts, object breakdown and history |
| `POST /performance/result` | Learner | The saved result, including the score and points |

A missing or expired session returns 401. An incorrect role returns 403. A report for an unassigned or unknown learner returns 404.

## Save an attempt

Send an `attemptId` UUID and `durationSeconds` as a whole number from 0 to 86400. Use one of these two sets of additional fields.

- Guided object assessment uses numeric `routineId` and `objectId` plus `taps`, an ordered list of picture IDs including wrong choices. Use the IDs returned by `GET /activity/objects/:id`.
- Five-picture assessment uses `period`, `activityId`, `quizId` and `pictureIds` in the learner's chosen order.

The session identifies the learner. Activity checks the submitted sequence against the database. A correct guided tap advances the learner by one step. Repeated wrong taps on the current step count as separate mistakes, but only one step loses first-try credit. For the five-picture quiz, Activity checks each position.

A score is the rounded percentage of steps correct on the first try. A perfect attempt earns 10 points. Other attempts earn zero. The first save returns 201. Retry a failed network request with the same UUID and payload to retrieve the saved result with 200. A conflicting submission returns 409. Generate a new UUID when the learner chooses to try again.

## Read a report

The average score uses each rounded attempt score. First-try accuracy counts steps across all measured attempts. For example, two of three steps followed by four of four steps gives scores of 67% and 100%, an average of 84% and a first-try accuracy of 86%.

An object counts once after the learner completes its guided assessment. A routine counts once after all of its objects are complete. The report groups activities by their assigned daypart. Earlier results with only a correct or incorrect outcome remain in the history, attempt count and points total. They contribute no invented scores or timings.

## Database and tests

Import the shared `dailystep.sql` for a fresh database. From `DailySteps_Backend`, run `npm run seed` to add the catalogue, teacher assignments schema and `ATTEMPT_DETAILS` table. Existing records stay in place.

Each submission writes `ASSESSMENT_RESULTS`, `ATTEMPT_DETAILS` and `PERFORMANCE` in one transaction. The unique attempt ID prevents duplicate points, including simultaneous retries.

Run `node --test routes/performance/performance.test.js` from the backend and `php artisan test --filter=PerformanceTest` from the frontend. The tests use mocked data and close the temporary HTTP listener when finished.

Module owner: Luqman
