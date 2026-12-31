
@extends('layouts.webapp')

@section('title', 'Login | DailySteps')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/authentication/login.css') }}">
@endpush

@section('content')

<div class="ds-login-page flex-grow-1 d-flex align-items-center py-5">

    <div class="container">

        <div class="row justify-content-center align-items-center g-5">

            {{-- Welcome Section --}}
            <div class="col-lg-5 text-center text-lg-start">

                <div class="ds-login-mascot mb-3">
                    <svg viewBox="0 0 200 200" role="img" aria-label="A smiling sun welcomes you to DailySteps">
                        <path d="M100 14v20 M100 166v20 M14 100h20 M166 100h20 M39 39l14 14 M147 147l14 14 M39 161l14-14 M147 53l14-14"
                              stroke="#E7A83E" stroke-width="12" stroke-linecap="round" fill="none"/>
                        <circle cx="100" cy="100" r="54" fill="#FFD672"/>
                        <g fill="#245B48">
                            <circle cx="81" cy="91" r="5"/>
                            <circle cx="119" cy="91" r="5"/>
                        </g>
                        <path d="M80 112q20 26 40 0" fill="none" stroke="#245B48" stroke-linecap="round" stroke-width="6"/>
                    </svg>
                </div>

                <h1 class="ds-login-welcome">
                    Welcome to <span>DailySteps!</span>
                </h1>

                <p class="ds-login-description">
                    Hiiii! Let's continue our learning journey together!
                </p>

                <div class="ds-login-decoration">
                    <i class="bi bi-stars"></i>
                    <span>Learn at your own pace, one step at a time.</span>
                </div>

            </div>


            {{-- Login Form --}}
            <div class="col-lg-5 col-md-8">

                <div class="ds-login-card">

                    <div class="text-center mb-4">

                        <div class="ds-login-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <h2 class="ds-login-title">Login</h2>

                        <p class="ds-login-subtitle">
                            Enter your account details to get started.
                        </p>

                    </div>


                    {{-- Success Message --}}
                    @if (session('success'))
                        <div class="alert alert-success" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->has('session'))
                        <div class="alert alert-warning" role="alert">{{ $errors->first('session') }}</div>
                    @endif


                    {{-- Login Form --}}
                    <form
                        action="{{ route('authentication.login.submit') }}"
                        method="POST"
                    >

                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">

                            <label for="email" class="ds-login-label">
                                Email Address
                            </label>

                            <div class="ds-login-input-wrapper">

                                <i class="bi bi-envelope"></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value="{{ is_string(old('email')) ? old('email') : '' }}"
                                    maxlength="254"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Password --}}
                        <div class="mb-3">

                            <label for="password" class="ds-login-label">
                                Password
                            </label>

                            <div class="ds-login-input-wrapper">

                                <i class="bi bi-lock"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    minlength="12"
                                    maxlength="128"
                                    required
                                >

                                <button
                                    type="button"
                                    class="ds-password-toggle"
                                    id="togglePassword"
                                    aria-label="Show password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        <p class="ds-remember-label mb-4">On a shared device, log out when you finish.</p>


                        {{-- Login Button --}}
                        <button type="submit" class="ds-login-button w-100">

                            Login

                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>

                    </form>


                    {{-- Register Link --}}
                    <div class="ds-login-register text-center mt-4">

                        Don't have an account?

                        <a href="{{ route('authentication.register') }}">
                            Register here
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/authentication/login.js') }}"></script>
@endpush
