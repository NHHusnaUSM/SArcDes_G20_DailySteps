


<?php $__env->startSection('title', 'My Students | DailySteps'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/performance/student.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="ds-performance-page py-4 py-md-5 flex-grow-1">

    <div class="container">

        
        <div class="ds-performance-header mb-4">

            <div>
                <span class="ds-performance-label">
                    TEACHER DASHBOARD
                </span>

                <h1 class="ds-performance-title">
                    My Students
                </h1>

                <p class="ds-performance-subtitle">
                    Welcome, <?php echo e($teacher['name']); ?>!
                    Monitor your students' learning progress here.
                </p>
            </div>

            <div class="ds-student-count">
                <i class="bi bi-people-fill"></i>
                <span><?php echo e(count($students)); ?> Students</span>
            </div>

        </div>


        
        <div class="ds-student-summary mb-4">

            <div class="ds-summary-card">
                <div class="ds-summary-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div>
                    <h3><?php echo e(count($students)); ?></h3>
                    <p>Assigned Students</p>
                </div>
            </div>

        </div>


        
        <div class="ds-student-section">

            <div class="ds-student-section-header">

                <div>
                    <h2>Student List</h2>
                    <p>Select a student to view their learning performance.</p>
                </div>

                <div class="ds-student-search">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="studentSearch"
                        placeholder="Search students..."
                    >
                </div>

            </div>


            <?php if(count($students) > 0): ?>

                <div class="row g-3" id="studentList">

                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                            $performance = $student['performance'];

                            $completed = $performance['completed_activities'] ?? 0;
                            $total = $performance['total_activities'] ?? 0;
                            $score = $performance['average_score'] ?? 0;

                            $progress = $total > 0
                                ? min(100, round(($completed / $total) * 100))
                                : 0;
                        ?>

                        <div
                            class="col-md-6 col-lg-4 student-item"
                            data-name="<?php echo e(strtolower($student['name'])); ?>"
                            data-email="<?php echo e(strtolower($student['email'])); ?>"
                        >

                            <a
                                href="<?php echo e(route('performance.student', ['id' => $student['id']])); ?>"
                                class="ds-student-card"
                            >

                                <div class="ds-student-card-top">

                                    <div class="ds-student-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <div class="ds-student-info">

                                        <h3><?php echo e($student['name']); ?></h3>

                                        <p><?php echo e($student['email']); ?></p>

                                    </div>

                                    <i class="bi bi-chevron-right ds-student-arrow"></i>

                                </div>


                                <div class="ds-student-progress">

                                    <div class="ds-progress-heading">
                                        <span>Learning Activities</span>

                                        <strong>
                                            <?php echo e($completed); ?>/<?php echo e($total); ?>

                                        </strong>
                                    </div>

                                    <div class="progress ds-progress-bar">

                                        <div
                                            class="progress-bar"
                                            role="progressbar"
                                            style="width: <?php echo e($progress); ?>%"
                                            aria-valuenow="<?php echo e($progress); ?>"
                                            aria-valuemin="0"
                                            aria-valuemax="100"
                                        ></div>

                                    </div>

                                </div>


                                <div class="ds-student-card-footer">

                                    <div>
                                        <i class="bi bi-clipboard-check"></i>
                                        <?php echo e($performance['assessment_attempts'] ?? 0); ?>

                                        Assessments
                                    </div>

                                    <div>
                                        <i class="bi bi-star-fill"></i>
                                        <?php echo e($score); ?>%
                                    </div>

                                </div>

                            </a>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>


                <div id="noSearchResults" class="ds-empty-state d-none">
                    <i class="bi bi-search"></i>
                    <h3>No students found</h3>
                    <p>Try searching with another name or email address.</p>
                </div>

            <?php else: ?>

                <div class="ds-empty-state">

                    <i class="bi bi-people"></i>

                    <h3>No Students Yet</h3>

                    <p>
                        Students who select you during registration
                        will appear here.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('studentSearch');
    const studentItems = document.querySelectorAll('.student-item');
    const noResults = document.getElementById('noSearchResults');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        studentItems.forEach(function (item) {

            const name = item.dataset.name || '';
            const email = item.dataset.email || '';

            const matches =
                name.includes(keyword) || email.includes(keyword);

            item.classList.toggle('d-none', !matches);

            if (matches) visibleCount++;
        });

        if (noResults) {
            noResults.classList.toggle(
                'd-none',
                visibleCount !== 0
            );
        }

    });

});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/performance/students/index.blade.php ENDPATH**/ ?>