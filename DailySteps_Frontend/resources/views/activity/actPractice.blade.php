@extends('layouts.webapp')

@section('title', 'Practice & Assessment')

@section('content')

<div class="ds-sky-bg py-4 py-md-5">

    <div class="container" style="max-width: 900px;">

        {{-- Page Heading --}}
        <div class="text-center mb-4">
            <span class="ds-pill mb-2">
                <span>🧩</span>
                <span>Practice Time!</span>
            </span>

            <h2 class="ds-heading fs-1 mb-1">
                Let's Build the Steps!
            </h2>

            <p class="ds-subtext fs-5 mb-0">
                Tap the picture that comes next for <strong>{{ $selectedObject['name'] }}</strong>.
            </p>
        </div>

        @if (!empty($steps))

            {{-- 1. Target Slots --}}
            <div class="mx-auto mb-4" style="max-width: 720px;">
                <div class="row g-3 justify-content-center">
                    @foreach ($steps as $index => $step)
                        <div class="col-6 col-sm-4">
                            <div class="target-slot {{ $index === 0 ? 'is-current' : '' }}" id="slot-{{ $index }}">
                                <div class="slot-number">{{ $index + 1 }}</div>
                                <div class="slot-content" id="slot-content-{{ $index }}">
                                    <span class="slot-placeholder">?</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 2. Calm Prompt Bubble --}}
            <div class="text-center mb-4">
                <div class="prompt-bubble d-inline-flex align-items-center gap-2" id="promptBubble">
                    <span id="promptEmoji">👉</span>
                    <span id="promptText">What do we do <strong>FIRST</strong>?</span>
                    <button type="button"
                            class="practice-sound-btn practice-sound-btn-sm"
                            onclick="playCurrentPromptVoice()"
                            aria-label="Listen to prompt"
                            title="Tap to listen">
                        <i class="bi bi-volume-up-fill"></i>
                    </button>
                </div>
            </div>

            {{-- 3. Big Tap-Only Choice Cards --}}
            <div class="row g-3 g-md-4 justify-content-center mb-4" id="choicesGrid">
                @foreach ($steps as $step)
                    @php
                        $stepNumber = $step['step'] ?? 1;
                        $stepAudioUrl = asset($step['audio'] ?? ('audio/steps/' . $selectedObject['id'] . '_step' . $stepNumber . '.mp3'));
                    @endphp
                    <div class="col-12 col-sm-6 col-md-4 choice-col" data-step="{{ $stepNumber }}">
                        <div class="position-relative h-100">
                            {{-- Top-Right: Speaker Button (Listen without selecting) --}}
                            <button type="button"
                                    class="practice-sound-btn choice-sound-btn"
                                    onclick="playPracticeAudioOnly(event, '{{ $stepAudioUrl }}')"
                                    aria-label="Listen to step choice"
                                    title="Tap to listen">
                                <i class="bi bi-volume-up-fill"></i>
                            </button>

                            <button type="button"
                                    class="choice-card w-100 h-100"
                                    data-step="{{ $stepNumber }}"
                                    data-audio="{{ $stepAudioUrl }}"
                                    onclick="chooseStep(this)">

                                <div class="choice-stage mb-3">
                                    @if (!empty($step['animation']))
                                        <dotlottie-player
                                            src="{{ asset('animations/' . $step['animation']) }}"
                                            background="transparent"
                                            speed="1"
                                            class="choice-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>
                                    @else
                                        <img src="{{ asset('images/usage/brushing/' . $step['image']) }}"
                                             alt="Step choice"
                                             class="img-fluid choice-img">
                                    @endif
                                </div>

                                <span class="choice-text fw-bold">
                                    {{ $step['instruction'] }}
                                </span>

                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- 4. Celebration Card --}}
            <div class="card ds-card d-none mx-auto mb-4 text-center" id="resultCard" style="max-width: 560px;">
                <div class="card-body p-4 p-md-5">
                    <div class="trophy-bounce mb-2">🌟</div>
                    <h3 class="ds-heading fs-2 mb-2">You Did It!</h3>
                    <p class="ds-subtext fs-5 mb-4">
                        You know all the steps for <strong>{{ $selectedObject['name'] }}</strong>!
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button type="button" class="btn-ds-cream px-4 py-2" onclick="resetGame()">
                            <i class="bi bi-arrow-counterclockwise"></i> Play Again
                        </button>
                        <a href="{{ route('activity.dashboard') }}" class="btn-ds-honey px-5 py-3 fs-5">
                            Back to Dashboard <i class="bi bi-house-fill"></i>
                        </a>
                    </div>
                </div>
            </div>

        @endif

        {{--<div class="text-center mt-4">
            <a href="{{ route('activity.object.usage', ['id' => $selectedObject['id']]) }}"
               class="btn-ds-cream px-4 py-2">
                <i class="bi bi-arrow-left"></i> Back to Steps
            </a>
        </div>--}}

    </div>

