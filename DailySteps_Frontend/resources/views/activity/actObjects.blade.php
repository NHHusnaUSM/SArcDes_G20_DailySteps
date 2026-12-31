@extends('layouts.webapp')

@section('title', 'Object Recognition')

@section('content')

<div class="ds-sky-bg ds-theme-{{ strtolower($selectedPeriod) }} py-4 py-md-5 flex-grow-1">

    <div class="container" style="max-width: 760px;">

        {{-- Heading --}}
        <div class="text-center mb-4">
            <span class="ds-pill mb-2">
                <span>🔍</span>
                <span>{{ $selectedRoutine['name'] }}</span>
            </span>

            <h2 class="ds-heading fs-2 mb-2 mt-2">
                Meet Your Objects!
            </h2>

            <div>
                <p class="ds-bubble-subtext fs-6 mb-0">
                    Pick each object one by one, then tap <strong>Got It!</strong>
                </p>
            </div>
        </div>

        @if (!empty($objects))

            {{-- Glossy Progress Trail --}}
            <div class="progress-trail-wrapper mx-auto mb-4 mb-md-5">
                <div class="progress-trail">
                    @foreach ($objects as $index => $object)
                        @if ($index > 0)
                            <div class="trail-connector" id="obj-connector-{{ $index }}"></div>
                        @endif

                        <button type="button"
                                class="trail-node {{ $index === 0 ? 'is-active' : 'is-locked' }}"
                                id="obj-node-{{ $index }}"
                                onclick="goToObject({{ $index }})"
                                aria-label="Object {{ $index + 1 }}: {{ $object['name'] }}">
                            <span class="node-label">{{ $index + 1 }}</span>
                            <i class="bi bi-check-lg node-check"></i>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- One-by-One Object Bubble Card --}}
            <div class="mx-auto" style="max-width: 540px;">

                @foreach ($objects as $index => $object)
                    @php
                        $isLast = ($index === count($objects) - 1);
                        $audioUrl = asset('audio/objects/' . $object['id'] . '.mp3');
                    @endphp

                    <div class="obj-slide {{ $index === 0 ? 'is-visible' : 'd-none' }}"
                         id="obj-slide-{{ $index }}"
                         data-audio="{{ $audioUrl }}">
                        <div class="card ds-card text-center position-relative">

                            {{-- Top-Left: Chunky Chevron Back Icon (Previous Object) --}}
                            @if ($index > 0)
                                <button type="button"
                                        class="obj-corner-btn obj-back-btn"
                                        onclick="goToObject({{ $index - 1 }})"
                                        aria-label="Previous Object"
                                        title="Previous Object">
                                    <svg class="obj-back-chevron" viewBox="0 0 28 28" fill="none" aria-hidden="true">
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
                                    class="obj-corner-btn obj-sound-btn"
                                    onclick="playObjectVoice('{{ $audioUrl }}')"
                                    aria-label="Listen to {{ $object['name'] }}"
                                    title="Tap to listen again">
                                <i class="bi bi-volume-up-fill"></i>
                            </button>

                            <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                                <span class="obj-badge mb-3">
                                    Object {{ $index + 1 }} of {{ count($objects) }}
                                </span>

                                <div class="object-stage mb-4">
                                    @if (!empty($object['animation']))
                                        <dotlottie-player
                                            src="{{ asset('animations/' . $object['animation']) }}"
                                            background="transparent"
                                            speed="1"
                                            class="object-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>
                                    @elseif (!empty($object['image']))
                                        <img src="{{ asset('images/objects/' . $object['image']) }}"
                                             alt="{{ $object['name'] }}"
                                             class="img-fluid object-fallback-img">
                                    @else
                                        <span class="fs-1" aria-hidden="true">{{ $selectedRoutine['icon'] ?? '📦' }}</span>
                                    @endif
                                </div>

                                <h3 class="ds-heading fs-3 mb-2">{{ $object['name'] }}</h3>
                                <p class="ds-subtext mb-4" style="max-width: 340px;">
                                    {{ $object['description'] }}
                                </p>

                                @if (!$isLast)
                                    <button type="button"
                                            class="btn-ds-honey px-5 py-3 fs-5"
                                            onclick="completeObject({{ $index }})">
                                        <i class="bi bi-check-circle-fill"></i> Got It! Next Object
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn-ds-sage px-5 py-3 fs-5"
                                            onclick="completeObject({{ $index }})">
                                        <i class="bi bi-stars"></i> Got It! All Picked
                                    </button>
                                @endif

                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Completion Celebration Card --}}
                <div class="obj-slide d-none" id="obj-complete">
                    <div class="card ds-card text-center">
                        <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">
                            <div class="complete-trophy mb-3">🎉</div>
                            <h3 class="ds-heading fs-2 mb-2">All Ready!</h3>
                            <p class="ds-subtext fs-5 mb-4">
                                You picked all the objects for <strong>{{ $selectedRoutine['name'] }}</strong>!
                            </p>

                            <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 w-100">
                                <button type="button"
                                        class="btn-ds-honey px-3 px-sm-4 py-3 fs-6 fs-sm-5 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap"
                                        onclick="goToObject(0)">
                                    <i class="bi bi-arrow-counterclockwise"></i> Again
                                </button>

                                <a href="{{ route('activity.object.usage', ['id' => $objects[0]['id']]) }}"
                                class="btn-ds-sage px-4 px-sm-5 py-3 fs-6 fs-sm-5 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">
                                    Learn the Steps! <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        @else
            <div class="text-center py-5">
                <h4 class="ds-heading">No objects found yet.</h4>
                <p class="ds-subtext">Please check again later!</p>
            </div>
        @endif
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

    .obj-slide.is-visible {
        animation: popIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes popIn {
        0% { opacity: 0; transform: translateY(16px) scale(0.96); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Shared Glossy Bubble Corner Icon Buttons */
    .obj-corner-btn {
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

    .obj-corner-btn::before {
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

    /* Top-Left: Previous Object Chevron */
    .obj-back-btn {
        top: 16px;
        left: 16px;
        background: linear-gradient(180deg, #FFFFFF 0%, #FFF7E2 100%);
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.9),
            0 4px 0 #E5CFA0,
            0 6px 12px rgba(130, 108, 66, 0.14);
    }

    .obj-back-chevron {
        width: 22px;
        height: 22px;
        position: relative;
        z-index: 1;
        transition: transform 0.2s ease;
    }

    .obj-back-btn:hover { transform: translateY(-2px) scale(1.08); }
    .obj-back-btn:hover .obj-back-chevron { transform: translateX(-2px); }
    .obj-back-btn:active {
        transform: translateY(2px) scale(0.95);
        box-shadow: 0 2px 0 #E5CFA0;
    }

    /* Top-Right: Replay Voice Speaker */
    .obj-sound-btn {
        top: 16px;
        right: 16px;
        background: linear-gradient(180deg, #EBF8FF 0%, #BFE7FF 100%);
        color: var(--ds-teal-ink, #164E63);
        box-shadow:
            inset 0 3px 5px rgba(255, 255, 255, 0.85),
            0 4px 0 #82C2E6,
            0 6px 12px rgba(70, 140, 190, 0.18);
    }

    .obj-sound-btn:hover { transform: translateY(-2px) scale(1.08); }
    .obj-sound-btn:active {
        transform: translateY(2px) scale(0.95);
        box-shadow: 0 2px 0 #82C2E6;
    }

    .obj-badge {
        background: linear-gradient(180deg, #FFF9EB, #FFEFCA);
        color: var(--ds-caramel);
        font-weight: 900;
        font-size: 0.9rem;
        padding: 7px 20px;
        border-radius: 999px;
        border: 2px solid #FFFFFF;
        box-shadow: 0 3px 0 #EED79E;
    }

    .object-stage {
        width: 195px;
        height: 195px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 25%, #FFFFFF 0%, #EBF7FF 65%, #FFF7DF 100%);
        border: 4px solid #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-shadow:
            inset 0 -6px 12px rgba(130, 195, 235, 0.2),
            0 8px 18px rgba(130, 108, 66, 0.12);
    }

    .object-lottie { width: 160px; height: 160px; }
    .object-fallback-img { max-width: 155px; max-height: 155px; object-fit: contain; }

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
    const totalObjects = {{ count($objects ?? []) }};
    let unlockedObject = 0;
    let activeObjectAudio = null;

    const feedbackVoices = {
        gotIt: "{{ asset('audio/feedback/got_it.mp3') }}",
        allReady: "{{ asset('audio/feedback/all_ready.mp3') }}"
    };

    function playObjectVoice(audioUrl, onEnded = null) {
        if (!audioUrl) {
            if (onEnded) onEnded();
            return;
        }
        if (activeObjectAudio) {
            activeObjectAudio.pause();
            activeObjectAudio.currentTime = 0;
        }
        activeObjectAudio = new Audio(audioUrl);
        activeObjectAudio.volume = 1;
        if (onEnded) {
            activeObjectAudio.onended = onEnded;
            activeObjectAudio.onerror = onEnded;
        }
        activeObjectAudio.play().catch(err => {
            console.log('Autoplay blocked until tap:', err);
            if (onEnded) onEnded();
        });
    }

    function updateObjectTrail(activeIndex) {
        for (let i = 0; i < totalObjects; i++) {
            const node = document.getElementById(`obj-node-${i}`);
            const connector = document.getElementById(`obj-connector-${i}`);
            if (!node) continue;

            node.classList.remove('is-active', 'is-done', 'is-locked');
            if (i < activeIndex) node.classList.add('is-done');
            else if (i === activeIndex) node.classList.add('is-active');
            else node.classList.add('is-locked');

            if (connector) connector.classList.toggle('is-done', i <= activeIndex);
        }
    }

    function hideAllObjectSlides() {
        document.querySelectorAll('.obj-slide').forEach(slide => {
            slide.classList.add('d-none');
            slide.classList.remove('is-visible');
        });
    }

    function goToObject(index) {
        if (index < 0 || index >= totalObjects || index > unlockedObject) return;
        hideAllObjectSlides();

        const target = document.getElementById(`obj-slide-${index}`);
        if (target) {
            target.classList.remove('d-none');
            target.classList.add('is-visible');
            playObjectVoice(target.dataset.audio);
        }
        updateObjectTrail(index);
    }

    function completeObject(index) {
        const nextIndex = index + 1;
        if (nextIndex < totalObjects) {
            if (nextIndex > unlockedObject) unlockedObject = nextIndex;
            // Cheer first, then show and read the next object
            playObjectVoice(feedbackVoices.gotIt, () => {
                goToObject(nextIndex);
            });
        } else {
            unlockedObject = totalObjects - 1;
            hideAllObjectSlides();
            updateObjectTrail(totalObjects);

            const completeCard = document.getElementById('obj-complete');
            if (completeCard) {
                completeCard.classList.remove('d-none');
                completeCard.classList.add('is-visible');
            }
            playObjectVoice(feedbackVoices.allReady);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const firstSlide = document.getElementById('obj-slide-0');
        if (firstSlide) {
            setTimeout(() => playObjectVoice(firstSlide.dataset.audio), 400);
        }
    });
</script>

@endsection