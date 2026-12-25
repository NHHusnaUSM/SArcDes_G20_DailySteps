# DailySteps - Performance Module

## Overview
The Performance Module tracks student assessment results,
learning progress and performance statistics.

## Technologies
- Node.js
- Express.js
- MySQL
- mysql2
- XAMPP

## Implemented Features
- Total completed activities
- Total points earned
- Completion percentage
- Success rate
- Progress over time
- Assessment history
- Student performance report
- Assessment result submission

## Database Setup
1. Start Apache and MySQL using XAMPP.
2. Create a database named dailysteps_performance.
3. Import DailySteps_Activity.sql first.
4. Import DailySteps_Performance.sql into the same database.

### Database Tables
- assessment_results
- performance

Foreign key relationships:
- assessment_results.quiz_id references quizzes.id.
- performance.result_id references assessment_results.result_id.

## Installation

Run the following commands inside DailySteps_Backend:

npm install
node performance-test.js

The standalone test server runs at:
http://127.0.0.1:3001

## API Endpoints

### GET /api/performance/report/:studentId

Retrieves the performance report for a student.

Example:
http://127.0.0.1:3001/api/performance/report/1

Returns:
- Total activities
- Completed activities
- Total points
- Completion percentage
- Total attempts
- Correct answers
- Success rate
- Progress over time
- Assessment history

### POST /api/performance/result

Records a new assessment result and awards points.

Example JSON request:

{
    "student_id": 1,
    "quiz_id": "prepare-for-bed-sequence",
    "is_correct": 1
}

## Scoring Rules
- Correct answer: 10 points
- Incorrect answer: 0 points
- Completed activities are counted without duplicates.
- Completion percentage = completed activities / total activities x 100.
- Success rate = correct answers / total attempts x 100.

## Quality Attributes
- Modularity: Separate database and API route files.
- Extensibility: Supports additional activities and quizzes.
- Reliability: Database transactions for assessment submissions.
- Maintainability: Organised code and documented API endpoints.
- Data integrity: Foreign keys and input validation.

## Testing Results
- Student 1 performance report: Passed
- Student 2 performance report: Passed
- Assessment result submission: Passed
- Automatic performance updates: Passed
- Invalid student ID handling: Passed
- Non-existent quiz handling: Passed
- Empty assessment history: Passed

## Integration Notes
- The Activity Module must provide validated assessment results.
- The Laravel frontend can retrieve performance reports using the API.
- The integration team must register the performance routes in server.js.
- The current database contains dummy assessment records.
- Authentication and student foreign key integration are pending.
- The current scoring rules are provisional.
- The standalone API is intended for local development and testing only.

## Developer
Luqman - Performance Module
