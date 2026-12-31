
@extends('layouts.webapp')

@section('title', 'Activity Dashboard')

@section('content')

<div
    id="activity-dashboard"
    class="dailysteps-wrapper"

    {{-- Robot audio --}}
    data-robot-audio="{{ asset('assets/audio/robot/welcome.mp3') }}"

    {{-- Daypart audio --}}
    data-morning-audio="{{ asset('assets/audio/periods/morning.mp3') }}"
    data-afternoon-audio="{{ asset('assets/audio/periods/afternoon.mp3') }}"
    data-evening-audio="{{ asset('assets/audio/periods/evening.mp3') }}"
    data-night-audio="{{ asset('assets/audio/periods/night.mp3') }}"

    {{-- Robot Lottie animations --}}
    data-kid-idle="{{ asset('assets/lottie/main/kid-idle.json') }}"
    data-kid-talking="{{ asset('assets/lottie/main/kid-talking.json') }}"
    data-kid-welcome="{{ asset('assets/lottie/main/kid-welcome.json') }}"

    {{-- Daypart Lottie animations --}}
    data-morning-animation="{{ asset('assets/lottie/dayparts/morning.json') }}"
    data-afternoon-animation="{{ asset('assets/lottie/dayparts/afternoon.json') }}"
    data-evening-animation="{{ asset('assets/lottie/dayparts/evening.json') }}"
    data-night-animation="{{ asset('assets/lottie/dayparts/night.json') }}"
>

    <div class="dashboard-grid container-fluid px-2 px-sm-3">

        {{-- ROW 1: ROBOT & SPEECH BUBBLE --}}
        <div class="robot-row d-flex flex-column align-items-center justify-content-center text-center">

            {{-- Robot Animation --}}
            <div
                id="robot-animation"
                class="robot-animation"
                onclick="robotSpeak()"
                title="Tap me to hear me again!"
                role="button"
                tabindex="0"
                aria-label="Tap to hear the DailySteps welcome message again"
            ></div>

            {{-- Robot Speech Bubble / Visual Captions --}}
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


        {{-- ROW 2: FOUR TIME-OF-DAY CARDS --}}
        <div class="cards-grid">

            {{-- MORNING --}}
            <a
                href="{{ route('activity.routines', ['period' => 'morning']) }}"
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


            {{-- AFTERNOON --}}
            <a
                href="{{ route('activity.routines', ['period' => 'afternoon']) }}"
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


            {{-- EVENING --}}
            <a
                href="{{ route('activity.routines', ['period' => 'evening']) }}"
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


            {{-- NIGHT --}}
            <a
                href="{{ route('activity.routines', ['period' => 'night']) }}"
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

@endsection


{{-- DASHBOARD CSS --}}
@push('styles')

<link
    rel="stylesheet"
    href="{{ asset('assets/css/activity/dashboard.css') }}"
>

@endpush


{{-- DASHBOARD JAVASCRIPT --}}
@push('scripts')

{{-- Lottie Animation Library --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>

{{-- Dashboard JavaScript --}}
<script src="{{ asset('assets/js/activity/dashboard.js') }}" defer></script>

@endpush
