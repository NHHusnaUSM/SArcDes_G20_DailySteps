


<?php $__env->startSection('title', 'Daily Routines'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $period = strtolower($period);

    $periodEmoji = match ($period) {
        'morning' => '☀️',
        'afternoon' => '🌤️',
        'evening' => '🌅',
        'night' => '🌙',
        default => '🗺️',
    };
?>

<div class="ds-sky-bg ds-theme-<?php echo e($period); ?> py-4 py-md-5 flex-grow-1">

    <div class="container position-relative routine-container">

        
        <div class="text-center mb-4 mb-md-5">
            <span class="ds-pill">
                <span><?php echo e($periodEmoji); ?></span>
                <span class="text-capitalize"><?php echo e($period); ?> Routine</span>
            </span>
        </div>

        
        <div class="routine-path-wrapper">

            <svg
                id="winding-trail-svg"
                class="winding-trail-svg"
                aria-hidden="true"
            >
                <path id="winding-trail-shadow" class="trail-shadow"></path>
                <path id="winding-trail-line" class="trail-line"></path>
            </svg>

            <div class="routine-path" id="routine-path">

                <?php $__empty_1 = true; $__currentLoopData = $dailyRoutines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $routine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <div class="routine-stop">

                        
                        <a
                            href="<?php echo e(route('activity.objects', ['id' => $routine['id']])); ?>"
                            onclick="playRoutineVoiceAndGo(
                                event,
                                this.href,
                                '<?php echo e(asset('assets/audio/routines/' . $routine['id'] . '.mp3')); ?>'
                            )"
                            class="text-decoration-none d-block h-100"
                        >
                            <div class="card ds-card routine-card text-center h-100">

                                
                                <div class="step-bubble-badge">
                                    <?php echo e($index + 1); ?>

                                </div>

                                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">

                                    
                                    <div class="routine-icon-bubble mb-3">

                                        <?php if(!empty($routine['animation'])): ?>

                                            <dotlottie-player
                                                src="<?php echo e(asset('assets/lottie/routines/' . $routine['animation'])); ?>"
                                                background="transparent"
                                                speed="1"
                                                class="routine-lottie"
                                                loop
                                                autoplay
                                            ></dotlottie-player>

                                        <?php else: ?>
                                            <?php echo e($routine['icon'] ?? '⭐'); ?>

                                        <?php endif; ?>

                                    </div>

                                    <h4 class="fw-bold mb-1 routine-title">
                                        <?php echo e($routine['name']); ?>

                                    </h4>

                                    <p class="ds-subtext small mb-3">
                                        <?php echo e($routine['description']); ?>

                                    </p>

                                    
                                    <span class="btn-bubble-play">
                                        <span>Let's Play</span>

                                        <svg
                                            class="play-chevrons"
                                            viewBox="0 0 36 24"
                                            fill="none"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="M3 4L13 12L3 20H10L20 12L10 4H3Z"
                                                fill="currentColor"
                                            />
                                            <path
                                                d="M16 4L26 12L16 20H23L33 12L23 4H16Z"
                                                fill="currentColor"
                                            />
                                        </svg>
                                    </span>

                                </div>
                            </div>
                        </a>

                        
                        <button
                            type="button"
                            class="routine-sound-btn"
                            onclick="playRoutineVoiceOnly(
                                event,
                                '<?php echo e(asset('assets/audio/routines/' . $routine['id'] . '.mp3')); ?>'
                            )"
                            aria-label="Listen to <?php echo e($routine['name']); ?>"
                            title="Tap to listen"
                        >
                            <i class="bi bi-volume-up-fill"></i>
                        </button>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <div class="text-center py-5 w-100 routine-empty">
                        <h4 class="ds-heading">
                            No routines available yet.
                        </h4>

                        <p class="ds-subtext">
                            Please check again later!
                        </p>
                    </div>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link
    rel="stylesheet"
    href="<?php echo e(asset('assets/css/activity/routines.css')); ?>"
>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script
    src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
    type="module"
></script>

<script src="<?php echo e(asset('assets/js/activity/routines.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/activity/routines/index.blade.php ENDPATH**/ ?>