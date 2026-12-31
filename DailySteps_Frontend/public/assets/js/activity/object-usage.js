
document.addEventListener('DOMContentLoaded', function () {

    const usagePage = document.getElementById('object-usage');

    if (!usagePage) {
        return;
    }

    const totalSteps = parseInt(
        usagePage.dataset.totalSteps || 0,
        10
    );

    let unlockedStep = 0;
    let isTransitioning = false;

    const feedbackVoices = {
        stepDone: usagePage.dataset.stepDoneAudio,
        greatJob: usagePage.dataset.greatJobAudio
    };

    let welcomeTimer;

    function narrate(url, onFinish) {
        clearTimeout(welcomeTimer);
        playLessonAudio(url, onFinish);
    }

    function updateProgressTrail(activeIndex) {

        for (let i = 0; i < totalSteps; i++) {

            const node = document.getElementById(
                `step-node-${i}`
            );

            const connector = document.getElementById(
                `step-connector-${i}`
            );

            if (!node) continue;

            node.disabled = i > unlockedStep;
            if (i === activeIndex) node.setAttribute('aria-current', 'step');
            else node.removeAttribute('aria-current');

            node.classList.remove(
                'is-active',
                'is-done',
                'is-locked'
            );

            if (i < activeIndex) {
                node.classList.add('is-done');
            } else if (i === activeIndex) {
                node.classList.add('is-active');
            } else {
                node.classList.add('is-locked');
            }

            if (connector) {
                connector.classList.toggle(
                    'is-done',
                    i <= activeIndex
                );
            }
        }
    }

    // =========================================
    // SLIDE NAVIGATION
    // =========================================

    function hideAllSlides() {

        document.querySelectorAll('.step-slide').forEach(slide => {

            slide.classList.add('d-none');
            slide.classList.remove('is-visible');

        });
    }

    function goToStep(index) {

        if (
            index < 0 ||
            index >= totalSteps ||
            index > unlockedStep
        ) {
            return;
        }

        isTransitioning = false;

        hideAllSlides();

        const target = document.getElementById(
            `step-slide-${index}`
        );

        if (target) {

            target.classList.remove('d-none');
            target.classList.add('is-visible');

            target.tabIndex = -1;
            target.focus({ preventScroll: true });
            narrate(target.dataset.audio);

        }

        updateProgressTrail(index);
    }

    // =========================================
    // COMPLETE STEP
    // =========================================

    function completeStep(index) {

        if (isTransitioning) {
            return;
        }

        isTransitioning = true;

        const nextIndex = index + 1;

        if (nextIndex < totalSteps) {

            if (nextIndex > unlockedStep) {
                unlockedStep = nextIndex;
            }

            // Play encouragement before the next step.
            narrate(feedbackVoices.stepDone, function () {

                goToStep(nextIndex);

            });

        } else {

            unlockedStep = totalSteps - 1;

            hideAllSlides();

            updateProgressTrail(totalSteps);

            const completeCard = document.getElementById(
                'step-complete'
            );

            if (completeCard) {

                completeCard.classList.remove('d-none');
                completeCard.classList.add('is-visible');
                completeCard.tabIndex = -1;
                completeCard.focus();

            }

            narrate(feedbackVoices.greatJob, function () {

                isTransitioning = false;

            });
        }
    }

    // =========================================
    // EVENT LISTENERS
    // =========================================

    // Progress trail buttons
    document.querySelectorAll('.trail-node[data-step-index]').forEach(button => {

        button.addEventListener('click', function () {

            const index = parseInt(
                this.dataset.stepIndex,
                10
            );

            goToStep(index);

        });

    });

    // Previous step buttons
    document.querySelectorAll('.step-back-btn').forEach(button => {

        button.addEventListener('click', function () {

            const index = parseInt(
                this.dataset.previousIndex,
                10
            );

            goToStep(index);

        });

    });

    // Replay step audio
    document.querySelectorAll('.step-sound-btn').forEach(button => {

        button.addEventListener('click', function () {

            if (!isTransitioning) narrate(this.dataset.audioUrl);

        });

    });

    // Done buttons
    document.querySelectorAll('.complete-step-btn').forEach(button => {

        button.addEventListener('click', function () {

            const index = parseInt(
                this.dataset.stepIndex,
                10
            );

            completeStep(index);

        });

    });

    // Repeat activity
    const repeatButton = document.getElementById(
        'repeat-steps-btn'
    );

    if (repeatButton) {

        repeatButton.addEventListener('click', function () {

            goToStep(0);

        });

    }

    // =========================================
    // INITIALISE
    // =========================================

    const firstSlide = document.getElementById('step-slide-0');

    updateProgressTrail(0);
    if (firstSlide) {

        welcomeTimer = setTimeout(function () {

            narrate(firstSlide.dataset.audio);

        }, 400);

    }

});
