@extends('layouts.webapp')

@section('title', 'My Students | DailySteps')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/performance/student.css') }}">
@endpush

@section('content')

<div class="ds-performance-page py-4 py-md-5 flex-grow-1">

    <div class="container">

        {{-- Page Header --}}
        <div class="ds-performance-header mb-4">

            <div>
                <span class="ds-performance-label">
                    TEACHER DASHBOARD
                </span>

                <h1 class="ds-performance-title">
                    My Students
                </h1>

                <p class="ds-performance-subtitle">
                    Welcome, {{ $teacher['name'] }}!
                    Monitor your students' learning progress here.
                </p>
            </div>

            <div class="ds-student-count">
                <i class="bi bi-people-fill"></i>
                <span>{{ count($students) }} {{ count($students) === 1 ? 'Student' : 'Students' }}</span>
            </div>

        </div>


        {{-- Summary --}}
        <div class="ds-student-summary mb-4">

            <div class="ds-summary-card">
                <div class="ds-summary-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div>
                    <h3>{{ count($students) }}</h3>
                    <p>Assigned Students</p>
                </div>
            </div>

        </div>


        {{-- Student List --}}
        <div class="ds-student-section">

            <div class="ds-student-section-header">

                <div>
                    <h2>Student List</h2>
                    <p>Select a student to view their learning performance.</p>
                </div>

                <div class="ds-student-search">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="studentSearch"
                        aria-label="Search by student name or email"
                        placeholder="Search students..."
                    >
                </div>

            </div>


            @if (count($students) > 0)

                <div class="row g-3" id="studentList">

                    @foreach ($students as $student)

                        @php
                            $performance = $student['performance'];

                            $completed = $performance['completed_objects'] ?? 0;
                            $total = $performance['total_objects'] ?? 0;
                            $score = $performance['average_score'] ?? 0;

                            $progress = $total > 0
                                ? min(100, round(($completed / $total) * 100))
                                : 0;
                        @endphp

                        <div
                            class="col-md-6 col-lg-4 student-item"
                            data-name="{{ strtolower($student['name']) }}"
                            data-email="{{ strtolower($student['email']) }}"
                        >

                            <a
                                href="{{ route('performance.student', ['id' => $student['user_id']]) }}"
                                class="ds-student-card"
                            >

                                <div class="ds-student-card-top">

                                    <div class="ds-student-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <div class="ds-student-info">

                                        <h3>{{ $student['name'] }}</h3>

                                        <p>{{ $student['email'] }}</p>

                                    </div>

                                    <i class="bi bi-chevron-right ds-student-arrow"></i>

                                </div>


                                <div class="ds-student-progress">

                                    <div class="ds-progress-heading">
                                        <span>Objects Completed</span>

                                        <strong>
                                            {{ $completed }}/{{ $total }}
                                        </strong>
                                    </div>

                                    <div class="progress ds-progress-bar">

                                        <div
                                            class="progress-bar"
                                            role="progressbar"
                                            aria-label="Objects completed"
                                            style="width: {{ $progress }}%"
                                            aria-valuenow="{{ $progress }}"
                                            aria-valuemin="0"
                                            aria-valuemax="100"
                                        ></div>

                                    </div>

                                </div>


                                <div class="ds-student-card-footer">

                                    <div>
                                        <i class="bi bi-clipboard-check"></i>
                                        {{ $performance['assessment_attempts'] }}
                                        {{ $performance['assessment_attempts'] === 1 ? 'Attempt' : 'Attempts' }}
                                    </div>

                                    <div>
                                        <i class="bi bi-star-fill"></i>
                                        {{ $performance['average_score'] === null ? 'No score yet' : $score.'%' }}
                                    </div>

                                </div>

                            </a>

                        </div>

                    @endforeach

                </div>


                <div id="noSearchResults" class="ds-empty-state d-none">
                    <i class="bi bi-search"></i>
                    <h3>No students found</h3>
                    <p>Try searching with another name or email address.</p>
                </div>

            @else

                <div class="ds-empty-state">

                    <i class="bi bi-people"></i>

                    <h3>No Students Yet</h3>

                    <p>
                        Students who select you during registration
                        will appear here.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('studentSearch');
    const studentItems = document.querySelectorAll('.student-item');
    const noResults = document.getElementById('noSearchResults');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        studentItems.forEach(function (item) {

            const name = item.dataset.name || '';
            const email = item.dataset.email || '';

            const matches =
                name.includes(keyword) || email.includes(keyword);

            item.classList.toggle('d-none', !matches);

            if (matches) visibleCount++;
        });

        if (noResults) {
            noResults.classList.toggle(
                'd-none',
                visibleCount !== 0
            );
        }

    });

});
</script>
@endpush
