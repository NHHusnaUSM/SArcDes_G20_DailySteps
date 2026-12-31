@extends('layouts.webapp')

@section('title', 'Activity Dashboard')

@section('content')

<div class="ds-sky-bg dailysteps-wrapper">

    <div class="dashboard-grid container-fluid px-2 px-sm-3">

        {{-- ROW 1: ROBOT & BUBBLE SPEECH BOX --}}
        <div class="robot-row d-flex flex-column align-items-center justify-content-center text-center">

            <div class="robot-message-box">
                <p id="robot-caption"
                   class="fw-bold mb-0"
                   aria-live="polite"
                   aria-atomic="true">
                    👋 Hello, little learner!
                </p>
            </div>

            <div id="robot-animation"
                 class="robot-animation"
                 onclick="robotSpeak()"
                 title="Tap me to hear me again!"></div>

        </div>

        {{-- ROW 2: 4 GLOSSY BUBBLE TIME CARDS --}}
        <div class="cards-grid">

            <a href="{{ route('activity.routines', ['period' => 'morning']) }}"
               onclick="speakPeriodAndGo(event, this.href, 'morning')"
               class="card-link text-decoration-none">
                <div class="card time-card card-morning text-center">
                    <div id="morning-animation" class="time-animation"></div>
                    <h3 class="fw-bold time-title mb-0">Morning</h3>
                </div>
            </a>

            <a href="{{ route('activity.routines', ['period' => 'afternoon']) }}"
               onclick="speakPeriodAndGo(event, this.href, 'afternoon')"
               class="card-link text-decoration-none">
                <div class="card time-card card-afternoon text-center">
                    <div id="afternoon-animation" class="time-animation"></div>
                    <h3 class="fw-bold time-title mb-0">Afternoon</h3>
                </div>
            </a>

            <a href="{{ route('activity.routines', ['period' => 'evening']) }}"
               onclick="speakPeriodAndGo(event, this.href, 'evening')"
               class="card-link text-decoration-none">
                <div class="card time-card card-evening text-center">
                    <div id="evening-animation" class="time-animation"></div>
                    <h3 class="fw-bold time-title mb-0">Evening</h3>
                </div>
            </a>

            <a href="{{ route('activity.routines', ['period' => 'night']) }}"
               onclick="speakPeriodAndGo(event, this.href, 'night')"
               class="card-link text-decoration-none">
                <div class="card time-card card-night text-center">
                    <div id="night-animation" class="time-animation"></div>
                    <h3 class="fw-bold time-title mb-0">Night</h3>
                </div>
            </a>

        </div>

    </div>

</div>

