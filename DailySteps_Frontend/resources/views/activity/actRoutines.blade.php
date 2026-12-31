@extends('layouts.webapp')

@section('title', 'Daily Routines')

@section('content')

<div class="ds-sky-bg ds-theme-{{ strtolower($period) }} py-4 py-md-5 flex-grow-1">

    <div class="container position-relative" style="max-width: 1080px;">

        {{-- Heading --}}
        @php
            $periodEmoji = match (strtolower($period)) {
                'morning' => '☀️',
                'afternoon' => '🌤️',
                'evening' => '🌅',
                'night' => '🌙',
                default => '🗺️',
            };
        @endphp

        <div class="text-center mb-4 mb-md-5">
            <span class="ds-pill">
                <span>{{ $periodEmoji }}</span>
                <span class="text-capitalize">{{ $period }} Routine</span>
            </span>
        </div>

        {{-- Winding Learning Path --}}
        <div class="routine-path-wrapper position-relative">

            <svg id="winding-trail-svg" class="winding-trail-svg" aria-hidden="true">
                <path id="winding-trail-shadow" class="trail-shadow" />
                <path id="winding-trail-line" class="trail-line" />
            </svg>

            <div class="routine-path" id="routine-path">

                @forelse ($dailyRoutines as $index => $routine)
                    <div class="routine-stop">
                        <a href="{{ route('activity.objects', ['id' => $routine['id']]) }}"
                           onclick="playRoutineVoiceAndGo(event, this.href, '{{ asset('audio/routines/' . $routine['id'] . '.mp3') }}')"
                           class="text-decoration-none d-block h-100">
                            <div class="card ds-card routine-card text-center h-100">

                                {{-- Glossy Step Number Badge --}}
                                <div class="step-bubble-badge">{{ $index + 1 }}</div>

                                {{-- Glossy Speaker Button (Listen Only) --}}
                                <button type="button"
                                        class="routine-sound-btn"
                                        onclick="playRoutineVoiceOnly(event, '{{ asset('audio/routines/' . $routine['id'] . '.mp3') }}')"
                                        aria-label="Listen to {{ $routine['name'] }}"
                                        title="Tap to listen">
                                    <i class="bi bi-volume-up-fill"></i>
                                </button>

                                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">

                                    <div class="routine-icon-bubble mb-3">
                                        @if (!empty($routine['animation']))
                                            <dotlottie-player
                                                src="{{ asset('animations/' . $routine['animation']) }}"
                                                background="transparent"
                                                speed="1"
                                                class="routine-lottie"
                                                loop
                                                autoplay>
                                            </dotlottie-player>
                                        @else
                                            {{ $routine['icon'] }}
                                        @endif
                                    </div>

                                    <h4 class="fw-bold mb-1" style="color: var(--ds-text-dark); font-size: 1.28rem;">
                                        {{ $routine['name'] }}
                                    </h4>

                                    <p class="ds-subtext small mb-3">
                                        {{ $routine['description'] }}
                                    </p>

                                    {{-- Bubble "Let's Play >>" Button --}}
                                    <span class="btn-bubble-play">
                                        <span>Let's Play</span>
                                        <svg class="play-chevrons" viewBox="0 0 36 24" fill="none" aria-hidden="true">
                                            <path d="M3 4L13 12L3 20H10L20 12L10 4H3Z" fill="currentColor"/>
                                            <path d="M16 4L26 12L16 20H23L33 12L23 4H16Z" fill="currentColor"/>
                                        </svg>
                                    </span>

                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="text-center py-5 w-100" style="grid-column: 1 / -1;">
                        <h4 class="ds-heading">No routines available yet.</h4>
                        <p class="ds-subtext">Please check again later!</p>
                    </div>
                @endforelse

            </div>

        </div>

        {{--<div class="text-center mt-5">
            <a href="{{ route('activity.dashboard') }}" class="btn-ds-cream px-4 py-2">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>--}}

    </div>

</div>

<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>

