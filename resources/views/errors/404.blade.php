@extends('layouts.app')

@section('title', 'Page Not Found | Al-Awn Electric')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-1 fw-bold text-primary">404</h1>
        <h3 class="mb-3">Page Not Found</h3>
        <p class="text-muted">Sorry, the page you are looking for does not exist.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
    </div>
@endsection
