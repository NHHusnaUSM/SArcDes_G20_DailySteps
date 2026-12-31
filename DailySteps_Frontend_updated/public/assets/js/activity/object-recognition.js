
document.addEventListener('DOMContentLoaded', function () {

    const recognitionPage = document.getElementById('object-recognition');

    if (!recognitionPage) {
        return;
    }

    const totalObjects = parseInt(
        recognitionPage.dataset.totalObjects || 0,
        10
    );

    let unlockedObject = 0;
    let activeObjectAudio = null;

    const feedbackVoices = {
        gotIt: recognitionPage.dataset.gotItAudio,
        allReady: recognitionPage.dataset.allReadyAudio
    };

    // =========================================
    // AUDIO
    // =========================================

    function playObjectVoice(audioUrl, onEnded = null) {

        if (!audioUrl) {
            if (onEnded) onEnded();
            return;
        }

        if (activeObjectAudio) {
            activeObjectAudio.pause();
            activeObjectAudio.currentTime = 0;
        }

        activeObjectAudio = new Audio(audioUrl);
        activeObjectAudio.volume = 1;

        if (onEnded) {
            activeObjectAudio.onended = onEnded;
            activeObjectAudio.onerror = onEnded;
        }

        activeObjectAudio.play().catch(error => {
            console.log('Audio playback could not start:', error);

            if (onEnded) {
                onEnded();
            }
        });
    }

    // =========================================
    // PROGRESS TRAIL
    // =========================================

    function updateObjectTrail(activeIndex) {

        for (let i = 0; i < totalObjects; i++) {

            const node = document.getElementById(`obj-node-${i}`);
            const connector = document.getElementById(`obj-connector-${i}`);

            if (!node) continue;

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

    function hideAllObjectSlides() {

        document.querySelectorAll('.obj-slide').forEach(slide => {

            slide.classList.add('d-none');
            slide.classList.remove('is-visible');

        });
    }

    function goToObject(index) {

        if (
            index < 0 ||
            index >= totalObjects ||
            index > unlockedObject
        ) {
            return;
        }

        hideAllObjectSlides();

        const target = document.getElementById(
            `obj-slide-${index}`
        );

        if (target) {

            target.classList.remove('d-none');
            target.classList.add('is-visible');

            playObjectVoice(target.dataset.audio);
        }

        updateObjectTrail(index);
    }

    // =========================================
    // COMPLETE OBJECT
    // =========================================

    function completeObject(index) {

        const nextIndex = index + 1;

        if (nextIndex < totalObjects) {

            if (nextIndex > unlockedObject) {
                unlockedObject = nextIndex;
            }

            // Play encouragement before showing the next object.
            playObjectVoice(feedbackVoices.gotIt, function () {

                goToObject(nextIndex);

            });

        } else {

            unlockedObject = totalObjects - 1;

            hideAllObjectSlides();

            updateObjectTrail(totalObjects);

            const completeCard = document.getElementById(
                'obj-complete'
            );

            if (completeCard) {

                completeCard.classList.remove('d-none');
                completeCard.classList.add('is-visible');

            }

            playObjectVoice(feedbackVoices.allReady);
        }
    }

    // =========================================
    // EVENT LISTENERS
    // =========================================

    // Progress trail buttons
    document.querySelectorAll('.trail-node').forEach(button => {

        button.addEventListener('click', function () {

            const index = parseInt(
                this.dataset.objectIndex,
                10
            );

            goToObject(index);

        });

    });

    // Previous object buttons
    document.querySelectorAll('.obj-back-btn').forEach(button => {

        button.addEventListener('click', function () {

            const index = parseInt(
                this.dataset.previousIndex,
                10
            );

            goToObject(index);

        });

    });

    // Replay object audio
    document.querySelectorAll('.obj-sound-btn').forEach(button => {

        button.addEventListener('click', function () {

            playObjectVoice(this.dataset.audioUrl);

        });

    });

    // Got It buttons
    document.querySelectorAll('.complete-object-btn').forEach(button => {

        button.addEventListener('click', function () {

            const index = parseInt(
                this.dataset.objectIndex,
                10
            );

            completeObject(index);

        });

    });

    // Repeat activity
    const repeatButton = document.getElementById(
        'repeat-objects-btn'
    );

    if (repeatButton) {

        repeatButton.addEventListener('click', function () {

            goToObject(0);

        });

    }

    // =========================================
    // INITIALISE
    // =========================================

    const firstSlide = document.getElementById('obj-slide-0');

    if (firstSlide) {

        setTimeout(function () {

            playObjectVoice(firstSlide.dataset.audio);

        }, 400);

    }

});
