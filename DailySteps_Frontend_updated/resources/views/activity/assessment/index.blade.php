
@extends('layouts.webapp')

@section('title', 'Assessment')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/activity/assessment.css') }}">
@endpush

@section('content')

<div class="ds-sky-bg py-4 py-md-5 flex-grow-1"
     id="assessmentApp"
     data-total-steps="{{ count($steps ?? []) }}"
     data-routine-id="{{ $selectedRoutine['id'] ?? '' }}"
     data-object-id="{{ $selectedObject['id'] ?? '' }}"
     data-save-url="{{ route('activity.assessment.store') }}"
     data-csrf-token="{{ csrf_token() }}"
     data-feedback-audio="{{ json_encode([
        'correct' => asset('assets/audio/feedback/correct.mp3'),
        'tryAgain' => asset('assets/audio/feedback/try_again.mp3'),
        'youDidIt' => asset('assets/audio/feedback/you_did_it.mp3'),
        'promptFirst' => asset('assets/audio/feedback/prompt_first.mp3'),
        'promptNext' => asset('assets/audio/feedback/prompt_next.mp3'),
        'promptLast' => asset('assets/audio/feedback/prompt_last.mp3')
     ]) }}">

    <div class="container" style="max-width: 900px;">

        {{-- Page Heading --}}
        <div class="text-center mb-4">

            <span class="ds-pill mb-2">
                <span>🧩</span>
                <span>Assessment Time!</span>
            </span>

            <h2 class="ds-heading fs-1 mb-1">
                Let's Arrange the Steps!
            </h2>

            <p class="ds-subtext fs-5 mb-0">
                Tap the picture that comes next for
                <strong>{{ $selectedObject['name'] ?? 'this object' }}</strong>.
            </p>

        </div>

        @if (!empty($steps))

            {{-- 1. Target Slots --}}
            <div class="mx-auto mb-4" style="max-width: 720px;">

                <div class="row g-3 justify-content-center">

                    @foreach ($steps as $index => $step)

                        <div class="col-6 col-sm-4">

                            <div class="target-slot {{ $index === 0 ? 'is-current' : '' }}"
                                 id="slot-{{ $index }}">

                                <div class="slot-number">
                                    {{ $index + 1 }}
                                </div>

                                <div class="slot-content" id="slot-content-{{ $index }}">
                                    <span class="slot-placeholder">?</span>
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- 2. Prompt Bubble --}}
            <div class="text-center mb-4">

                <div class="prompt-bubble d-inline-flex align-items-center gap-2"
                     id="promptBubble">

                    <span id="promptEmoji">👉</span>

                    <span id="promptText">
                        What do we do <strong>FIRST</strong>?
                    </span>

                    <button type="button"
                            class="assessment-sound-btn assessment-sound-btn-sm"
                            id="promptSoundButton"
                            aria-label="Listen to prompt"
                            title="Tap to listen">

                        <i class="bi bi-volume-up-fill"></i>

                    </button>

                </div>

            </div>

            {{-- 3. Choice Cards --}}
            <div class="row g-3 g-md-4 justify-content-center mb-4"
                 id="choicesGrid">

                @foreach ($steps as $step)

                    @php

                        $stepNumber = $step['step'] ?? 1;

                        $stepAudio = $step['audio'] ?? (
                            'audio/steps/' .
                            $selectedObject['id'] .
                            '_step' .
                            $stepNumber .
                            '.mp3'
                        );

                        $stepAudioUrl = asset(
                            'assets/' . ltrim($stepAudio, '/')
                        );

                    @endphp

                    <div class="col-12 col-sm-6 col-md-4 choice-col"
                         data-step="{{ $stepNumber }}">

                        <div class="position-relative h-100">

                            {{-- Listen Button --}}
                            <button type="button"
                                    class="assessment-sound-btn choice-sound-btn"
                                    data-audio="{{ $stepAudioUrl }}"
                                    aria-label="Listen to step choice"
                                    title="Tap to listen">

                                <i class="bi bi-volume-up-fill"></i>

                            </button>

                            {{-- Choice Card --}}
                            <button type="button"
                                    class="assessment-choice-card w-100 h-100"
                                    data-step="{{ $stepNumber }}"
                                    data-audio="{{ $stepAudioUrl }}">

                                <div class="choice-stage mb-3">

                                    @if (!empty($step['animation']))

                                        <dotlottie-player
                                            src="{{ asset('assets/lottie/objects/' . $step['animation']) }}"
                                            background="transparent"
                                            speed="1"
                                            class="choice-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>

                                    @else

                                        <img
                                            src="{{ asset('assets/images/usage/brushing/' . $step['image']) }}"
                                            alt="{{ $step['instruction'] ?? 'Assessment step' }}"
                                            class="img-fluid choice-img">

                                    @endif

                                </div>

                                <span class="choice-text fw-bold">
                                    {{ $step['instruction'] ?? '' }}
                                </span>

                            </button>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- 4. Completion Card --}}
            <div class="card ds-card d-none mx-auto mb-4 text-center"
                 id="resultCard"
                 style="max-width: 560px;">

                <div class="card-body p-4 p-md-5">

                    <div class="trophy-bounce mb-2">
                        🌟
                    </div>

                    <h3 class="ds-heading fs-2 mb-2">
                        You Did It!
                    </h3>

                    <p class="ds-subtext fs-5 mb-4">
                        You know all the steps for
                        <strong>{{ $selectedObject['name'] ?? 'this object' }}</strong>!
                    </p>

                    {{-- Assessment Saving Status --}}
                    <p id="assessmentSaveStatus"
                       class="small text-muted mb-3"
                       role="status"
                       aria-live="polite">
                        Saving your result...
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">

                        {{-- Restart Assessment --}}
                        <button type="button"
                                class="btn-ds-cream px-4 py-2"
                                id="restartButton">

                            <i class="bi bi-arrow-counterclockwise"></i>
                            Try Again

                        </button>

                        {{-- Back to Dashboard --}}
                        <a href="{{ route('activity.dashboard') }}"
                           class="btn-ds-honey px-5 py-3 fs-5">

                            Back to Dashboard
                            <i class="bi bi-house-fill"></i>

                        </a>

                    </div>

                </div>

            </div>

        @else

            {{-- No Assessment Steps --}}
            <div class="text-center">

                <p class="ds-subtext">
                    No assessment steps are available for this object yet.
                </p>

                <a href="{{ route('activity.dashboard') }}"
                   class="btn-ds-cream px-4 py-2">

                    Back to Dashboard

                </a>

            </div>

        @endif

    </div>

</div>

@endsection

@push('scripts')

    {{-- Lottie Player --}}
    <script
        src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
        type="module">
    </script>

    {{-- Assessment JavaScript --}}
    <script src="{{ asset('assets/js/activity/assessment.js') }}"></script>

@endpush
