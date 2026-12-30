@extends('layouts.app')

@section('title', $course['title'] . ' | Al-Awn Electric')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="mb-0">{{ $course['title'] }}</h2>
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>ID:</strong> {{ $course['id'] }}</li>
            <li class="list-group-item"><strong>Stage:</strong> {{ ucfirst($course['stage']) }}</li>
            <li class="list-group-item"><strong>Instructor:</strong> {{ $course['instructor'] }}</li>
            <li class="list-group-item"><strong>Duration:</strong> {{ $course['duration'] }}</li>
            <li class="list-group-item"><strong>Price:</strong> {{ $course['price'] }} NIS</li>
            <li class="list-group-item"><strong>Description:</strong> {{ $course['description'] }}</li>
        </ul>
    </div>

    <a href="{{ route('courses.index') }}" class="btn btn-secondary mt-4">Back to courses</a>
@endsection
