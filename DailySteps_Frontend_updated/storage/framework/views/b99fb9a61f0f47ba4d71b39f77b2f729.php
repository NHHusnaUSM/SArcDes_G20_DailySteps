


<?php $__env->startSection('title', 'Assessment'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/activity/assessment.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="ds-sky-bg py-4 py-md-5 flex-grow-1"
     id="assessmentApp"
     data-total-steps="<?php echo e(count($steps ?? [])); ?>"
     data-routine-id="<?php echo e($selectedRoutine['id'] ?? ''); ?>"
     data-object-id="<?php echo e($selectedObject['id'] ?? ''); ?>"
     data-save-url="<?php echo e(route('activity.assessment.store')); ?>"
     data-csrf-token="<?php echo e(csrf_token()); ?>"
     data-feedback-audio="<?php echo e(json_encode([
        'correct' => asset('assets/audio/feedback/correct.mp3'),
        'tryAgain' => asset('assets/audio/feedback/try_again.mp3'),
        'youDidIt' => asset('assets/audio/feedback/you_did_it.mp3'),
        'promptFirst' => asset('assets/audio/feedback/prompt_first.mp3'),
        'promptNext' => asset('assets/audio/feedback/prompt_next.mp3'),
        'promptLast' => asset('assets/audio/feedback/prompt_last.mp3')
     ])); ?>">

    <div class="container" style="max-width: 900px;">

        
        <div class="text-center mb-4">

            <span class="ds-pill mb-2">
                <span>🧩</span>
                <span>Assessment Time!</span>
            </span>

            <h2 class="ds-heading fs-1 mb-1">
                Let's Arrange the Steps!
            </h2>

            <p class="ds-subtext fs-5 mb-0">
                Tap the picture that comes next for
                <strong><?php echo e($selectedObject['name'] ?? 'this object'); ?></strong>.
            </p>

        </div>

        <?php if(!empty($steps)): ?>

            
            <div class="mx-auto mb-4" style="max-width: 720px;">

                <div class="row g-3 justify-content-center">

                    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="col-6 col-sm-4">

                            <div class="target-slot <?php echo e($index === 0 ? 'is-current' : ''); ?>"
                                 id="slot-<?php echo e($index); ?>">

                                <div class="slot-number">
                                    <?php echo e($index + 1); ?>

                                </div>

                                <div class="slot-content" id="slot-content-<?php echo e($index); ?>">
                                    <span class="slot-placeholder">?</span>
                                </div>

                            </div>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            </div>

            
            <div class="text-center mb-4">

                <div class="prompt-bubble d-inline-flex align-items-center gap-2"
                     id="promptBubble">

                    <span id="promptEmoji">👉</span>

                    <span id="promptText">
                        What do we do <strong>FIRST</strong>?
                    </span>

                    <button type="button"
                            class="assessment-sound-btn assessment-sound-btn-sm"
                            id="promptSoundButton"
                            aria-label="Listen to prompt"
                            title="Tap to listen">

                        <i class="bi bi-volume-up-fill"></i>

                    </button>

                </div>

            </div>

            
            <div class="row g-3 g-md-4 justify-content-center mb-4"
                 id="choicesGrid">

                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php

                        $stepNumber = $step['step'] ?? 1;

                        $stepAudio = $step['audio'] ?? (
                            'audio/steps/' .
                            $selectedObject['id'] .
                            '_step' .
                            $stepNumber .
                            '.mp3'
                        );

                        $stepAudioUrl = asset(
                            'assets/' . ltrim($stepAudio, '/')
                        );

                    ?>

                    <div class="col-12 col-sm-6 col-md-4 choice-col"
                         data-step="<?php echo e($stepNumber); ?>">

                        <div class="position-relative h-100">

                            
                            <button type="button"
                                    class="assessment-sound-btn choice-sound-btn"
                                    data-audio="<?php echo e($stepAudioUrl); ?>"
                                    aria-label="Listen to step choice"
                                    title="Tap to listen">

                                <i class="bi bi-volume-up-fill"></i>

                            </button>

                            
                            <button type="button"
                                    class="assessment-choice-card w-100 h-100"
                                    data-step="<?php echo e($stepNumber); ?>"
                                    data-audio="<?php echo e($stepAudioUrl); ?>">

                                <div class="choice-stage mb-3">

                                    <?php if(!empty($step['animation'])): ?>

                                        <dotlottie-player
                                            src="<?php echo e(asset('assets/lottie/objects/' . $step['animation'])); ?>"
                                            background="transparent"
                                            speed="1"
                                            class="choice-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>

                                    <?php else: ?>

                                        <img
                                            src="<?php echo e(asset('assets/images/usage/brushing/' . $step['image'])); ?>"
                                            alt="<?php echo e($step['instruction'] ?? 'Assessment step'); ?>"
                                            class="img-fluid choice-img">

                                    <?php endif; ?>

                                </div>

                                <span class="choice-text fw-bold">
                                    <?php echo e($step['instruction'] ?? ''); ?>

                                </span>

                            </button>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

            
            <div class="card ds-card d-none mx-auto mb-4 text-center"
                 id="resultCard"
                 style="max-width: 560px;">

                <div class="card-body p-4 p-md-5">

                    <div class="trophy-bounce mb-2">
                        🌟
                    </div>

                    <h3 class="ds-heading fs-2 mb-2">
                        You Did It!
                    </h3>

                    <p class="ds-subtext fs-5 mb-4">
                        You know all the steps for
                        <strong><?php echo e($selectedObject['name'] ?? 'this object'); ?></strong>!
                    </p>

                    
                    <p id="assessmentSaveStatus"
                       class="small text-muted mb-3"
                       role="status"
                       aria-live="polite">
                        Saving your result...
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">

                        
                        <button type="button"
                                class="btn-ds-cream px-4 py-2"
                                id="restartButton">

                            <i class="bi bi-arrow-counterclockwise"></i>
                            Try Again

                        </button>

                        
                        <a href="<?php echo e(route('activity.dashboard')); ?>"
                           class="btn-ds-honey px-5 py-3 fs-5">

                            Back to Dashboard
                            <i class="bi bi-house-fill"></i>

                        </a>

                    </div>

                </div>

            </div>

        <?php else: ?>

            
            <div class="text-center">

                <p class="ds-subtext">
                    No assessment steps are available for this object yet.
                </p>

                <a href="<?php echo e(route('activity.dashboard')); ?>"
                   class="btn-ds-cream px-4 py-2">

                    Back to Dashboard

                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

    
    <script
        src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
        type="module">
    </script>

    
    <script src="<?php echo e(asset('assets/js/activity/assessment.js')); ?>"></script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/activity/assessment/index.blade.php ENDPATH**/ ?>