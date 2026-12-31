
@extends('layouts.webapp')

@section('title', 'Object Usage')

@section('content')

<div class="ds-sky-bg ds-theme-{{ strtolower($selectedPeriod ?? 'morning') }} py-4 py-md-5 flex-grow-1"
     id="object-usage"
     data-total-steps="{{ count($steps ?? []) }}"
     data-step-done-audio="{{ asset('assets/audio/feedback/step_done.mp3') }}"
     data-great-job-audio="{{ asset('assets/audio/feedback/great_job.mp3') }}">

    <div class="container object-usage-container">

        {{-- Heading --}}
        <div class="text-center mb-4">

            <span class="ds-pill mb-2">
                <span>✨</span>
                <span>{{ $selectedRoutine['name'] ?? 'Daily Routine' }}</span>
            </span>

            <h2 class="ds-heading fs-2 mb-2 mt-2">
                How to Use {{ $selectedObject['name'] ?? 'this object' }}
            </h2>

            <p class="ds-bubble-subtext mb-0">
                Complete each step and tap <strong>Done!</strong> to keep going.
            </p>

        </div>

        @if (!empty($steps))

            {{-- Progress Trail --}}
            <div class="progress-trail-wrapper mx-auto mb-4 mb-md-5">

                <div class="progress-trail">

                    @foreach ($steps as $index => $step)

                        @if ($index > 0)

                            <div class="trail-connector"
                                 id="step-connector-{{ $index }}">
                            </div>

                        @endif

                        <button type="button"
                                class="trail-node {{ $index === 0 ? 'is-active' : 'is-locked' }}"
                                id="step-node-{{ $index }}"
                                data-step-index="{{ $index }}"
                                aria-label="Step {{ $step['step'] ?? ($index + 1) }}">

                            <span class="node-label">
                                {{ $step['step'] ?? ($index + 1) }}
                            </span>

                            <i class="bi bi-check-lg node-check"></i>

                        </button>

                    @endforeach

                </div>

            </div>

            {{-- Step Cards --}}
            <div class="mx-auto step-cards-container">

                @foreach ($steps as $index => $step)

                    @php
                        $stepNumber = $step['step'] ?? ($index + 1);
                        $isLast = ($index === count($steps) - 1);

                        $stepAudioUrl = !empty($step['audio'])
                            ? asset($step['audio'])
                            : asset('assets/audio/steps/' . ($selectedObject['id'] ?? '') . '_step' . $stepNumber . '.mp3');

                        $animation = $step['animation'] ?? null;

                        $animationPath = null;

                        if (!empty($animation)) {
                            $animationPath = str_starts_with($animation, 'assets/')
                                ? $animation
                                : 'assets/lottie/objects/' . ltrim($animation, '/');
                        }
                    @endphp

                    <div class="step-slide {{ $index === 0 ? 'is-visible' : 'd-none' }}"
                         id="step-slide-{{ $index }}"
                         data-audio="{{ $stepAudioUrl }}">

                        <div class="card ds-card text-center position-relative">

                            {{-- Previous Step --}}
                            @if ($index > 0)

                                <button type="button"
                                        class="step-corner-btn step-back-btn"
                                        data-previous-index="{{ $index - 1 }}"
                                        aria-label="Previous Step"
                                        title="Previous Step">

                                    <svg class="step-back-chevron"
                                         viewBox="0 0 28 28"
                                         fill="none"
                                         aria-hidden="true">

                                        <path d="M21 3L11 3L3 14L11 25L21 25L12 14L21 3Z"
                                              fill="#164E63"
                                              stroke="#3B3226"
                                              stroke-width="2"
                                              stroke-linejoin="round" />

                                    </svg>

                                </button>

                            @endif

                            {{-- Replay Audio --}}
                            <button type="button"
                                    class="step-corner-btn step-sound-btn"
                                    data-audio-url="{{ $stepAudioUrl }}"
                                    aria-label="Listen to Step {{ $stepNumber }}"
                                    title="Tap to listen again">

                                <i class="bi bi-volume-up-fill"></i>

                            </button>

                            <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                                <span class="step-badge mb-3">
                                    Step {{ $stepNumber }} of {{ count($steps) }}
                                </span>

                                {{-- Step Animation --}}
                                <div class="step-stage mb-4">

                                    @if (!empty($animationPath))

                                        <dotlottie-player
                                            src="{{ asset($animationPath) }}"
                                            background="transparent"
                                            speed="1"
                                            class="step-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>

                                    @else

                                        <span class="fs-1" aria-hidden="true">
                                            {{ $selectedRoutine['icon'] ?? '⭐' }}
                                        </span>

                                    @endif

                                </div>

                                <h3 class="ds-heading fs-4 mb-4 step-instruction">
                                    {{ $step['instruction'] ?? '' }}
                                </h3>

                                {{-- Completion Button --}}
                                @if (!$isLast)

                                    <button type="button"
                                            class="btn-ds-honey px-5 py-3 fs-5 complete-step-btn"
                                            data-step-index="{{ $index }}">

                                        <i class="bi bi-check-circle-fill"></i>
                                        Done! Next Step

                                    </button>

                                @else

                                    <button type="button"
                                            class="btn-ds-sage px-5 py-3 fs-5 complete-step-btn"
                                            data-step-index="{{ $index }}">

                                        <i class="bi bi-stars"></i>
                                        All Done!

                                    </button>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

                {{-- Completion Celebration --}}
                <div class="step-slide d-none" id="step-complete">

                    <div class="card ds-card text-center">

                        <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                            <div class="complete-trophy mb-3">🎉</div>

                            <h3 class="ds-heading fs-2 mb-2">
                                Great Job!
                            </h3>

                            <p class="ds-subtext fs-5 mb-4">
                                You finished all the steps for
                                <strong>{{ $selectedObject['name'] ?? 'this object' }}</strong>!
                            </p>

                            <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 w-100">

                                <button type="button"
                                        class="btn-ds-honey px-3 px-sm-4 py-3 fs-6 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap"
                                        id="repeat-steps-btn">

                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Again

                                </button>

                                @if (Route::has('activity.assessment'))

                                    <a href="{{ route('activity.assessment', ['id' => $selectedObject['id']]) }}"
                                       class="btn-ds-honey px-4 py-2">

                                        Start Assessment
                                        <i class="bi bi-arrow-right"></i>

                                    </a>

                                @else

                                    <button type="button"
                                            class="btn-ds-sage px-4 px-sm-5 py-3 fs-6"
                                            disabled>

                                        Start Assessment!
                                        <i class="bi bi-arrow-right"></i>

                                    </button>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @else

            <div class="text-center py-5">

                <h4 class="ds-heading">
                    No steps available yet.
                </h4>

                <p class="ds-subtext">
                    Please check again later!
                </p>

            </div>

        @endif

    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet"
      href="{{ asset('assets/css/activity/object-usage.css') }}">
@endpush

@push('scripts')

<script
    src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
    type="module">
</script>

<script src="{{ asset('assets/js/activity/object-usage.js') }}" defer></script>

@endpush
