

<?php $__env->startSection('title', 'Object Usage'); ?>

<?php $__env->startSection('content'); ?>

<div class="ds-sky-bg ds-theme-<?php echo e(strtolower($selectedPeriod ?? 'morning')); ?> py-4 py-md-5 flex-grow-1"
     id="object-usage"
     data-total-steps="<?php echo e(count($steps ?? [])); ?>"
     data-step-done-audio="<?php echo e(asset('assets/audio/feedback/step_done.mp3')); ?>"
     data-great-job-audio="<?php echo e(asset('assets/audio/feedback/great_job.mp3')); ?>">

    <div class="container object-usage-container">

        
        <div class="text-center mb-4">

            <span class="ds-pill mb-2">
                <span>✨</span>
                <span><?php echo e($selectedRoutine['name']); ?></span>
            </span>

            <h2 class="ds-heading fs-2 mb-2 mt-2">
                How to Use <?php echo e($selectedObject['name']); ?>

            </h2>

            <p class="ds-bubble-subtext mb-0">
                Complete each step and tap <strong>Done!</strong> to keep going.
            </p>

        </div>

        <?php if(!empty($steps)): ?>

            
            <div class="progress-trail-wrapper mx-auto mb-4 mb-md-5">

                <div class="progress-trail">

                    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php if($index > 0): ?>
                            <div class="trail-connector"
                                 id="step-connector-<?php echo e($index); ?>">
                            </div>
                        <?php endif; ?>

                        <button type="button"
                                class="trail-node <?php echo e($index === 0 ? 'is-active' : 'is-locked'); ?>"
                                id="step-node-<?php echo e($index); ?>"
                                data-step-index="<?php echo e($index); ?>"
                                aria-label="Step <?php echo e($step['step'] ?? ($index + 1)); ?>">

                            <span class="node-label">
                                <?php echo e($step['step'] ?? ($index + 1)); ?>

                            </span>

                            <i class="bi bi-check-lg node-check"></i>

                        </button>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            </div>

            
            <div class="mx-auto step-cards-container">

                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $stepNumber = $step['step'] ?? ($index + 1);
                        $isLast = ($index === count($steps) - 1);

                        $stepAudioUrl = !empty($step['audio'])
                            ? asset($step['audio'])
                            : asset('assets/audio/steps/' . $selectedObject['id'] . '_step' . $stepNumber . '.mp3');
                    ?>

                    <div class="step-slide <?php echo e($index === 0 ? 'is-visible' : 'd-none'); ?>"
                         id="step-slide-<?php echo e($index); ?>"
                         data-audio="<?php echo e($stepAudioUrl); ?>">

                        <div class="card ds-card text-center position-relative">

                            
                            <?php if($index > 0): ?>

                                <button type="button"
                                        class="step-corner-btn step-back-btn"
                                        data-previous-index="<?php echo e($index - 1); ?>"
                                        aria-label="Previous Step"
                                        title="Previous Step">

                                    <svg class="step-back-chevron"
                                         viewBox="0 0 28 28"
                                         fill="none"
                                         aria-hidden="true">

                                        <path d="M21 3L11 3L3 14L11 25L21 25L12 14L21 3Z"
                                              fill="#164E63"
                                              stroke="#3B3226"
                                              stroke-width="2"
                                              stroke-linejoin="round" />

                                    </svg>

                                </button>

                            <?php endif; ?>

                            
                            <button type="button"
                                    class="step-corner-btn step-sound-btn"
                                    data-audio-url="<?php echo e($stepAudioUrl); ?>"
                                    aria-label="Listen to Step <?php echo e($stepNumber); ?>"
                                    title="Tap to listen again">

                                <i class="bi bi-volume-up-fill"></i>

                            </button>

                            <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                                <span class="step-badge mb-3">
                                    Step <?php echo e($stepNumber); ?> of <?php echo e(count($steps)); ?>

                                </span>

                                
                                <div class="step-stage mb-4">

                                    <?php if(!empty($step['animation'])): ?>

                                        <dotlottie-player
                                            src="<?php echo e(asset('assets/lottie/objects/' . $step['animation'])); ?>"
                                            background="transparent"
                                            speed="1"
                                            class="step-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>

                                    <?php elseif(!empty($step['image'])): ?>

                                        <img src="<?php echo e(asset('assets/images/usage/' . $selectedPeriod . '/' . $step['image'])); ?>"
                                             alt="Step <?php echo e($stepNumber); ?>"
                                             class="img-fluid step-fallback-img">

                                    <?php else: ?>

                                        <span class="fs-1" aria-hidden="true">
                                            <?php echo e($selectedRoutine['icon'] ?? '⭐'); ?>

                                        </span>

                                    <?php endif; ?>

                                </div>

                                <h3 class="ds-heading fs-4 mb-4 step-instruction">
                                    <?php echo e($step['instruction']); ?>

                                </h3>

                                
                                <?php if(!$isLast): ?>

                                    <button type="button"
                                            class="btn-ds-honey px-5 py-3 fs-5 complete-step-btn"
                                            data-step-index="<?php echo e($index); ?>">

                                        <i class="bi bi-check-circle-fill"></i>
                                        Done! Next Step

                                    </button>

                                <?php else: ?>

                                    <button type="button"
                                            class="btn-ds-sage px-5 py-3 fs-5 complete-step-btn"
                                            data-step-index="<?php echo e($index); ?>">

                                        <i class="bi bi-stars"></i>
                                        All Done!

                                    </button>

                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <div class="step-slide d-none" id="step-complete">

                    <div class="card ds-card text-center">

                        <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                            <div class="complete-trophy mb-3">🎉</div>

                            <h3 class="ds-heading fs-2 mb-2">
                                Great Job!
                            </h3>

                            <p class="ds-subtext fs-5 mb-4">
                                You finished all the steps for
                                <strong><?php echo e($selectedObject['name']); ?></strong>!
                            </p>

                            <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 w-100">

                                <button type="button"
                                        class="btn-ds-honey px-3 px-sm-4 py-3 fs-6 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap"
                                        id="repeat-steps-btn">

                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Again

                                </button>

                                <?php if(Route::has('activity.assessment')): ?>
                                    <a href="<?php echo e(route('activity.assessment', ['id' => $selectedObject['id']])); ?>"
                                        class="btn-ds-honey px-4 py-2">
                                        Start Assessment
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                <?php else: ?>
                                    <button type="button"
                                            class="btn-ds-sage px-4 px-sm-5 py-3 fs-6"
                                            disabled
                                            title="Practice page has not been connected yet">

                                        Start Practice!
                                        <i class="bi bi-arrow-right"></i>

                                    </button>
                                <?php endif; ?>

                            </div>

                        </div>
                    </div>
                </div>

            </div>

        <?php else: ?>

            <div class="text-center py-5">
                <h4 class="ds-heading">
                    No steps available yet.
                </h4>

                <p class="ds-subtext">
                    Please check again later!
                </p>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet"
      href="<?php echo e(asset('assets/css/activity/object-usage.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
        type="module"></script>

<script src="<?php echo e(asset('assets/js/activity/object-usage.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/activity/object-usage/index.blade.php ENDPATH**/ ?>