@extends('layouts.webapp')

@section('title', 'Object Usage')

@section('content')

<div class="ds-sky-bg ds-theme-{{ strtolower($selectedPeriod ?? 'morning') }} py-4 py-md-5 flex-grow-1">

    <div class="container" style="max-width: 760px;">

        <div class="text-center mb-4">
            <span class="ds-pill mb-2">
                <span>✨</span>
                <span>{{ $selectedRoutine['name'] }}</span>
            </span>

            <h2 class="ds-heading fs-2 mb-2 mt-2">
                How to Use {{ $selectedObject['name'] }}
            </h2>

            <div>
                <p class="ds-bubble-subtext mb-0">
                    Complete each step and tap <strong>Done!</strong> to keep going.
                </p>
            </div>
        </div>

        @if (!empty($steps))

            {{-- Progress Trail --}}
            <div class="progress-trail-wrapper mx-auto mb-4 mb-md-5">
                <div class="progress-trail">
                    @foreach ($steps as $index => $step)
                        @if ($index > 0)
                            <div class="trail-connector" id="connector-{{ $index }}"></div>
                        @endif

                        <button type="button"
                                class="trail-node {{ $index === 0 ? 'is-active' : 'is-locked' }}"
                                id="node-{{ $index }}"
                                onclick="goToStep({{ $index }})"
                                aria-label="Step {{ $step['step'] ?? ($index + 1) }}">
                            <span class="node-label">{{ $step['step'] ?? ($index + 1) }}</span>
                            <i class="bi bi-check-lg node-check"></i>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Active Step Bubble Card --}}
            <div class="mx-auto" style="max-width: 560px;">

                @foreach ($steps as $index => $step)
                    @php
                        $stepNumber = $step['step'] ?? ($index + 1);
                        $isLast = ($index === count($steps) - 1);
                        $stepAudioUrl = asset($step['audio'] ?? ('audio/steps/' . $selectedObject['id'] . '_step' . $stepNumber . '.mp3'));
                    @endphp

                    <div class="step-slide {{ $index === 0 ? 'is-visible' : 'd-none' }}"
                         id="step-slide-{{ $index }}"
                         data-audio="{{ $stepAudioUrl }}">
                        <div class="card ds-card text-center position-relative">

                            {{-- Top-Left: Chunky Chevron Back Icon (Previous Step) --}}
                            @if ($index > 0)
                                <button type="button"
                                        class="step-corner-btn step-back-btn"
                                        onclick="goToStep({{ $index - 1 }})"
                                        aria-label="Previous Step"
                                        title="Previous Step">
                                    <svg class="step-back-chevron" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <path d="M21 3L11 3L3 14L11 25L21 25L12 14L21 3Z"
                                              fill="#164E63"
                                              stroke="#3B3226"
                                              stroke-width="2"
                                              stroke-linejoin="round" />
                                    </svg>
                                </button>
                            @endif

                            {{-- Top-Right: Glossy Speaker Button (Replay Voice) --}}
                            <button type="button"
                                    class="step-corner-btn step-sound-btn"
                                    onclick="playStepVoice('{{ $stepAudioUrl }}')"
                                    aria-label="Listen to Step {{ $stepNumber }}"
                                    title="Tap to listen again">
                                <i class="bi bi-volume-up-fill"></i>
                            </button>

                            <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                                <span class="step-badge mb-3">
                                    Step {{ $stepNumber }} of {{ count($steps) }}
                                </span>

                                <div class="step-stage mb-4">
                                    @if (!empty($step['animation']))
                                        <dotlottie-player
                                            src="{{ asset('animations/' . $step['animation']) }}"
                                            background="transparent"
                                            speed="1"
                                            class="step-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>
                                    @else
                                        <img src="{{ asset('images/usage/brushing/' . $step['image']) }}"
                                             alt="Step {{ $stepNumber }}"
                                             class="img-fluid step-fallback-img">
                                    @endif
                                </div>

                                <h3 class="ds-heading fs-4 mb-4" style="max-width: 420px;">
                                    {{ $step['instruction'] }}
                                </h3>

                                @if (!$isLast)
                                    <button type="button"
                                            class="btn-ds-honey px-5 py-3 fs-5"
                                            onclick="completeStep({{ $index }})">
                                        <i class="bi bi-check-circle-fill"></i> Done! Next Step
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn-ds-sage px-5 py-3 fs-5"
                                            onclick="completeStep({{ $index }})">
                                        <i class="bi bi-stars"></i> All Done!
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
                            <h3 class="ds-heading fs-2 mb-2">Great Job!</h3>
                            <p class="ds-subtext fs-5 mb-4">
                                You finished all the steps for <strong>{{ $selectedObject['name'] }}</strong>!
                            </p>

                            <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 w-100">
                                <button type="button"
                                        class="btn-ds-honey px-3 px-sm-4 py-3 fs-6 fs-sm-5 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap"
                                        onclick="goToStep(0)">
                                    <i class="bi bi-arrow-counterclockwise"></i> Again
                                </button>

                                <a href="{{ route('activity.practice', ['id' => $selectedObject['id']]) }}"
                                   class="btn-ds-sage px-4 px-sm-5 py-3 fs-6 fs-sm-5 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                                    Start Practice! <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        @endif

        {{--<div class="text-center mt-4 mt-md-5">
            <a href="{{ route('activity.objects', ['id' => $selectedRoutine['id']]) }}"
               class="btn-ds-cream px-4 py-2">
                <i class="bi bi-arrow-left"></i> Back to Objects
            </a>
        </div>--}}

    </div>

