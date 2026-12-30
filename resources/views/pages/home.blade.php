@extends('layouts.app')

@section('title', 'Home | Al-Awn Electric')

@section('content')
    <div class="p-5 mb-5 bg-light border rounded-3 text-center">
        <h1 class="display-5 fw-bold">Al-Awn Electric</h1>
        <p class="lead">Online courses for every educational stage, from primary school to university.</p>
        <a href="{{ route('courses.index') }}" class="btn btn-primary btn-lg">Browse All Courses</a>
    </div>

    <h2 class="mb-4">Choose your stage</h2>
    <div class="row g-4">
        @foreach (['primary' => 'Primary', 'preparatory' => 'Preparatory', 'secondary' => 'Secondary', 'university' => 'University'] as $key => $label)
            <div class="col-md-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">{{ $label }}</h5>
                        <a href="{{ route('courses.stage', $key) }}" class="btn btn-outline-primary">View courses</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