<style>
    .routine-path-wrapper {
        position: relative;
        padding: 30px 10px 45px;
    }

    .winding-trail-svg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
        overflow: visible;
    }

    .trail-shadow {
        fill: none;
        stroke: #F3E0B2;
        stroke-width: 24;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .trail-line {
        fill: none;
        stroke: #FFFFFF;
        stroke-width: 7;
        stroke-dasharray: 2 18;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .routine-path {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 68px 40px;
        position: relative;
        z-index: 1;
    }

    .routine-stop:nth-child(6n + 1) { grid-column: 1; }
    .routine-stop:nth-child(6n + 2) { grid-column: 2; transform: translateY(36px); }
    .routine-stop:nth-child(6n + 3) { grid-column: 3; }
    .routine-stop:nth-child(6n + 4) { grid-column: 3; transform: translateY(36px); }
    .routine-stop:nth-child(6n + 5) { grid-column: 2; }
    .routine-stop:nth-child(6n + 6) { grid-column: 1; transform: translateY(36px); }

    .routine-card {
        min-height: 270px;
    }

    /* Glossy Step Bubble Badge */
    .step-bubble-badge {
        position: absolute;
        top: -22px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(180deg, var(--ds-honey-light) 0%, var(--ds-honey) 100%);
        color: var(--ds-text-dark);
        font-size: 1.3rem;
        font-weight: 900;
        border: 4px solid #FFFFFF;
        box-shadow:
            inset 0 4px 5px rgba(255, 255, 255, 0.8),
            0 5px 0 var(--ds-honey-shadow),
            0 8px 16px rgba(168, 91, 10, 0.2);
        z-index: 2;
    }

    /* Glossy Speaker Bubble Button */
    .routine-sound-btn {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 3px solid #FFFFFF;
        background: linear-gradient(180deg, #EBF8FF 0%, #BFE7FF 100%);
        color: var(--ds-teal-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        z-index: 3;
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.85),
            0 4px 0 #82C2E6,
            0 6px 12px rgba(70, 140, 190, 0.18);
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.2s ease;
    }

    .routine-sound-btn:hover {
        transform: scale(1.12);
    }

    .routine-sound-btn:active {
        transform: translateY(2px) scale(0.95);
        box-shadow: 0 2px 0 #82C2E6;
    }

    /* Circular Bubble Stage Behind Icon/Lottie */
    .routine-icon-bubble {
        width: 118px;
        height: 118px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 25%, #FFFFFF 0%, #E7F6FF 65%, #FFF5DA 100%);
        border: 4px solid #FFFFFF;
        box-shadow:
            inset 0 -6px 12px rgba(130, 195, 235, 0.2),
            0 8px 18px rgba(130, 108, 66, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.4rem;
    }

    .routine-lottie {
        width: 96px;
        height: 96px;
    }

    /* Glossy 3D Bubble "Let's Play >>" Button */
    .btn-bubble-play {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 26px;
        border-radius: 999px;
        background: linear-gradient(180deg, var(--ds-honey-light) 0%, var(--ds-honey) 100%);
        color: var(--ds-teal-ink);
        font-weight: 900;
        font-size: 1.05rem;
        border: 3px solid #FFFFFF;
        box-shadow:
            inset 0 4px 6px rgba(255, 255, 255, 0.78),
            0 5px 0 var(--ds-honey-shadow),
            0 10px 18px rgba(168, 91, 10, 0.22);
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.2s ease;
    }

    .btn-bubble-play::before {
        content: '';
        position: absolute;
        top: 4px;
        left: 16px;
        right: 16px;
        height: 40%;
        border-radius: 999px;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.65), transparent);
        pointer-events: none;
    }

    .play-chevrons {
        width: 24px;
        height: 18px;
        color: var(--ds-teal-ink);
        transition: transform 0.2s ease;
    }

    .routine-card:hover .btn-bubble-play {
        transform: translateY(-3px) scale(1.04);
        box-shadow:
            inset 0 4px 6px rgba(255, 255, 255, 0.8),
            0 7px 0 var(--ds-honey-shadow),
            0 14px 22px rgba(168, 91, 10, 0.26);
    }

    .routine-card:hover .play-chevrons {
        transform: translateX(3px);
    }

    .routine-card:active .btn-bubble-play {
        transform: translateY(2px) scale(0.97);
        box-shadow: 0 2px 0 var(--ds-honey-shadow);
    }

    @media (max-width: 767.98px) {
        .routine-path {
            grid-template-columns: 1fr;
            gap: 48px;
            max-width: 380px;
            margin: auto;
        }
        .routine-stop:nth-child(n) { grid-column: 1; transform: none; }
        .routine-stop:nth-child(even) { margin-left: 26px; }
        .routine-stop:nth-child(odd) { margin-right: 26px; }
    }
</style>

<script>
    let activeRoutineAudio = null;

    function stopActiveAudio() {
        if (activeRoutineAudio) {
            activeRoutineAudio.pause();
            activeRoutineAudio.currentTime = 0;
        }
    }

    // Plays the routine voice WITHOUT leaving the page (for the speaker icon)
    function playRoutineVoiceOnly(event, audioUrl) {
        event.preventDefault();
        event.stopPropagation();

        stopActiveAudio();
        activeRoutineAudio = new Audio(audioUrl);
        activeRoutineAudio.volume = 1;
        activeRoutineAudio.play().catch(err => console.log('Audio play error:', err));
    }

    // Plays the routine voice THEN navigates to the objects page
    function playRoutineVoiceAndGo(event, url, audioUrl) {
        event.preventDefault();
        stopActiveAudio();

        let navigated = false;
        const goNext = () => {
            if (!navigated) {
                navigated = true;
                window.location.href = url;
            }
        };

        activeRoutineAudio = new Audio(audioUrl);
        activeRoutineAudio.volume = 1;
        activeRoutineAudio.onended = goNext;
        activeRoutineAudio.onerror = goNext;

        // Safety fallback so kids never get stuck on a card
        setTimeout(goNext, 2200);

        activeRoutineAudio.play().catch(goNext);
    }

    function drawWindingTrail() {
        const wrapper = document.querySelector('.routine-path-wrapper');
        const stops = document.querySelectorAll('.routine-stop .routine-card');
        const shadowPath = document.getElementById('winding-trail-shadow');
        const linePath = document.getElementById('winding-trail-line');

        if (!wrapper || !shadowPath || !linePath || stops.length < 2) {
            if (shadowPath) shadowPath.setAttribute('d', '');
            if (linePath) linePath.setAttribute('d', '');
            return;
        }

        const wrapperRect = wrapper.getBoundingClientRect();
        const points = Array.from(stops).map(card => {
            const rect = card.getBoundingClientRect();
            return {
                x: rect.left - wrapperRect.left + rect.width / 2,
                y: rect.top - wrapperRect.top + rect.height / 2
            };
        });

        let d = `M ${points[0].x} ${points[0].y}`;
        for (let i = 1; i < points.length; i++) {
            const prev = points[i - 1];
            const curr = points[i];
            const cpX = (prev.x + curr.x) / 2;
            d += ` C ${cpX} ${prev.y}, ${cpX} ${curr.y}, ${curr.x} ${curr.y}`;
        }

        shadowPath.setAttribute('d', d);
        linePath.setAttribute('d', d);
    }

    document.addEventListener('DOMContentLoaded', drawWindingTrail);
    window.addEventListener('load', drawWindingTrail);
    window.addEventListener('resize', drawWindingTrail);
</script>

@endsection