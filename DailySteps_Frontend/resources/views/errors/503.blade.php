@extends('layouts.webapp')

@section('title', 'Connection interrupted | DailySteps')

@section('content')
    <div class="container my-auto py-5 text-center">
        <div class="ds-card mx-auto p-4" style="max-width: 540px">
            <h1 class="ds-heading">Let's try again</h1>
            <p role="alert">DailySteps couldn't load this page. Please check the connection and try again.</p>
            <a class="btn-ds-honey d-inline-block px-4 py-3"
               href="{{ request()->isMethod('get') ? url()->current() : url('/') }}">Try Again</a>
        </div>
    </div>
@endsection
