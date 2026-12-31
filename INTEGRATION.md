# Integration notes and checks

Follow the [Windows setup](README.md) first. The [Word handoff](docs/DailySteps-Integration.docx) explains the integration and the main issues we fixed.

## How the components connect

- The Express source came from `integration/backend-staging` at `7fde7d8`. The modular Laravel app came from `HUSNA:DailySteps_Frontend_updated` at `a3e24d6`. It runs from `DailySteps_Frontend` here.
- Laravel keeps the bearer token in its server-side session. Forms use CSRF protection. The module controllers call [DailyStepsApi](DailySteps_Frontend/app/Services/DailyStepsApi.php) with paths relative to the API address in Laravel configuration.
- Express mounts Authentication, Activity and Performance under one server. Each uses the shared MySQL pool. A learner sends picture IDs and timing. Express checks the session, grades the choices and writes the result, details and points in one transaction.
- Run `npm.cmd run seed` in the backend after setting up the baseline tables. It applies `integration.sql` and `routes/performance/attempts.sql`, preserves the original exercises and imports the guided lessons from `routes/activity/routines.json`. The new tables are `LEARNER_TEACHERS`, `ROUTINES`, `ROUTINE_ACTIVITIES` and `ATTEMPT_DETAILS`. An existing unassigned learner needs an explicit teacher assignment in the database.

## Run automated checks

With the project prepared, open PowerShell at the project root. The tests replace database or HTTP calls with controlled responses. Complete the live walkthrough as a separate check.

```powershell
$root = (Get-Location).Path
$env:NODE_PATH = "$root-tools\backend\node_modules"
Set-Location -LiteralPath .\DailySteps_Backend
npm.cmd test
Set-Location -LiteralPath "$root\DailySteps_Frontend"
php artisan route:list
php artisan test
php vendor/bin/pint --test app/Services app/Modules app/Http/Middleware routes/web.php routes/modules bootstrap/app.php config/services.php tests/Feature
```

For an optional build check, run `npm.cmd install --no-package-lock --ignore-scripts --no-audit --no-fund` and `npm.cmd run build` in the frontend folder.

## Walk through a lesson

1. Open Register. Choose Teacher and enter a name, email, classroom, the private invitation code and a password with 12 to 128 characters. Confirm the password. Register a second teacher with a different email for the assignment check.
2. Register a learner and choose the first teacher. The API derives the classroom from the teacher. Sign in as the learner.
3. Open Morning, then Brush Your Teeth. Listen to the object descriptions. Complete recognition and choose Toothbrush. Finish the three steps and start the assessment.
4. The cards are shuffled. Choose the **brushing** picture first, then **put toothpaste on the brush**, **brush**, and **clean teeth**. Wait for the saved score of 67%. Next Object opens Toothpaste. Try Again starts a new attempt. Retry Save sends the same attempt again if a save fails.
5. Return home, open Afternoon and Wash Your Hands. Finish recognition, choose Water, and follow the tutorial. Choose turn on tap, wet hands, rinse, turn off tap. Expect 100%.
6. Log out and sign in as the assigned teacher. Select the learner and refresh the report. For a learner with exactly these two attempts, expect 84% average score, 6 of 7 first-try steps (86%), one wrong tap, 10 points, two distinct objects and zero complete routines. Finish every object in one routine to complete that routine.
7. The other teacher should have no access to this learner. A learner cannot open the teacher list or report. A teacher cannot enter the learner dashboard or submit an assessment.

## API and tests

Authentication provides `/auth/register`, `/auth/login`, `/auth/logout`, `/auth/teachers` and `/auth/me`. Protected API requests require a bearer session. Laravel handles CSRF on form submissions and sends the learner's selected picture IDs to Express. A missing or expired session returns 401, a wrong role returns 403 and a report outside the teacher's assignment returns 404.

See [Activity](DailySteps_Backend/routes/activity/ACTIVITY_MODULE.md) and [Performance](DailySteps_Backend/routes/performance/PERFORMANCE_MODULE.md) for routes, grading and retry behaviour. The automated suites use simulated API or database responses. Use the walkthrough with an isolated database to test persistence.
