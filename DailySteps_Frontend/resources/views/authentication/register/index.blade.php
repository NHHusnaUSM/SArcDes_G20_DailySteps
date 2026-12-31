
@extends('layouts.webapp')

@section('title', 'Register | DailySteps')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/authentication/register.css') }}">
@endpush

@section('content')

<div class="ds-register-page flex-grow-1 py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7 col-md-9">

                <div class="ds-register-card">

                    {{-- Header --}}
                    <div class="text-center mb-4">

                        <div class="ds-register-icon">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>

                        <h1 class="ds-register-title">
                            Create Your Account!
                        </h1>

                        <p class="ds-register-subtitle">
                            Join DailySteps and start your learning journey.
                        </p>

                    </div>


                    {{-- Validation Errors --}}
                    @if ($errors->any())

                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>

                    @endif


                    <form
                        action="{{ route('authentication.register.submit') }}"
                        method="POST"
                    >

                        @csrf


                        {{-- Account Type --}}
                        <div class="mb-4">

                            <label class="ds-register-label" id="roleLabel">
                                I am registering as
                            </label>

                            <div class="ds-role-options" role="radiogroup" aria-labelledby="roleLabel">

                                <label class="ds-role-option">

                                    <input
                                        type="radio"
                                        name="role"
                                        value="learner"
                                        @checked(old('role') !== 'teacher')
                                        required
                                    >

                                    <span class="ds-role-content">
                                        <i class="bi bi-emoji-smile"></i>
                                        <strong>Learner</strong>
                                    </span>

                                </label>


                                <label class="ds-role-option">

                                    <input
                                        type="radio"
                                        name="role"
                                        value="teacher"
                                        @checked(old('role') === 'teacher')
                                    >

                                    <span class="ds-role-content">
                                        <i class="bi bi-person-workspace"></i>
                                        <strong>Teacher</strong>
                                    </span>

                                </label>

                            </div>

                            @error('role')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Full Name --}}
                        <div class="mb-3">

                            <label for="name" class="ds-register-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control ds-register-input"
                                placeholder="Enter your full name"
                                value="{{ is_string(old('name')) ? old('name') : '' }}"
                                maxlength="120"
                                autocomplete="name"
                                required
                            >

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Email --}}
                        <div class="mb-3">

                            <label for="email" class="ds-register-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control ds-register-input"
                                placeholder="Enter your email"
                                value="{{ is_string(old('email')) ? old('email') : '' }}"
                                maxlength="254"
                                autocomplete="email"
                                required
                            >

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        <div id="teacherFields" @if (old('role') !== 'teacher') hidden @endif>
                            <div class="mb-3">
                                <label for="classroom" class="ds-register-label">Classroom</label>
                                <input type="text" name="classroom" id="classroom" class="form-control ds-register-input"
                                       maxlength="100" value="{{ is_string(old('classroom')) ? old('classroom') : '' }}"
                                       placeholder="Enter the class your learners will join">
                                @error('classroom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="invitation_code" class="ds-register-label">Teacher Invitation Code</label>
                                <input type="password" name="invitation_code" id="invitation_code"
                                       class="form-control ds-register-input" maxlength="256" autocomplete="off"
                                       placeholder="Enter the code from your coordinator">
                                @error('invitation_code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Assigned Teacher --}}
                        <div class="mb-3" id="teacherSelection">

                            <label for="assigned_teacher_id" class="ds-register-label">
                                Select Your Teacher
                            </label>

                            <select
                                name="assigned_teacher_id"
                                id="assigned_teacher_id"
                                class="form-select ds-register-input"
                            >

                                <option value="">
                                    Choose your teacher
                                </option>

                                @foreach ($teachers as $teacher)

                                    <option
                                        value="{{ $teacher['user_id'] }}"
                                        @selected(old('assigned_teacher_id') === $teacher['user_id'])
                                    >
                                        {{ $teacher['name'] }} ({{ $teacher['classroom'] }})
                                    </option>

                                @endforeach

                            </select>

                            @if ($teacherListUnavailable)
                                <small class="text-danger" role="alert">
                                    We could not load the teacher list. Refresh this page to try again.
                                </small>
                            @elseif (empty($teachers))
                                <small class="text-muted">
                                    No registered teachers are available yet.
                                </small>
                            @endif

                            @error('assigned_teacher_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Disability Types --}}
                        <div class="mb-4" id="disabilitySelection">

                            <label class="ds-register-label" id="disabilityLabel">
                                Type of Disability
                            </label>

                            <p class="ds-disability-description" id="disabilityDescription">
                                Select all that apply. This information is optional.
                            </p>

                            <div class="ds-disability-options" role="group" aria-labelledby="disabilityLabel" aria-describedby="disabilityDescription">

                                @foreach ($disabilityOptions as $disability)

                                    <label class="ds-disability-option">

                                        <input
                                            type="checkbox"
                                            name="disability_types[]"
                                            value="{{ $disability }}"
                                            @checked(in_array($disability, (array) old('disability_types', []), true))
                                        >

                                        <span>{{ $disability }}</span>

                                    </label>

                                @endforeach

                            </div>

                            @error('disability_types')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            @error('disability_types.*')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Password --}}
                        <div class="mb-3">

                            <label for="password" class="ds-register-label">
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control ds-register-input"
                                placeholder="12 to 128 characters"
                                minlength="12"
                                maxlength="128"
                                autocomplete="new-password"
                                required
                            >

                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        {{-- Confirm Password --}}
                        <div class="mb-4">

                            <label for="password_confirmation" class="ds-register-label">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control ds-register-input"
                                placeholder="Re-enter your password"
                                minlength="12"
                                maxlength="128"
                                autocomplete="new-password"
                                required
                            >

                        </div>


                        {{-- Register Button --}}
                        <button type="submit" class="ds-register-button w-100">

                            Create Account

                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>

                    </form>


                    {{-- Login Link --}}
                    <div class="ds-register-login text-center mt-4">

                        Already have an account?

                        <a href="{{ route('authentication.login') }}">
                            Login here
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/authentication/register.js') }}"></script>
@endpush
