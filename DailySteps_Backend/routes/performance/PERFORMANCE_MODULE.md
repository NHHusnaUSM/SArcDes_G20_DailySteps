# DailySteps - Performance Module

## Overview
The Performance Module records assessment results and
generates student performance reports.

Updated to comply with the DailySteps Backend Modularity
and Integration Standard.

## Technologies
- Node.js
- Express.js
- MySQL
- mysql2
- dotenv

## Module Structure

routes/performance/
- performance.routes.js: HTTP routes and validation
- performance.db.js: Database queries and business logic
- performance.sql: Standardized database schema
- performance.test.js: Standalone local test server
- PERFORMANCE_MODULE.md: Documentation

## Database Configuration

- Unified database: dailystep
- Shared connection: config/db.js
- Local configuration: .env
- Shareable configuration template: .env.example

The .env file must not be committed to GitHub.

Import the unified dailystep.sql before running the module.
Activity and user records must exist before recording results.

## Foreign Key Relationships

- ASSESSMENT_RESULTS.student_id references USERS.user_id.
- ASSESSMENT_RESULTS.quiz_id references QUIZZES.id.
- PERFORMANCE.result_id references ASSESSMENT_RESULTS.result_id.

Student IDs use CHAR(36) UUID values.

## Implemented Features

- Total completed activities
- Total points earned
- Completion percentage
- Success rate
- Progress over time
- Assessment history
- Performance reports
- Assessment result submission

## API Endpoints

### GET /api/performance/report/:studentId

Retrieves the performance report for an existing learner.

Example student UUID:

00000000-0000-4000-8000-000000000001

### POST /api/performance/result

Records a validated assessment result.

Example JSON request:

{
    "student_id": "00000000-0000-4000-8000-000000000001",
    "quiz_id": "prepare-for-bed-sequence",
    "is_correct": 1
}

## Standardized Errors

All error responses follow this structure:

{
    "error": {
        "code": "ERROR_CODE",
        "message": "Readable error message."
    }
}

Implemented error codes:
- INVALID_STUDENT_ID
- STUDENT_NOT_FOUND
- INVALID_ASSESSMENT_DATA
- QUIZ_NOT_FOUND
- INTERNAL_ERROR

## Scoring Rules

- Correct assessment: 10 points per successful attempt.
- Incorrect assessment: 0 points.
- Completed activities are counted without duplicates.
- Completion is measured against all available activities.
- Success rate is correct attempts divided by total attempts.

Scoring rules are provisional.

## Local Testing

From DailySteps_Backend, run:

npm install

node routes/performance/performance.test.js

The standalone test server runs on:

http://127.0.0.1:3001

Local dummy learner accounts and sample quiz records
must be available for testing.

## Testing Results

- Student 1 report: Passed
- Student 2 report: Passed
- Assessment submission and report update: Passed
- Invalid student ID: Passed
- Non-existent student: Passed
- Non-existent quiz: Passed
- Empty assessment history: Passed

## Quality Attributes

- Modularity: Independent feature folder.
- Extensibility: Supports additional quizzes and activities.
- Security: Environment-based database configuration.
- Reliability: Transactions for assessment submissions.
- Maintainability: Separated HTTP and database logic.
- Data integrity: Foreign keys and input validation.

## Backend Integration

Load dotenv before importing modules in server.js.

Register the Performance router:

const performanceRouter = require('./routes/performance/performance.routes');

app.use('/api/performance', performanceRouter);

The integrated backend uses port 3000.

The standalone test server is for local testing only.

Authentication and authorization must be connected before
exposing the endpoints to real users. The Activity backend
must provide validated assessment results rather than
trusting correctness submitted directly by learners.

Full system integration is pending.

## Developer

Luqman - Performance Module
