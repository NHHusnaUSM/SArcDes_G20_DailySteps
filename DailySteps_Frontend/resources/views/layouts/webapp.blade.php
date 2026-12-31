<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'DailySteps')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/webapp.css') }}">

    {{-- Page-Specific Styles --}}
    @stack('styles')

</head>

@php
    $activePeriod = strtolower($selectedPeriod ?? $period ?? '');
    $themeClass = in_array($activePeriod, ['morning', 'afternoon', 'evening', 'night'])
        ? 'ds-theme-' . $activePeriod
        : '';
@endphp

<body class="d-flex flex-column min-vh-100 ds-sky-bg {{ $themeClass }}">

    {{-- Header --}}
    @include('layouts.header')

    {{-- Main Content --}}
    <main class="flex-grow-1 d-flex flex-column">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Page-Specific Scripts --}}
    @stack('scripts')

</body>

</html>