@extends('layouts.webapp')

@section('title', 'Activity Dashboard')

@section('content')

<div
    id="activity-dashboard"
    class="dailysteps-wrapper"

    {{-- Robot audio --}}
    data-robot-audio="{{ asset('assets/audio/robot/welcome.mp3') }}"

    {{-- Robot Lottie animations --}}
    data-kid-idle="{{ asset('assets/lottie/main/kid-idle.json') }}"
    data-kid-talking="{{ asset('assets/lottie/main/kid-talking.json') }}"
    data-kid-welcome="{{ asset('assets/lottie/main/kid-welcome.json') }}"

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

            @foreach ($periods as $daypart)
                <a
                    href="{{ route('activity.routines', ['period' => $daypart['id']]) }}"
                    data-audio="{{ asset('assets/audio/periods/'.$daypart['id'].'.mp3') }}"
                    class="card-link text-decoration-none"
                >
                    <div class="card time-card card-{{ $daypart['id'] }} text-center">
                        <div
                            id="{{ $daypart['id'] }}-animation"
                            data-animation="{{ asset('assets/lottie/dayparts/'.$daypart['id'].'.json') }}"
                            class="time-animation"
                            aria-hidden="true"
                        ></div>

                        <h3 class="fw-bold time-title mb-0">
                            {{ $daypart['title'] }}
                        </h3>
                    </div>
                </a>
            @endforeach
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
