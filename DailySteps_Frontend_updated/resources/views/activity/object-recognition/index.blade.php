
@extends('layouts.webapp')

@section('title', 'Object Recognition')

@section('content')

<div class="ds-sky-bg ds-theme-{{ strtolower($selectedPeriod ?? 'morning') }} py-4 py-md-5 flex-grow-1"
     id="object-recognition"
     data-total-objects="{{ count($objects ?? []) }}"
     data-got-it-audio="{{ asset('assets/audio/feedback/got_it.mp3') }}"
     data-all-ready-audio="{{ asset('assets/audio/feedback/all_ready.mp3') }}">

    <div class="container object-recognition-container">

        {{-- Heading --}}
        <div class="text-center mb-4">

            <span class="ds-pill mb-2">
                <span>🔍</span>
                <span>{{ $selectedRoutine['name'] ?? 'Daily Routine' }}</span>
            </span>

            <h2 class="ds-heading fs-2 mb-2 mt-2">
                Meet Your Objects!
            </h2>

            <p class="ds-bubble-subtext fs-6 mb-0">
                Pick each object one by one, then tap <strong>Got It!</strong>
            </p>

        </div>

        @if (!empty($objects))

            {{-- Progress Trail --}}
            <div class="progress-trail-wrapper mx-auto mb-4 mb-md-5">

                <div class="progress-trail">

                    @foreach ($objects as $index => $object)

                        @if ($index > 0)

                            <div class="trail-connector"
                                 id="obj-connector-{{ $index }}"></div>

                        @endif

                        <button type="button"
                                class="trail-node {{ $index === 0 ? 'is-active' : 'is-locked' }}"
                                id="obj-node-{{ $index }}"
                                data-object-index="{{ $index }}"
                                aria-label="Object {{ $index + 1 }}: {{ $object['name'] ?? 'Object' }}">

                            <span class="node-label">{{ $index + 1 }}</span>

                            <i class="bi bi-check-lg node-check"></i>

                        </button>

                    @endforeach

                </div>

            </div>

            {{-- Object Cards --}}
            <div class="object-cards-container mx-auto">

                @foreach ($objects as $index => $object)

                    @php
                        $isLast = ($index === count($objects) - 1);

                        $audioUrl = !empty($object['audio'])
                            ? asset($object['audio'])
                            : asset('assets/audio/objects/' . ($object['id'] ?? '') . '.mp3');

                        $animation = $object['animation'] ?? null;

                        $animationPath = null;

                        if (!empty($animation)) {
                            $animationPath = str_starts_with($animation, 'assets/')
                                ? $animation
                                : 'assets/lottie/objects/' . ltrim($animation, '/');
                        }
                    @endphp

                    <div class="obj-slide {{ $index === 0 ? 'is-visible' : 'd-none' }}"
                         id="obj-slide-{{ $index }}"
                         data-audio="{{ $audioUrl }}">

                        <div class="card ds-card text-center position-relative">

                            {{-- Previous Object --}}
                            @if ($index > 0)

                                <button type="button"
                                        class="obj-corner-btn obj-back-btn"
                                        data-previous-index="{{ $index - 1 }}"
                                        aria-label="Previous Object"
                                        title="Previous Object">

                                    <svg class="obj-back-chevron"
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

                            {{-- Replay Voice --}}
                            <button type="button"
                                    class="obj-corner-btn obj-sound-btn"
                                    data-audio-url="{{ $audioUrl }}"
                                    aria-label="Listen to {{ $object['name'] ?? 'object' }}"
                                    title="Tap to listen again">

                                <i class="bi bi-volume-up-fill"></i>

                            </button>

                            <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                                <span class="obj-badge mb-3">
                                    Object {{ $index + 1 }} of {{ count($objects) }}
                                </span>

                                {{-- Object Animation --}}
                                <div class="object-stage mb-4">

                                    @if (!empty($animationPath))

                                        <dotlottie-player
                                            src="{{ asset($animationPath) }}"
                                            background="transparent"
                                            speed="1"
                                            class="object-lottie"
                                            loop
                                            autoplay>
                                        </dotlottie-player>

                                    @else

                                        <span class="fs-1" aria-hidden="true">
                                            {{ $selectedRoutine['icon'] ?? '📦' }}
                                        </span>

                                    @endif

                                </div>

                                <h3 class="ds-heading fs-3 mb-2">
                                    {{ $object['name'] ?? 'Learning Object' }}
                                </h3>

                                <p class="ds-subtext mb-4 object-description">
                                    {{ $object['description'] ?? '' }}
                                </p>

                                @if (!$isLast)

                                    <button type="button"
                                            class="btn-ds-honey px-5 py-3 fs-5 complete-object-btn"
                                            data-object-index="{{ $index }}">

                                        <i class="bi bi-check-circle-fill"></i>
                                        Got It! Next Object

                                    </button>

                                @else

                                    <button type="button"
                                            class="btn-ds-sage px-5 py-3 fs-5 complete-object-btn"
                                            data-object-index="{{ $index }}">

                                        <i class="bi bi-stars"></i>
                                        Got It! All Picked

                                    </button>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

                {{-- Completion Card --}}
                <div class="obj-slide d-none" id="obj-complete">

                    <div class="card ds-card text-center">

                        <div class="card-body d-flex flex-column align-items-center p-4 p-md-5">

                            <div class="complete-trophy mb-3">🎉</div>

                            <h3 class="ds-heading fs-2 mb-2">
                                All Ready!
                            </h3>

                            <p class="ds-subtext fs-5 mb-4">
                                You picked all the objects for
                                <strong>{{ $selectedRoutine['name'] ?? 'this routine' }}</strong>!
                            </p>

                            <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 w-100">

                                <button type="button"
                                        class="btn-ds-honey px-3 px-sm-4 py-3 fs-6 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap"
                                        id="repeat-objects-btn">

                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Again

                                </button>

                                @if (Route::has('activity.object.usage') && !empty($objects))

                                    <a href="{{ route('activity.object.usage', ['id' => $objects[0]['id']]) }}"
                                       class="btn-ds-sage px-4 px-sm-5 py-3 fs-6 d-inline-flex align-items-center justify-content-center gap-2 text-nowrap">

                                        Learn the Steps!
                                        <i class="bi bi-arrow-right"></i>

                                    </a>

                                @else

                                    <button type="button"
                                            class="btn-ds-sage px-4 px-sm-5 py-3 fs-6"
                                            disabled>

                                        Learn the Steps!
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
                    No objects found yet.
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
      href="{{ asset('assets/css/activity/object-recognition.css') }}">
@endpush

@push('scripts')

<script
    src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
    type="module">
</script>

<script src="{{ asset('assets/js/activity/object-recognition.js') }}" defer></script>

@endpush
