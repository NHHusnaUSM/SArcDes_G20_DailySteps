

<?php $__env->startSection('title', 'Object Recognition'); ?>

<?php $__env->startSection('content'); ?>

<div class="ds-sky-bg ds-theme-<?php echo e(strtolower($selectedPeriod)); ?> py-4 py-md-5 flex-grow-1"
     id="object-recognition"
     data-total-objects="<?php echo e(count($objects ?? [])); ?>"
     data-got-it-audio="<?php echo e(asset('assets/audio/feedback/got_it.mp3')); ?>"
     data-all-ready-audio="<?php echo e(asset('assets/audio/feedback/all_ready.mp3')); ?>">

    <div class="container object-recognition-container">

        
        <div class="text-center mb-4">
            <span class="ds-pill mb-2">
                <span>🔍</span>
                <span><?php echo e($selectedRoutine['name']); ?></span>
            </span>

            <h2 class="ds-heading fs-2 mb-2 mt-2">
                Meet Your Objects!
            </h2>

            <p class="ds-bubble-subtext fs-6 mb-0">
                Pick each object one by one, then tap <strong>Got It!</strong>
            </p>
        </div>

        <?php if(!empty($objects)): ?>

            
            <div class="progress-trail-wrapper mx-auto mb-4 mb-md-5">
                <div class="progress-trail">

                    <?php $__currentLoopData = $objects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $object): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php if($index > 0): ?>
                            <div class="trail-connector"
                                 id="obj-connector-<?php echo e($index); ?>"></div>
                        <?php endif; ?>

                        <button type="button"
                                class="trail-node <?php echo e($index === 0 ? 'is-active' : 'is-locked'); ?>"
                                id="obj-node-<?php echo e($index); ?>"
                                data-object-index="<?php echo e($index); ?>"
                                aria-label="Object <?php echo e($index + 1); ?>: <?php echo e($object['name']); ?>">
                            <span class="node-label"><?php echo e($index + 1); ?></span>
                            <i class="bi bi-check-lg node-check"></i>
                        </button>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
            </div>

            
            <div class="object-cards-container mx-auto">

                <?php $__currentLoopData = $objects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $object): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $isLast = ($index === count($objects) - 1);
                        $audioUrl = !empty($object['audio'])
                            ? asset($object['audio'])
                            : asset('assets/audio/objects/' . $object['id'] . '.mp3');
                    ?>

                    <div class="obj-slide <?php echo e($index === 0 ? 'is-visible' : 'd-none'); ?>"
                         id="obj-slide-<?php echo e($index); ?>"
                         data-audio="<?php echo e($audioUrl); ?>">

                        <div class="card ds-card text-center position-relative">

                            
                            <?php if($index > 0): ?>
                                <button type="button"
                                        class="obj-corner-btn obj-back-btn"
                                        data-previous-index="<?php echo e($index - 1); ?>"
                                        aria-label="Previous Object"
                                        title="Previous Object">

                                    <svg class="obj-back-chevron"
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
                                    class="obj-corner-btn obj-sound-btn"
                                    data-audio-url="<?php echo e($audioUrl); ?>"
                                    aria-label="Listen to <?php echo e($object['name']); ?>"
                                    title="Tap to listen again">
                                <i class="bi bi-volume-up-fill"></i>
                            </button>

                            <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                                <span class="obj-badge mb-3">
                                    Object <?php echo e($index + 1); ?> of <?php echo e(count($objects)); ?>

                                </span>

                                
                                <div class="object-stage mb-4">

                                    <?php if(!empty($object['animation'])): ?>

                                        <dotlottie-player
                                            src="<?php echo e(asset('assets/lottie/objects/' . $object['animation'])); ?>"
                                            background="transparent"
                                            speed="1"
                                            class="object-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>

                                    <?php elseif(!empty($object['image'])): ?>

                                        <img src="<?php echo e(asset('assets/images/objects/' . $object['image'])); ?>"
                                             alt="<?php echo e($object['name']); ?>"
                                             class="img-fluid object-fallback-img">

                                    <?php else: ?>

                                        <span class="fs-1" aria-hidden="true">
                                            <?php echo e($selectedRoutine['icon'] ?? '📦'); ?>

                                        </span>

                                    <?php endif; ?>

                                </div>

                                <h3 class="ds-heading fs-3 mb-2">
                                    <?php echo e($object['name']); ?>

                                </h3>

                                <p class="ds-subtext mb-4 object-description">
                                    <?php echo e($object['description']); ?>

                                </p>

                                <?php if(!$isLast): ?>

                                    <button type="button"
                                            class="btn-ds-honey px-5 py-3 fs-5 complete-object-btn"
                                            data-object-index="<?php echo e($index); ?>">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Got It! Next Object
                                    </button>

                                <?php else: ?>

                                    <button type="button"
                                            class="btn-ds-sage px-5 py-3 fs-5 complete-object-btn"
                                            data-object-index="<?php echo e($index); ?>">
                                        <i class="bi bi-stars"></i>
                                        Got It! All Picked
                                    </button>

                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <div class="obj-slide d-none" id="obj-complete">

                    <div class="card ds-card text-center">

                        <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                            <div class="complete-trophy mb-3">🎉</div>

                            <h3 class="ds-heading fs-2 mb-2">
                                All Ready!
                            </h3>

                            <p class="ds-subtext fs-5 mb-4">
                                You picked all the objects for
                                <strong><?php echo e($selectedRoutine['name']); ?></strong>!
                            </p>

                            <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 w-100">

                                <button type="button"
                                        class="btn-ds-honey px-3 px-sm-4 py-3 fs-6 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap"
                                        id="repeat-objects-btn">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Again
                                </button>

                                <?php if(Route::has('activity.object.usage') && !empty($objects)): ?>
                                    <a href="<?php echo e(route('activity.object.usage', ['id' => $objects[0]['id']])); ?>"
                                       class="btn-ds-sage px-4 px-sm-5 py-3 fs-6 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                                        Learn the Steps!
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                <?php else: ?>
                                    <button type="button"
                                            class="btn-ds-sage px-4 px-sm-5 py-3 fs-6"
                                            disabled
                                            title="Object Usage page has not been connected yet">
                                        Learn the Steps!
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
                <h4 class="ds-heading">No objects found yet.</h4>
                <p class="ds-subtext">Please check again later!</p>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet"
      href="<?php echo e(asset('assets/css/activity/object-recognition.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
        type="module"></script>

<script src="<?php echo e(asset('assets/js/activity/object-recognition.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/activity/object-recognition/index.blade.php ENDPATH**/ ?>