</div>

<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>

<style>
    .progress-trail-wrapper { max-width: 520px; }
    .progress-trail { display: flex; align-items: center; justify-content: center; }

    .trail-node {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 4px solid #FFFFFF;
        font-size: 1.15rem;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .trail-node .node-check { display: none; font-size: 1.35rem; }

    .trail-node.is-locked {
        background: linear-gradient(180deg, #FFFFFF, #FFF3D4);
        color: #B39B68;
        box-shadow: 0 4px 0 #E8D5A8;
    }

    .trail-node.is-active {
        background: linear-gradient(180deg, var(--ds-honey-light), var(--ds-honey));
        color: var(--ds-text-dark);
        transform: scale(1.16);
        box-shadow:
            inset 0 4px 5px rgba(255, 255, 255, 0.78),
            0 4px 0 var(--ds-honey-shadow),
            0 0 0 6px rgba(251, 191, 54, 0.25);
    }

    .trail-node.is-done {
        background: linear-gradient(180deg, #6FD497, var(--ds-sage));
        color: #FFFFFF;
        box-shadow: 0 4px 0 var(--ds-sage-shadow);
    }

    .trail-node.is-done .node-label { display: none; }
    .trail-node.is-done .node-check { display: inline-block; }

    .trail-connector {
        flex: 1;
        height: 7px;
        min-width: 30px;
        margin: 0 6px;
        border-radius: 999px;
        background-color: rgba(255, 255, 255, 0.85);
        box-shadow: inset 0 2px 4px rgba(130, 108, 66, 0.12);
        transition: background 0.35s ease;
    }

    .trail-connector.is-done {
        background: linear-gradient(90deg, var(--ds-sage), var(--ds-honey));
    }

    .step-slide.is-visible { animation: popIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1); }

    @keyframes popIn {
        0% { opacity: 0; transform: translateY(16px) scale(0.96); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Shared Glossy Bubble Corner Icon Buttons */
    .step-corner-btn {
        position: absolute;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 3px solid #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        cursor: pointer;
        z-index: 3;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.2s ease;
    }

    .step-corner-btn::before {
        content: '';
        position: absolute;
        top: 4px;
        left: 8px;
        right: 8px;
        height: 36%;
        border-radius: 999px;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.75), transparent);
        pointer-events: none;
    }

    /* Top-Left: Previous Step Chevron */
    .step-back-btn {
        top: 16px;
        left: 16px;
        background: linear-gradient(180deg, #FFFFFF 0%, #FFF7E2 100%);
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.9),
            0 4px 0 #E5CFA0,
            0 6px 12px rgba(130, 108, 66, 0.14);
    }

    .step-back-chevron {
        width: 22px;
        height: 22px;
        position: relative;
        z-index: 1;
        transition: transform 0.2s ease;
    }

    .step-back-btn:hover { transform: translateY(-2px) scale(1.08); }
    .step-back-btn:hover .step-back-chevron { transform: translateX(-2px); }
    .step-back-btn:active {
        transform: translateY(2px) scale(0.95);
        box-shadow: 0 2px 0 #E5CFA0;
    }

    /* Top-Right: Replay Voice Speaker */
    .step-sound-btn {
        top: 16px;
        right: 16px;
        background: linear-gradient(180deg, #EBF8FF 0%, #BFE7FF 100%);
        color: var(--ds-teal-ink, #164E63);
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.85),
            0 4px 0 #82C2E6,
            0 6px 12px rgba(70, 140, 190, 0.18);
    }

    .step-sound-btn:hover { transform: translateY(-2px) scale(1.08); }
    .step-sound-btn:active {
        transform: translateY(2px) scale(0.95);
        box-shadow: 0 2px 0 #82C2E6;
    }

    .step-badge {
        background: linear-gradient(180deg, #FFF9EB, #FFEFCA);
        color: var(--ds-caramel);
        font-weight: 900;
        font-size: 0.9rem;
        padding: 7px 20px;
        border-radius: 999px;
        border: 2px solid #FFFFFF;
        box-shadow: 0 3px 0 #EED79E;
    }

    .step-stage {
        width: 225px;
        height: 225px;
        border-radius: 36px;
        background: radial-gradient(circle at 30% 25%, #FFFFFF 0%, #EBF7FF 65%, #FFF9E6 100%);
        border: 4px solid #FFFFFF;
        box-shadow:
            inset 0 -6px 12px rgba(130, 195, 235, 0.18),
            0 8px 18px rgba(130, 108, 66, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .step-lottie { width: 195px; height: 195px; }
    .step-fallback-img { max-width: 190px; max-height: 190px; object-fit: contain; }

    .complete-trophy {
        font-size: 4.5rem;
        line-height: 1;
        animation: bounceTrophy 1.8s ease-in-out infinite;
    }

    @keyframes bounceTrophy {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-8px) scale(1.08); }
    }
</style>

<script>
    const totalSteps = {{ count($steps ?? []) }};
    let unlockedStep = 0;
    let activeStepAudio = null;
    let isTransitioning = false;

    const feedbackVoices = {
        stepDone: "{{ asset('audio/feedback/step_done.mp3') }}",
        greatJob: "{{ asset('audio/feedback/great_job.mp3') }}"
    };

    function playStepVoice(audioUrl, onEnded = null) {
        if (!audioUrl) {
            if (onEnded) onEnded();
            return;
        }
        if (activeStepAudio) {
            activeStepAudio.pause();
            activeStepAudio.currentTime = 0;
        }
        activeStepAudio = new Audio(audioUrl);
        activeStepAudio.volume = 1;
        if (onEnded) {
            activeStepAudio.onended = onEnded;
            activeStepAudio.onerror = onEnded;
        }
        activeStepAudio.play().catch(err => {
            console.log('Autoplay blocked until tap:', err);
            if (onEnded) onEnded();
        });
    }

    function updateProgressTrail(activeIndex) {
        for (let i = 0; i < totalSteps; i++) {
            const node = document.getElementById(`node-${i}`);
            const connector = document.getElementById(`connector-${i}`);
            if (!node) continue;

            node.classList.remove('is-active', 'is-done', 'is-locked');
            if (i < activeIndex) node.classList.add('is-done');
            else if (i === activeIndex) node.classList.add('is-active');
            else node.classList.add('is-locked');

            if (connector) connector.classList.toggle('is-done', i <= activeIndex);
        }
    }

    function hideAllSlides() {
        document.querySelectorAll('.step-slide').forEach(slide => {
            slide.classList.add('d-none');
            slide.classList.remove('is-visible');
        });
    }

    function goToStep(index) {
        if (index < 0 || index >= totalSteps || index > unlockedStep) return;
        isTransitioning = false;
        hideAllSlides();

        const target = document.getElementById(`step-slide-${index}`);
        if (target) {
            target.classList.remove('d-none');
            target.classList.add('is-visible');
            playStepVoice(target.dataset.audio);
        }
        updateProgressTrail(index);
    }

    function completeStep(index) {
        if (isTransitioning) return;
        isTransitioning = true;

        const nextIndex = index + 1;
        if (nextIndex < totalSteps) {
            if (nextIndex > unlockedStep) unlockedStep = nextIndex;
            playStepVoice(feedbackVoices.stepDone, () => {
                goToStep(nextIndex);
            });
        } else {
            unlockedStep = totalSteps - 1;
            hideAllSlides();
            updateProgressTrail(totalSteps);
            const completeCard = document.getElementById('step-complete');
            if (completeCard) {
                completeCard.classList.remove('d-none');
                completeCard.classList.add('is-visible');
            }
            playStepVoice(feedbackVoices.greatJob, () => {
                isTransitioning = false;
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const firstSlide = document.getElementById('step-slide-0');
        if (firstSlide) {
            setTimeout(() => playStepVoice(firstSlide.dataset.audio), 400);
        }
    });
</script>

@endsection