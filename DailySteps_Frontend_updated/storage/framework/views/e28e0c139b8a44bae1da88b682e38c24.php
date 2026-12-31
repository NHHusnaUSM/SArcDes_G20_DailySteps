


<?php $__env->startSection('title', 'Activity Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div
    id="activity-dashboard"
    class="dailysteps-wrapper"

    
    data-robot-audio="<?php echo e(asset('assets/audio/robot/welcome.mp3')); ?>"

    
    data-morning-audio="<?php echo e(asset('assets/audio/periods/morning.mp3')); ?>"
    data-afternoon-audio="<?php echo e(asset('assets/audio/periods/afternoon.mp3')); ?>"
    data-evening-audio="<?php echo e(asset('assets/audio/periods/evening.mp3')); ?>"
    data-night-audio="<?php echo e(asset('assets/audio/periods/night.mp3')); ?>"

    
    data-kid-idle="<?php echo e(asset('assets/lottie/main/kid-idle.json')); ?>"
    data-kid-talking="<?php echo e(asset('assets/lottie/main/kid-talking.json')); ?>"
    data-kid-welcome="<?php echo e(asset('assets/lottie/main/kid-welcome.json')); ?>"

    
    data-morning-animation="<?php echo e(asset('assets/lottie/dayparts/morning.json')); ?>"
    data-afternoon-animation="<?php echo e(asset('assets/lottie/dayparts/afternoon.json')); ?>"
    data-evening-animation="<?php echo e(asset('assets/lottie/dayparts/evening.json')); ?>"
    data-night-animation="<?php echo e(asset('assets/lottie/dayparts/night.json')); ?>"
>

    <div class="dashboard-grid container-fluid px-2 px-sm-3">

        
        <div class="robot-row d-flex flex-column align-items-center justify-content-center text-center">

            
            <div
                id="robot-animation"
                class="robot-animation"
                onclick="robotSpeak()"
                title="Tap me to hear me again!"
                role="button"
                tabindex="0"
                aria-label="Tap to hear the DailySteps welcome message again"
            ></div>

            
            <div class="robot-message-box">

                <p
                    id="robot-caption"
                    class="fw-bold mb-0"
                    aria-live="polite"
                    aria-atomic="true"
                >
                    👋 Hello, little learner!
                </p>

            </div>
        </div>


        
        <div class="cards-grid">

            
            <a
                href="<?php echo e(route('activity.routines', ['period' => 'morning'])); ?>"
                onclick="speakPeriodAndGo(event, this.href, 'morning')"
                class="card-link text-decoration-none"
            >
                <div class="card time-card card-morning text-center">

                    <div
                        id="morning-animation"
                        class="time-animation"
                        aria-hidden="true"
                    ></div>

                    <h3 class="fw-bold time-title mb-0">
                        Morning
                    </h3>

                </div>
            </a>


            
            <a
                href="<?php echo e(route('activity.routines', ['period' => 'afternoon'])); ?>"
                onclick="speakPeriodAndGo(event, this.href, 'afternoon')"
                class="card-link text-decoration-none"
            >
                <div class="card time-card card-afternoon text-center">

                    <div
                        id="afternoon-animation"
                        class="time-animation"
                        aria-hidden="true"
                    ></div>

                    <h3 class="fw-bold time-title mb-0">
                        Afternoon
                    </h3>

                </div>
            </a>


            
            <a
                href="<?php echo e(route('activity.routines', ['period' => 'evening'])); ?>"
                onclick="speakPeriodAndGo(event, this.href, 'evening')"
                class="card-link text-decoration-none"
            >
                <div class="card time-card card-evening text-center">

                    <div
                        id="evening-animation"
                        class="time-animation"
                        aria-hidden="true"
                    ></div>

                    <h3 class="fw-bold time-title mb-0">
                        Evening
                    </h3>

                </div>
            </a>


            
            <a
                href="<?php echo e(route('activity.routines', ['period' => 'night'])); ?>"
                onclick="speakPeriodAndGo(event, this.href, 'night')"
                class="card-link text-decoration-none"
            >
                <div class="card time-card card-night text-center">

                    <div
                        id="night-animation"
                        class="time-animation"
                        aria-hidden="true"
                    ></div>

                    <h3 class="fw-bold time-title mb-0">
                        Night
                    </h3>

                </div>
            </a>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>



<?php $__env->startPush('styles'); ?>

<link
    rel="stylesheet"
    href="<?php echo e(asset('assets/css/activity/dashboard.css')); ?>"
>

<?php $__env->stopPush(); ?>



<?php $__env->startPush('scripts'); ?>


<script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>


<script src="<?php echo e(asset('assets/js/activity/dashboard.js')); ?>" defer></script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.webapp', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\NHHusna\Documents\NHH_USM\USM-Y2-S1\Y2S1-SoftArcDes\G20_DailySteps\DailySteps_Frontend_updated\resources\views/activity/dashboard/index.blade.php ENDPATH**/ ?>