</div>

<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>

<style>
    .target-slot {
        position: relative;
        min-height: 118px;
        border-radius: 26px;
        background-color: var(--ds-card-bg);
        border: 3px dashed #EBD9AC;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 16px 12px 12px;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .target-slot.is-current {
        border-color: var(--ds-honey);
        background-color: #FFFBF0;
        box-shadow: 0 0 0 5px rgba(251, 191, 54, 0.22);
        transform: scale(1.03);
    }

    .target-slot.is-filled {
        border-style: solid;
        border-color: var(--ds-sage);
        background-color: var(--ds-sage-soft);
        box-shadow: 0 6px 16px rgba(79, 180, 119, 0.16);
    }

    .slot-number {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #EAD8AC;
        color: var(--ds-text-dark);
        font-weight: 900;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #FFFFFF;
    }

    .target-slot.is-current .slot-number {
        background: linear-gradient(180deg, var(--ds-honey-light), var(--ds-honey));
    }

    .target-slot.is-filled .slot-number {
        background: var(--ds-sage);
        color: #FFFFFF;
    }

    .slot-placeholder { font-size: 2rem; font-weight: 900; color: #E0CCA0; }
    .slot-filled-text { font-size: 0.88rem; font-weight: 800; color: var(--ds-text-dark); text-align: center; line-height: 1.25; }
    .slot-check-icon { font-size: 1.35rem; color: var(--ds-sage); margin-bottom: 4px; }

    .prompt-bubble {
        background-color: var(--ds-card-bg);
        color: var(--ds-text-dark);
        border: 3px solid #FFE49E;
        font-size: 1.15rem;
        font-weight: 700;
        padding: 11px 26px;
        border-radius: 999px;
        box-shadow: 0 6px 16px rgba(130, 108, 66, 0.1);
    }

    .prompt-bubble.is-gentle-retry { background-color: #FFF6E0; border-color: #F2C14E; }
    .prompt-bubble.is-yay { background-color: var(--ds-sage-soft); border-color: var(--ds-sage); }

    /* Glossy Speaker Button for Practice Page */
    .practice-sound-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 3px solid #FFFFFF;
        background: linear-gradient(180deg, #EBF8FF 0%, #BFE7FF 100%);
        color: var(--ds-teal-ink, #164E63);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        cursor: pointer;
        flex-shrink: 0;
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.85),
            0 3px 0 #82C2E6,
            0 5px 10px rgba(70, 140, 190, 0.16);
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.2s ease;
    }

    .practice-sound-btn-sm {
        width: 34px;
        height: 34px;
        font-size: 1rem;
        border-width: 2px;
        margin-left: 4px;
    }

    .choice-sound-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 4;
    }

    .practice-sound-btn:hover { transform: scale(1.1); }
    .practice-sound-btn:active {
        transform: translateY(2px) scale(0.95);
        box-shadow: 0 2px 0 #82C2E6;
    }

    .choice-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 24px 18px;
        border-radius: 30px;
        border: 3px solid #FFF0CC;
        background-color: var(--ds-card-bg);
        color: var(--ds-text-dark);
        box-shadow: 0 8px 0 #F0DFB5, 0 14px 24px rgba(130, 108, 66, 0.12);
        cursor: pointer;
        transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1),
                    border-color 0.2s ease;
    }

    .choice-card:hover {
        transform: translateY(-5px) scale(1.02);
        border-color: var(--ds-honey);
    }

    .choice-card:active {
        transform: translateY(3px) scale(0.98);
        box-shadow: 0 3px 0 #F0DFB5;
    }

    .choice-card.is-wobble {
        border-color: #F2C14E;
        background-color: #FFFBF0;
        animation: gentleWobble 0.45s ease;
    }

    @keyframes gentleWobble {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
    }

    .choice-col.is-picked { display: none; }

    .choice-stage {
        width: 145px;
        height: 145px;
        border-radius: 24px;
        background: linear-gradient(180deg, #F0F9FF, #FFF9E6);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }

    .choice-lottie { width: 125px; height: 125px; pointer-events: none; }
    .choice-img { max-width: 120px; max-height: 120px; object-fit: contain; pointer-events: none; }
    .choice-text { font-size: 1.08rem; line-height: 1.3; }

    .trophy-bounce { font-size: 4.5rem; line-height: 1; animation: bounceTrophy 1.8s ease-in-out infinite; }
    @keyframes bounceTrophy {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-8px) scale(1.08); }
    }
