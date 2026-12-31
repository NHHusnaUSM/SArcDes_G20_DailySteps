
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
                    <img
                        src="{{ asset('assets/images/robot/robot-welcome.png') }}"
                        alt="DailySteps friendly robot"
                        onerror="this.style.display='none'"
                    >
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
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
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
                                    value="{{ old('email') }}"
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


                        {{-- Remember Me --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <label class="ds-remember-label">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                >
                                Remember me
                            </label>

                        </div>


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
