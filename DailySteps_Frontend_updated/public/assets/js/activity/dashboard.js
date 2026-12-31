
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

    const periodVoices = {
        morning: new Audio(dashboard.dataset.morningAudio),
        afternoon: new Audio(dashboard.dataset.afternoonAudio),
        evening: new Audio(dashboard.dataset.eveningAudio),
        night: new Audio(dashboard.dataset.nightAudio)
    };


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
            console.error('Lottie library is not available.');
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

        // Stop all daypart audio before playing the greeting.
        Object.values(periodVoices).forEach(function (audio) {

            audio.pause();

            audio.currentTime = 0;

        });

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

        robotVoice.play().catch(function (error) {

            console.log('Robot audio could not autoplay:', error);

            setKidAnimation('idle', true);

        });

    }


    /* =====================================================
       6. DAYPART LOTTIE ANIMATIONS
       ===================================================== */

    const periodAnimations = [

        {
            id: 'morning-animation',
            path: dashboard.dataset.morningAnimation
        },

        {
            id: 'afternoon-animation',
            path: dashboard.dataset.afternoonAnimation
        },

        {
            id: 'evening-animation',
            path: dashboard.dataset.eveningAnimation
        },

        {
            id: 'night-animation',
            path: dashboard.dataset.nightAnimation
        }

    ];


    function loadPeriodAnimations() {

        if (typeof lottie === 'undefined') {

            console.error('Lottie library is not available.');

            return;

        }

        periodAnimations.forEach(function (animation) {

            const container = document.getElementById(animation.id);

            if (!container || !animation.path) return;

            lottie.loadAnimation({

                container: container,

                renderer: 'svg',

                loop: true,

                autoplay: true,

                path: animation.path

            });

        });

    }


    /* =====================================================
       7. DAYPART AUDIO & NAVIGATION
       ===================================================== */

    let navigationFallback = null;


    function speakPeriodAndGo(event, url, periodKey) {

        event.preventDefault();

        // Stop the robot greeting.
        robotVoice.pause();

        robotVoice.currentTime = 0;

        clearCaptionTimers();

        setKidAnimation('idle', true);


        // Stop any previously playing daypart audio.
        Object.values(periodVoices).forEach(function (audio) {

            audio.pause();

            audio.currentTime = 0;

        });


        if (navigationFallback) {

            clearTimeout(navigationFallback);

            navigationFallback = null;

        }


        let navigated = false;

        function goNext() {

            if (navigated) return;

            navigated = true;

            if (navigationFallback) {

                clearTimeout(navigationFallback);

                navigationFallback = null;

            }

            window.location.href = url;

        }


        const audio = periodVoices[periodKey.toLowerCase()];

        // Navigate directly if no audio is available.
        if (!audio) {

            goNext();

            return;

        }


        audio.volume = 1;

        audio.onended = goNext;

        audio.onerror = goNext;


        // Fallback in case the browser does not trigger onended.
        navigationFallback = setTimeout(goNext, 10000);


        audio.play().catch(function (error) {

            console.log('Daypart audio could not play:', error);

            goNext();

        });

    }


    /* =====================================================
       8. KEYBOARD ACCESSIBILITY
       ===================================================== */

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

    // Display the welcome message after the page loads.
    setTimeout(function () {

        robotSpeak();

    }, 1000);


    /* =====================================================
       10. EXPOSE FUNCTIONS TO BLADE INLINE EVENTS
       ===================================================== */

    window.robotSpeak = robotSpeak;

    window.stopRobotVoice = stopRobotVoice;

    window.speakPeriodAndGo = speakPeriodAndGo;

});
