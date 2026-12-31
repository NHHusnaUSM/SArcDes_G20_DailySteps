


<?php $__env->startSection('title', 'Student Performance | DailySteps'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/performance/student-performance.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="ds-performance-page py-4 py-md-5 flex-grow-1">

    <div class="container">

        
        <a href="<?php echo e(route('performance.students')); ?>" class="ds-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Student List
        </a>

        
        <div class="ds-detail-header mt-4 mb-4">

            <div class="ds-detail-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>
                <span class="ds-performance-label">
                    STUDENT PERFORMANCE
                </span>

                <h1><?php echo e($student['name']); ?></h1>

                <p><?php echo e($student['email']); ?></p>
            </div>

        </div>

        
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Overall Performance</h2>
                <p>A summary of the learner's learning activities and assessment results.</p>
            </div>

            <div class="row g-3">

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <h3><?php echo e($performance['completed_activities'] ?? 0); ?></h3>
                        <p>Completed Activities</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <h3><?php echo e($performance['assessment_attempts'] ?? 0); ?></h3>
                        <p>Assessment Attempts</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <h3><?php echo e($performance['average_score'] ?? 0); ?>%</h3>
                        <p>Average Score</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <h3><?php echo e($totalWrongTaps); ?></h3>
                        <p>Incorrect Taps</p>
                    </div>
                </div>

            </div>

            
            <div class="mt-4">

                <h3 class="ds-subsection-title">
                    First-Try Accuracy
                </h3>

                <?php if($totalQuestions > 0): ?>

                    <div class="d-flex justify-content-between mb-2">
                        <span>
                            <?php echo e($totalFirstTryCorrect); ?> of <?php echo e($totalQuestions); ?>

                            steps correct on the first try
                        </span>

                        <strong><?php echo e($firstTryPercentage); ?>%</strong>
                    </div>

                    <div class="progress ds-detail-progress">
                        <div
                            class="progress-bar"
                            style="width: <?php echo e($firstTryPercentage); ?>%"
                            role="progressbar"
                            aria-valuenow="<?php echo e($firstTryPercentage); ?>"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>

                <?php else: ?>

                    <p class="text-muted mb-0">
                        No completed assessment data available yet.
                    </p>

                <?php endif; ?>

            </div>

        </section>

        
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Learning Stages</h2>
                <p>Tracking the learner's progress through DailySteps.</p>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-eye-fill"></i>
                        </div>

                        <h3>Object Recognition</h3>

                        <span class="ds-stage-status">
                            Tracking not available yet
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-hand-index-thumb-fill"></i>
                        </div>

                        <h3>Object Usage</h3>

                        <span class="ds-stage-status">
                            Tracking not available yet
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-clipboard-check-fill"></i>
                        </div>

                        <h3>Assessment</h3>

                        <span class="ds-stage-status">
                            <?php echo e($performance['assessment_attempts'] ?? 0); ?>

                            attempts recorded
                        </span>
                    </div>
                </div>

            </div>

        </section>

        
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Performance by Time of Day</h2>

                <p>
                    Identify which daily routines may need additional practice.
                </p>
            </div>

            <?php if($weakestDaypart): ?>

                <div class="alert alert-warning mb-4">
                    <strong>
                        <i class="bi bi-exclamation-circle"></i>
                        Area to review:
                    </strong>

                    <?php echo e($weakestDaypart['label']); ?> has the lowest recorded
                    average assessment score
                    (<?php echo e($weakestDaypart['average_score']); ?>%).
                </div>

            <?php elseif(($performance['assessment_attempts'] ?? 0) === 0): ?>

                <p class="text-muted">
                    Complete an assessment to identify the learner's
                    performance across different dayparts.
                </p>

            <?php endif; ?>

            <div class="row g-3">

                <?php $__currentLoopData = $daypartAnalysis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $periodKey => $period): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <div class="col-md-6">

                        <div class="ds-period-card">

                            <div class="ds-period-heading">

                                <div class="ds-period-icon">
                                    <i class="bi <?php echo e($period['icon']); ?>"></i>
                                </div>

                                <div>
                                    <h3><?php echo e($period['label']); ?></h3>

                                    <p>
                                        <?php echo e($period['completed']); ?>

                                        of
                                        <?php echo e($period['total']); ?>

                                        routines completed
                                    </p>
                                </div>

                                <strong>
                                    <?php echo e($period['completion_percentage']); ?>%
                                </strong>

                            </div>

                            <div class="progress ds-detail-progress">

                                <div
                                    class="progress-bar"
                                    style="width: <?php echo e($period['completion_percentage']); ?>%"
                                    role="progressbar"
                                    aria-valuenow="<?php echo e($period['completion_percentage']); ?>"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>

                            </div>

                            <div class="mt-3">

                                <?php if($period['average_score'] !== null): ?>

                                    <p class="mb-1">
                                        <strong>
                                            Assessment average:
                                            <?php echo e($period['average_score']); ?>%
                                        </strong>
                                    </p>

                                    <p class="text-muted small mb-0">
                                        <?php echo e($period['assessment_attempts']); ?>

                                        assessment attempts
                                        &middot;
                                        <?php echo e($period['wrong_taps']); ?>

                                        incorrect taps
                                    </p>

                                <?php else: ?>

                                    <p class="text-muted small mb-0">
                                        No assessment records for this daypart yet.
                                    </p>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        </section>

        
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Learning Strengths and Areas for Improvement</h2>

                <p>
                    Identify routines and steps that may require additional support.
                </p>
            </div>

            
            <h3 class="ds-subsection-title">
                Routine and Object Performance
            </h3>

            <?php if(count($routineWeaknesses) > 0): ?>

                <div class="table-responsive">

                    <table class="table ds-history-table align-middle">

                        <thead>
                            <tr>
                                <th>Routine</th>
                                <th>Object</th>
                                <th>Attempts</th>
                                <th>Average Score</th>
                                <th>Steps with Mistakes</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $__currentLoopData = $routineWeaknesses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $routine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <tr>

                                    <td>
                                        <?php echo e($routine['routine_name']); ?>

                                    </td>

                                    <td>
                                        <?php echo e($routine['object_name']); ?>

                                    </td>

                                    <td>
                                        <?php echo e($routine['attempts']); ?>

                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo e($routine['average_score']); ?>%
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo e($routine['steps_with_mistakes']); ?>

                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </tbody>

                    </table>

                </div>

                <p class="text-muted small">
                    Lower average scores indicate routines that may need
                    more practice. Results are based on recorded assessments.
                </p>

            <?php else: ?>

                <div class="ds-empty-history">
                    <i class="bi bi-bar-chart"></i>
                    <p>No routine assessment analysis available yet.</p>
                </div>

            <?php endif; ?>

            <hr class="my-4">

            
            <h3 class="ds-subsection-title">
                Frequently Mistaken Steps
            </h3>

            <?php if(count($stepWeaknesses) > 0): ?>

                <div class="table-responsive">

                    <table class="table ds-history-table align-middle">

                        <thead>
                            <tr>
                                <th>Step Number</th>
                                <th>Total Mistakes</th>
                                <th>Assessments Affected</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $__currentLoopData = $stepWeaknesses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <tr>

                                    <td>
                                        Step <?php echo e($step['step']); ?>

                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo e($step['mistake_count']); ?>

                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo e($step['assessment_count']); ?>

                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </tbody>

                    </table>

                </div>

                <p class="text-muted small">
                    Step numbers are based on the assessment sequence.
                    The current assessment records do not yet store the
                    instruction text for each mistaken step.
                </p>

            <?php else: ?>

                <div class="ds-empty-history">
                    <i class="bi bi-check-circle"></i>
                    <p>
                        No step mistakes have been recorded in the available
                        assessment history.
                    </p>
                </div>

            <?php endif; ?>

        </section>

        
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Suggested Teaching Actions</h2>

                <p>
                    Suggested areas for the teacher to review based on
                    recorded learner performance.
                </p>
            </div>

            <?php $__currentLoopData = $recommendations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recommendation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="ds-activity-item mb-3">

                    <div class="ds-activity-icon">
                        <i class="bi bi-lightbulb-fill"></i>
                    </div>

                    <div class="ds-activity-info">

                        <h3>
                            <?php echo e($recommendation['title']); ?>

                        </h3>

                        <p>
                            <?php echo e($recommendation['description']); ?>

                        </p>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </section>

        
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Assessment History</h2>

                <p>
                    Review the learner's previous assessment attempts.
                </p>
            </div>

            <?php
                $assessmentHistory = $performance['assessment_history'] ?? [];
            ?>

            <?php if(count($assessmentHistory) > 0): ?>

                <div class="table-responsive">

                    <table class="table ds-history-table align-middle">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Daypart</th>
                                <th>Routine</th>
                                <th>Object</th>
                                <th>Score</th>
                                <th>First-Try Correct</th>
                                <th>Wrong Taps</th>
                                <th>Duration</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $__currentLoopData = array_reverse($assessmentHistory); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assessment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <tr>

                                    <td>
                                        <?php echo e($assessment['date'] ?? '-'); ?>

                                    </td>

                                    <td>
                                        <?php echo e(ucfirst($assessment['period'] ?? '-')); ?>

                                    </td>

                                    <td>
                                        <?php echo e($assessment['routine_name'] ?? '-'); ?>

                                    </td>

                                    <td>
                                        <?php echo e($assessment['object_name'] ?? '-'); ?>

                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo e($assessment['score'] ?? 0); ?>%
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo e($assessment['first_try_correct'] ?? 0); ?>

                                        /
                                        <?php echo e($assessment['total_questions'] ?? 0); ?>

                                    </td>

                                    <td>
                                        <?php echo e($assessment['wrong_taps'] ?? 0); ?>

                                    </td>

                                    <td>
                                        <?php echo e($assessment['duration_seconds'] ?? 0); ?>

                                        sec
                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="ds-empty-history">
                    <i class="bi bi-clipboard"></i>

                    <p>
                        No assessment records available yet.
                    </p>
                </div>

            <?php endif; ?>

        </section>

        
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Learning Activity History</h2>

                <p>
                    A record of the learner's completed daily routines.
                </p>
            </div>

            <?php
                $activityHistory = $performance['activity_history'] ?? [];
            ?>

            <?php if(count($activityHistory) > 0): ?>

                <div class="ds-activity-history">

                    <?php $__currentLoopData = array_reverse($activityHistory); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="ds-activity-item">

                            <div class="ds-activity-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <div class="ds-activity-info">

                                <h3>
                                    <?php echo e($activity['routine_name'] ?? 'Daily Routine'); ?>

                                </h3>

                                <p>
                                    <?php echo e(ucfirst($activity['period'] ?? '')); ?>

                                    &middot;
                                    <?php echo e($activity['date'] ?? '-'); ?>

                                </p>

                            </div>

                            <span class="ds-status-badge">
                                <?php echo e(ucfirst($activity['status'] ?? 'unknown')); ?>

                            </span>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            <?php else: ?>

                <div class="ds-empty-history">

                    <i class="bi bi-calendar-check"></i>

                    <p>
                        No learning activity records available yet.
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/performance/student-performance/index.blade.php ENDPATH**/ ?>