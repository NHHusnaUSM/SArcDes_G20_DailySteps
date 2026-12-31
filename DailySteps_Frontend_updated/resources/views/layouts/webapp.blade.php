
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
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Global Application CSS --}}
    <link rel="stylesheet"
          href="{{ asset('assets/css/webapp.css') }}">

    {{-- Shared Component CSS --}}
    <link rel="stylesheet"
          href="{{ asset('assets/css/components/header.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/components/footer.css') }}">

    {{-- Page-Specific CSS --}}
    @stack('styles')

</head>

@php

    // Get the active period safely.
    $rawPeriod = $selectedPeriod ?? $period ?? '';

    // Only convert string values to lowercase.
    $activePeriod = is_string($rawPeriod)
        ? strtolower($rawPeriod)
        : '';

    // Apply the appropriate daypart theme.
    $themeClass = in_array(
        $activePeriod,
        ['morning', 'afternoon', 'evening', 'night'],
        true
    )
        ? 'ds-theme-' . $activePeriod
        : '';

@endphp

<body class="d-flex flex-column min-vh-100 ds-sky-bg {{ $themeClass }}">

    {{-- Shared Header --}}
    @include('layouts.header')

    {{-- Main Content --}}
    <main class="flex-grow-1 d-flex flex-column">
        @yield('content')
    </main>

    {{-- Shared Footer --}}
    @include('layouts.footer')

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Page-Specific JavaScript --}}
    @stack('scripts')

</body>
</html>