<style>
    html, body {
        height: 100dvh;
        max-height: 100dvh;
        overflow: hidden;
    }

    /* Override Bootstrap's min-vh-100 (100vh) on mobile browsers */
    body.min-vh-100 {
        min-height: 100dvh !important;
        height: 100dvh !important;
    }

    main {
        min-height: 0;
        overflow: hidden;
    }

    .dailysteps-wrapper {
        flex: 1 1 auto;
        min-height: 0;
        width: 100%;
        padding: clamp(6px, 1.5vh, 16px) clamp(8px, 2vw, 16px);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .dashboard-grid {
        max-width: 960px;
        width: 100%;
        flex: 1 1 auto;
        min-height: 0;
        margin: 0 auto;
        display: grid;
        grid-template-rows: 1fr 1fr;
        row-gap: clamp(8px, 1.8vh, 16px);
        overflow: hidden;
    }

    .robot-row {
        min-height: 0;
        width: 100%;
        gap: clamp(6px, 1.4vh, 14px);
    }

    /* Extra top space and row gap so popped-out icons don't overlap each other */
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        grid-template-rows: repeat(2, minmax(0, 1fr));
        gap: clamp(28px, 4.2vh, 42px) clamp(10px, 1.8vh, 18px);
        width: 100%;
        height: 100%;
        min-height: 0;
        padding-top: clamp(20px, 3.2vh, 36px);
        padding-bottom: 10px;
    }

    @media (min-width: 992px) {
        .cards-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            grid-template-rows: minmax(0, 1fr);
            align-items: center;
            padding-top: clamp(24px, 4vh, 42px);
        }
        .cards-grid .card-link {
            max-height: 76%;
        }
    }

    .card-link {
        display: block;
        width: 100%;
        height: 100%;
        min-width: 0;
        min-height: 0;
    }

    /* Glossy Bubble Speech Box */
    .robot-message-box {
        position: relative;
        background: linear-gradient(180deg, #FFFFFF 0%, #FFF9EB 100%);
        border: 4px solid #FFFFFF;
        border-radius: 999px;
        padding: clamp(8px, 1.4vh, 13px) clamp(18px, 3vw, 32px);
        max-width: 92%;
        flex-shrink: 0;
        box-shadow:
            inset 0 4px 6px rgba(255, 255, 255, 0.9),
            0 5px 0 #F0DDB0,
            0 10px 22px rgba(130, 108, 66, 0.14);
        animation: bubbleFloat 3s ease-in-out infinite;
    }

    .robot-message-box p {
        color: var(--ds-text-dark);
        font-size: clamp(0.85rem, 2vh, 1.15rem);
        line-height: 1.25;
    }

    .robot-message-box::after {
        content: '';
        position: absolute;
        bottom: -12px;
        left: 50%;
        transform: translateX(-50%);
        border-width: 10px 10px 0 10px;
        border-style: solid;
        border-color: #FFFFFF transparent transparent transparent;
    }

    @keyframes bubbleFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }

    .robot-animation {
        flex: 1 1 auto;
        min-height: 0;
        width: 100%;
        max-width: clamp(120px, 30vh, 250px);
        max-height: clamp(120px, 30vh, 250px);
        cursor: pointer;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .robot-animation:hover { transform: scale(1.05); }

    /* Glossy Bubble Time Cards */
    .time-card {
        position: relative;
        width: 100%;
        height: 100%;
        min-width: 0;
        min-height: 0;
        border-radius: clamp(24px, 3.6vh, 36px);
        border: 4px solid #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        padding: clamp(6px, 1.2vh, 14px) clamp(6px, 1vw, 12px) clamp(12px, 2.2vh, 22px);
        gap: clamp(2px, 0.8vh, 8px);
        cursor: pointer;
        transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.22s ease;
        overflow: visible;
    }

    .time-card::before {
        content: '';
        position: absolute;
        top: 6px;
        left: 16%;
        right: 16%;
        height: 22%;
        border-radius: 999px;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0));
        pointer-events: none;
        z-index: 0;
    }

    .time-card:hover { transform: translateY(-6px) scale(1.025); }
    .time-card:active { transform: translateY(2px) scale(0.97); }

    .card-morning {
        background: linear-gradient(180deg, #FFFDF4 0%, #FFEAB3 100%);
        box-shadow: inset 0 6px 10px rgba(255,255,255,0.9), 0 7px 0 #E5BC5E, 0 12px 22px rgba(168, 125, 36, 0.16);
    }

    .card-afternoon {
        background: linear-gradient(180deg, #F7FCFF 0%, #D2EEFF 100%);
        box-shadow: inset 0 6px 10px rgba(255,255,255,0.9), 0 7px 0 #8FC4E8, 0 12px 22px rgba(70, 140, 190, 0.16);
    }

    .card-evening {
        background: linear-gradient(180deg, #FFF9F5 0%, #FFE0CE 100%);
        box-shadow: inset 0 6px 10px rgba(255,255,255,0.9), 0 7px 0 #E5A783, 0 12px 22px rgba(185, 110, 75, 0.16);
    }

    .card-night {
        background: linear-gradient(180deg, #FBF9FF 0%, #E4DCFA 100%);
        box-shadow: inset 0 6px 10px rgba(255,255,255,0.9), 0 7px 0 #B3A2E0, 0 12px 22px rgba(115, 95, 175, 0.16);
    }

    /* Bigger icon overlapping the top border */
    .time-animation {
        position: relative;
        z-index: 2;
        flex: 0 0 auto;
        width: clamp(72px, min(14vh, 22vw), 135px);
        height: clamp(72px, min(14vh, 22vw), 135px);
        margin-top: clamp(-42px, -6vh, -24px);
        filter: drop-shadow(0 8px 10px rgba(0, 0, 0, 0.12));
        pointer-events: none;
    }

    .time-title {
        position: relative;
        z-index: 2;
        color: var(--ds-text-dark);
        font-size: clamp(0.88rem, min(2.1vh, 3.8vw), 1.25rem);
        line-height: 1.15;
    }

    .time-desc {
        color: var(--ds-text-muted);
        font-size: clamp(0.62rem, min(1.25vh, 2.5vw), 0.85rem);
        line-height: 1.15;
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>

<script>
    const robotVoice = new Audio("{{ asset('audio/robot/welcome.mp3') }}");
    robotVoice.volume = 1;

    // Real Kid Voice MP3s for Time Cards
    const periodVoices = {
        morning: new Audio("{{ asset('audio/periods/morning.mp3') }}"),
        afternoon: new Audio("{{ asset('audio/periods/afternoon.mp3') }}"),
        evening: new Audio("{{ asset('audio/periods/evening.mp3') }}"),
        night: new Audio("{{ asset('audio/periods/night.mp3') }}")
    };

    const robotCaptions = [
        { text: "👋 WELCOME TO DAILY STEPS!", duration: 2500 },
        { text: "HIIII!!! 🎉 Let's learn our routines! 😊", duration: 4000 }
    ];

    const kidLottiePaths = {
        idle: "{{ asset('animations/main/kid-idle.json') }}",
        talking: "{{ asset('animations/main/kid-talking.json') }}",
        welcome: "{{ asset('animations/main/kid-welcome.json') }}"
    };

    let kidAnimInstance = null;
    let currentKidState = null;
    let captionTimers = [];

    function setKidAnimation(state, loop = true) {
        if (currentKidState === state && kidAnimInstance) return;
        const container = document.getElementById('robot-animation');
        if (!container || !kidLottiePaths[state]) return;

        if (kidAnimInstance) {
            kidAnimInstance.destroy();
        }

        currentKidState = state;
        kidAnimInstance = lottie.loadAnimation({
            container: container,
            renderer: 'svg',
            loop: loop,
            autoplay: true,
            path: kidLottiePaths[state]
        });

        // If welcome finishes playing once, switch to talking (if audio is still playing) or idle
        if (state === 'welcome' && !loop) {
            kidAnimInstance.addEventListener('complete', () => {
                if (!robotVoice.paused && !robotVoice.ended) {
                    setKidAnimation('talking', true);
                } else {
                    setKidAnimation('idle', true);
                }
            });
        }
    }

    function showRobotCaptions() {
        const caption = document.getElementById('robot-caption');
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
        captionTimers.forEach(clearTimeout);
        captionTimers = [];
    }

    function robotSpeak() {
        robotVoice.pause();
        robotVoice.currentTime = 0;
        clearCaptionTimers();
        showRobotCaptions();

        // Play welcome animation while greeting, then switch to idle when audio finishes
        setKidAnimation('welcome', false);

        robotVoice.onended = () => setKidAnimation('idle', true);
        robotVoice.onerror = () => setKidAnimation('idle', true);

        robotVoice.play().catch(error => {
            console.log('Autoplay blocked until user taps:', error);
            setKidAnimation('idle', true);
        });
    }

    function speakPeriodAndGo(event, url, periodKey) {
        event.preventDefault();

        // Stop welcome audio & captions so voices don't overlap
        robotVoice.pause();
        clearCaptionTimers();
        setKidAnimation('idle', true);

        // Stop any other period audio
        Object.values(periodVoices).forEach(a => {
            a.pause();
            a.currentTime = 0;
        });

        let navigated = false;
        const goNext = () => {
            if (!navigated) {
                navigated = true;
                window.location.href = url;
            }
        };

        const audio = periodVoices[periodKey.toLowerCase()];
        if (!audio) {
            goNext();
            return;
        }

        audio.volume = 1;
        audio.onended = goNext;
        audio.onerror = goNext;

        // Safety fallback in case a mobile browser skips onended
        setTimeout(goNext, 1800);

        audio.play().catch(goNext);
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Start kid in idle state
        setKidAnimation('idle', true);

        // Load the 4 time period animations
        [
            { id: 'morning-animation', path: "{{ asset('animations/morning.json') }}" },
            { id: 'afternoon-animation', path: "{{ asset('animations/afternoon.json') }}" },
            { id: 'evening-animation', path: "{{ asset('animations/evening.json') }}" },
            { id: 'night-animation', path: "{{ asset('animations/night.json') }}" }
        ].forEach(function (anim) {
            lottie.loadAnimation({
                container: document.getElementById(anim.id),
                renderer: 'svg',
                loop: true,
                autoplay: true,
                path: anim.path
            });
        });

        setTimeout(robotSpeak, 1000);
    });
</script>

@endsection