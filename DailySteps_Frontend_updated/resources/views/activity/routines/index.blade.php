
@extends('layouts.webapp')

@section('title', 'Daily Routines')

@section('content')

@php
    $period = strtolower($period);

    $periodEmoji = match ($period) {
        'morning' => '☀️',
        'afternoon' => '🌤️',
        'evening' => '🌅',
        'night' => '🌙',
        default => '🗺️',
    };
@endphp

<div class="ds-sky-bg ds-theme-{{ $period }} py-4 py-md-5 flex-grow-1">

    <div class="container position-relative routine-container">

        {{-- Period Heading --}}
        <div class="text-center mb-4 mb-md-5">
            <span class="ds-pill">
                <span>{{ $periodEmoji }}</span>
                <span class="text-capitalize">{{ $period }} Routine</span>
            </span>
        </div>

        {{-- Winding Learning Path --}}
        <div class="routine-path-wrapper">

            <svg
                id="winding-trail-svg"
                class="winding-trail-svg"
                aria-hidden="true"
            >
                <path id="winding-trail-shadow" class="trail-shadow"></path>
                <path id="winding-trail-line" class="trail-line"></path>
            </svg>

            <div class="routine-path" id="routine-path">

                @forelse ($dailyRoutines as $index => $routine)

                    <div class="routine-stop">

                        {{-- Routine Card --}}
                        <a
                            href="{{ route('activity.objects', [
                                'id' => $routine['routine_id']
                            ]) }}"
                            onclick="playRoutineVoiceAndGo(
                                event,
                                this.href,
                                '{{ !empty($routine['audio_path'])
                                    ? asset($routine['audio_path'])
                                    : '' }}'
                            )"
                            class="text-decoration-none d-block h-100"
                        >

                            <div class="card ds-card routine-card text-center h-100">

                                {{-- Step Number --}}
                                <div class="step-bubble-badge">
                                    {{ $index + 1 }}
                                </div>

                                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">

                                    {{-- Routine Animation / Icon --}}
                                    <div class="routine-icon-bubble mb-3">

                                        @if (!empty($routine['animation_path']))

                                            <dotlottie-player
                                                src="{{ asset($routine['animation_path']) }}"
                                                background="transparent"
                                                speed="1"
                                                class="routine-lottie"
                                                loop
                                                autoplay
                                            ></dotlottie-player>

                                        @else

                                            {{ $routine['icon'] ?? '⭐' }}

                                        @endif

                                    </div>

                                    {{-- Routine Name --}}
                                    <h4 class="fw-bold mb-1 routine-title">
                                        {{ $routine['routine_name'] ?? 'Daily Routine' }}
                                    </h4>

                                    {{-- Routine Description --}}
                                    <p class="ds-subtext small mb-3">
                                        {{ $routine['description'] ?? '' }}
                                    </p>

                                    {{-- Let's Play Button --}}
                                    <span class="btn-bubble-play">

                                        <span>Let's Play</span>

                                        <svg
                                            class="play-chevrons"
                                            viewBox="0 0 36 24"
                                            fill="none"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="M3 4L13 12L3 20H10L20 12L10 4H3Z"
                                                fill="currentColor"
                                            />

                                            <path
                                                d="M16 4L26 12L16 20H23L33 12L23 4H16Z"
                                                fill="currentColor"
                                            />
                                        </svg>

                                    </span>

                                </div>

                            </div>

                        </a>

                        {{-- Separate Speaker Button --}}
                        @if (!empty($routine['audio_path']))

                            <button
                                type="button"
                                class="routine-sound-btn"
                                onclick="playRoutineVoiceOnly(
                                    event,
                                    '{{ asset($routine['audio_path']) }}'
                                )"
                                aria-label="Listen to {{ $routine['routine_name'] }}"
                                title="Tap to listen"
                            >
                                <i class="bi bi-volume-up-fill"></i>
                            </button>

                        @endif

                    </div>

                @empty

                    <div class="text-center py-5 w-100 routine-empty">

                        <h4 class="ds-heading">
                            No routines available yet.
                        </h4>

                        <p class="ds-subtext">
                            Please check again later!
                        </p>

                    </div>

                @endforelse

            </div>
        </div>

    </div>
</div>

@endsection

@push('styles')

<link
    rel="stylesheet"
    href="{{ asset('assets/css/activity/routines.css') }}"
>

@endpush

@push('scripts')

<script
    src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs"
    type="module"
></script>

<script
    src="{{ asset('assets/js/activity/routines.js') }}"
    defer
></script>

@endpush