</style>

<script>
    const totalSteps = {{ count($steps ?? []) }};
    let currentIndex = 0;

    let startedAt = Date.now();
    let totalTaps = 0;
    let wrongTaps = 0;
    let stepMistakes = {};
    let activePracticeAudio = null;

    const feedbackVoices = {
        correct: "{{ asset('audio/feedback/correct.mp3') }}",
        tryAgain: "{{ asset('audio/feedback/try_again.mp3') }}",
        youDidIt: "{{ asset('audio/feedback/you_did_it.mp3') }}",
        promptFirst: "{{ asset('audio/feedback/prompt_first.mp3') }}",
        promptNext: "{{ asset('audio/feedback/prompt_next.mp3') }}",
        promptLast: "{{ asset('audio/feedback/prompt_last.mp3') }}"
    };

    function playPracticeFeedback(audioUrl, onEnded = null) {
        if (!audioUrl) {
            if (onEnded) onEnded();
            return;
        }
        if (activePracticeAudio) {
            activePracticeAudio.pause();
            activePracticeAudio.currentTime = 0;
        }
        activePracticeAudio = new Audio(audioUrl);
        activePracticeAudio.volume = 1;
        if (onEnded) {
            activePracticeAudio.onended = onEnded;
            activePracticeAudio.onerror = onEnded;
        }
        activePracticeAudio.play().catch(err => {
            console.log('Audio blocked:', err);
            if (onEnded) onEnded();
        });
    }

    // Plays choice card step voice WITHOUT selecting the card
    function playPracticeAudioOnly(event, audioUrl) {
        event.preventDefault();
        event.stopPropagation();
        playPracticeFeedback(audioUrl);
    }

    function getPromptVoice() {
        if (currentIndex === 0) return feedbackVoices.promptFirst;
        if (currentIndex === totalSteps - 1) return feedbackVoices.promptLast;
        return feedbackVoices.promptNext;
    }

    function playCurrentPromptVoice() {
        playPracticeFeedback(getPromptVoice());
    }

    const promptBubble = document.getElementById('promptBubble');
    const promptEmoji = document.getElementById('promptEmoji');
    const promptText = document.getElementById('promptText');
    const choicesGrid = document.getElementById('choicesGrid');
    const resultCard = document.getElementById('resultCard');

    function shuffleChoices() {
        if (!choicesGrid) return;
        const cols = Array.from(choicesGrid.querySelectorAll('.choice-col'));
        const orders = cols.map((_, i) => i + 1).sort(() => Math.random() - 0.5);
        cols.forEach((col, i) => col.style.order = orders[i]);
    }

    function updatePrompt(shouldSpeak = false) {
        promptBubble.classList.remove('is-gentle-retry', 'is-yay');
        if (currentIndex === 0) {
            promptEmoji.textContent = '👉';
            promptText.innerHTML = 'What do we do <strong>FIRST</strong>?';
        } else if (currentIndex === totalSteps - 1) {
            promptEmoji.textContent = '🎯';
            promptText.innerHTML = 'What do we do <strong>LAST</strong>?';
        } else {
            promptEmoji.textContent = '✨';
            promptText.innerHTML = `Great! What is <strong>Step ${currentIndex + 1}</strong>?`;
        }
        if (shouldSpeak) playCurrentPromptVoice();
    }

    function savePracticeResult(payload) {
        fetch("{{ route('activity.practice.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(payload)
        }).catch(err => console.error('Could not save practice result:', err));
    }

    function chooseStep(button) {
        const chosenStep = Number(button.dataset.step);
        const expectedStep = currentIndex + 1;
        totalTaps++;

        if (chosenStep === expectedStep) {
            const slot = document.getElementById(`slot-${currentIndex}`);
            const slotContent = document.getElementById(`slot-content-${currentIndex}`);
            const instruction = button.querySelector('.choice-text')?.textContent.trim() || '';

            if (slot && slotContent) {
                slot.classList.remove('is-current');
                slot.classList.add('is-filled');
                slotContent.innerHTML = `
                    <i class="bi bi-check-circle-fill slot-check-icon d-block"></i>
                    <div class="slot-filled-text">${instruction}</div>
                `;
            }

            button.closest('.choice-col')?.classList.add('is-picked');
            currentIndex++;

            if (currentIndex < totalSteps) {
                document.getElementById(`slot-${currentIndex}`)?.classList.add('is-current');
                promptBubble.classList.add('is-yay');
                promptEmoji.textContent = '🎉';
                promptText.innerHTML = 'Awesome! Now tap the <strong>NEXT</strong> step!';
                playPracticeFeedback(feedbackVoices.correct, () => {
                    updatePrompt(false);
                });
            } else {
                playPracticeFeedback(feedbackVoices.youDidIt);
                const durationSeconds = Math.round((Date.now() - startedAt) / 1000);
                const stepsWithMistakes = Object.values(stepMistakes).filter(count => count > 0).length;
                const firstTryScore = Math.max(0, totalSteps - stepsWithMistakes);

                savePracticeResult({
                    routine_id: {{ $selectedRoutine['id'] }},
                    routine_name: @json($selectedRoutine['name']),
                    object_id: {{ $selectedObject['id'] }},
                    object_name: @json($selectedObject['name']),
                    total_steps: totalSteps,
                    first_try_correct: firstTryScore,
                    total_taps: totalTaps,
                    wrong_taps: wrongTaps,
                    duration_seconds: durationSeconds,
                    step_mistakes: stepMistakes
                });

                promptBubble.classList.add('d-none');
                choicesGrid.classList.add('d-none');
                resultCard.classList.remove('d-none');
                resultCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            wrongTaps++;
            stepMistakes[expectedStep] = (stepMistakes[expectedStep] || 0) + 1;

            playPracticeFeedback(feedbackVoices.tryAgain);

            button.classList.remove('is-wobble');
            void button.offsetWidth;
            button.classList.add('is-wobble');

            promptBubble.classList.add('is-gentle-retry');
            promptEmoji.textContent = '💛';
            promptText.innerHTML = 'Good try! Tap a different picture.';
        }
    }

    function resetGame() {
        currentIndex = 0;
        startedAt = Date.now();
        totalTaps = 0;
        wrongTaps = 0;
        stepMistakes = {};

        if (activePracticeAudio) {
            activePracticeAudio.pause();
            activePracticeAudio.currentTime = 0;
        }

        for (let i = 0; i < totalSteps; i++) {
            const slot = document.getElementById(`slot-${i}`);
            const slotContent = document.getElementById(`slot-content-${i}`);
            if (slot && slotContent) {
                slot.classList.remove('is-filled', 'is-current');
                if (i === 0) slot.classList.add('is-current');
                slotContent.innerHTML = '<span class="slot-placeholder">?</span>';
            }
        }

        choicesGrid.classList.remove('d-none');
        choicesGrid.querySelectorAll('.choice-col').forEach(col => {
            col.classList.remove('is-picked');
            col.querySelector('.choice-card')?.classList.remove('is-wobble');
        });

        shuffleChoices();

        requestAnimationFrame(() => {
            choicesGrid.querySelectorAll('dotlottie-player').forEach(player => {
                const src = player.getAttribute('src');
                if (src && typeof player.load === 'function') {
                    player.load(src);
                }
            });
        });

        promptBubble.classList.remove('d-none');
        resultCard.classList.add('d-none');
        updatePrompt(true);
    }

    document.addEventListener('DOMContentLoaded', function () {
        shuffleChoices();
        setTimeout(() => playCurrentPromptVoice(), 400);
    });
</script>

@endsection