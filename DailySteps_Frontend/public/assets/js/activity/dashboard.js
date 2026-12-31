
/* =========================================================
   DAILYSTEPS — ACTIVITY DASHBOARD
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    const dashboard = document.getElementById('activity-dashboard');

    // Stop if this is not the Activity Dashboard page.
    if (!dashboard) return;


    /* =====================================================
       1. AUDIO CONFIGURATION
       ===================================================== */

    const robotVoice = new Audio(dashboard.dataset.robotAudio);

    robotVoice.volume = 1;

    const periodLinks = dashboard.querySelectorAll('.card-link[data-audio]');
    const periodVoices = new Map();
    let welcomeTimer;
    let navigationFallback;

    for (const link of periodLinks) {
        const audio = new Audio(link.dataset.audio);
        periodVoices.set(link, audio);
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            clearTimeout(welcomeTimer);
            stopRobotVoice();
            stopPeriodVoice();
            const goNext = () => {
                if (audio.onended !== goNext) return;
                stopPeriodVoice();
                window.location.assign(link.href);
            };
            audio.onended = goNext;
            audio.onerror = goNext;
            navigationFallback = setTimeout(goNext, 6000);
            audio.play().catch(goNext);
        });
    }

    function stopPeriodVoice() {
        clearTimeout(navigationFallback);
        for (const audio of periodVoices.values()) {
            audio.onended = null;
            audio.onerror = null;
            audio.pause();
            audio.currentTime = 0;
        }
    }

    /* =====================================================
       2. ROBOT CAPTIONS
       ===================================================== */

    const robotCaptions = [
        {
            text: "👋 WELCOME TO DAILY STEPS!",
            duration: 2500
        },
        {
            text: "HIIII!!! 🎉 Let's learn our routines! 😊",
            duration: 4000
        }
    ];

    let captionTimers = [];

    function showRobotCaptions() {

        const caption = document.getElementById('robot-caption');

        if (!caption) return;

        let elapsedTime = 0;

        robotCaptions.forEach(function (item) {

            const timer = setTimeout(function () {
                caption.textContent = item.text;
            }, elapsedTime);

            captionTimers.push(timer);

            elapsedTime += item.duration;

        });

    }


    function clearCaptionTimers() {

        captionTimers.forEach(function (timer) {
            clearTimeout(timer);
        });

        captionTimers = [];

    }


    /* =====================================================
       3. ROBOT LOTTIE ANIMATIONS
       ===================================================== */

    const kidLottiePaths = {
        idle: dashboard.dataset.kidIdle,
        talking: dashboard.dataset.kidTalking,
        welcome: dashboard.dataset.kidWelcome
    };

    let kidAnimInstance = null;
    let currentKidState = null;


    function setKidAnimation(state, loop = true) {

        const container = document.getElementById('robot-animation');

        if (!container || !kidLottiePaths[state]) return;

        if (typeof lottie === 'undefined') {
            return;
        }

        if (currentKidState === state && kidAnimInstance) {
            return;
        }

        // Remove the previous animation.
        if (kidAnimInstance) {
            kidAnimInstance.destroy();
            kidAnimInstance = null;
        }

        currentKidState = state;

        kidAnimInstance = lottie.loadAnimation({

            container: container,

            renderer: 'svg',

            loop: loop,

            autoplay: true,

            path: kidLottiePaths[state]

        });


        // When the welcome animation finishes,
        // return to idle or talking animation.
        if (state === 'welcome' && !loop) {

            kidAnimInstance.addEventListener('complete', function () {

                if (!robotVoice.paused && !robotVoice.ended) {

                    setKidAnimation('talking', true);

                } else {

                    setKidAnimation('idle', true);

                }

            });

        }

    }


    /* =====================================================
       4. STOP ROBOT AUDIO
       ===================================================== */

    function stopRobotVoice() {

        robotVoice.pause();

        robotVoice.currentTime = 0;

        clearCaptionTimers();

        setKidAnimation('idle', true);

        const caption = document.getElementById('robot-caption');

        if (caption) {
            caption.textContent = 'Tap me when you are ready! 😊';
        }

    }


    /* =====================================================
       5. ROBOT WELCOME MESSAGE
       ===================================================== */

    function robotSpeak() {

        robotVoice.pause();

        robotVoice.currentTime = 0;

        clearTimeout(welcomeTimer);
        stopPeriodVoice();
        clearCaptionTimers();

        showRobotCaptions();

        // Play the welcome animation once.
        setKidAnimation('welcome', false);

        robotVoice.onended = function () {

            setKidAnimation('idle', true);

        };

        robotVoice.onerror = function () {

            setKidAnimation('idle', true);

        };

        robotVoice.play().catch(() => setKidAnimation('idle', true));

    }


    /* =====================================================
       6. DAYPART LOTTIE ANIMATIONS
       ===================================================== */

    function loadPeriodAnimations() {
        if (!window.lottie) return;
        for (const container of dashboard.querySelectorAll('[data-animation]')) {
            lottie.loadAnimation({
                container,
                renderer: 'svg',
                loop: true,
                autoplay: true,
                path: container.dataset.animation,
            });
        }
    }

    const robotContainer = document.getElementById('robot-animation');

    if (robotContainer) {

        robotContainer.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' || event.key === ' ') {

                event.preventDefault();

                robotSpeak();

            }

        });

    }


    /* =====================================================
       9. INITIALISE DASHBOARD
       ===================================================== */

    loadPeriodAnimations();

    // Start with the robot's idle animation.
    setKidAnimation('idle', true);

    welcomeTimer = setTimeout(robotSpeak, 1000);
    window.addEventListener('pagehide', () => {
        clearTimeout(welcomeTimer);
        stopPeriodVoice();
        stopRobotVoice();
    });
    window.robotSpeak = robotSpeak;
});
