@extends('layouts.app')

@section('title', $heading . ' | Al-Awn Electric')

@section('content')
    <h1 class="mb-3">{{ $heading }}</h1>

    <div class="mb-4">
        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-secondary">All</a>
        <a href="{{ route('courses.stage', 'primary') }}" class="btn btn-sm btn-outline-primary">Primary</a>
        <a href="{{ route('courses.stage', 'preparatory') }}" class="btn btn-sm btn-outline-primary">Preparatory</a>
        <a href="{{ route('courses.stage', 'secondary') }}" class="btn btn-sm btn-outline-primary">Secondary</a>
        <a href="{{ route('courses.stage', 'university') }}" class="btn btn-sm btn-outline-primary">University</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Course</th>
                    <th>Stage</th>
                    <th>Instructor</th>
                    <th>Duration</th>
                    <th>Price (NIS)</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr class="{{ $loop->first ? 'table-warning' : '' }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $course['title'] }}
                            @if ($loop->first)
                                <span class="badge bg-primary">First</span>
                            @endif
                            @if ($course['price'] < 50)
                                <span class="badge bg-danger">Special Offer</span>
                            @endif
                        </td>
                        <td>{{ ucfirst($course['stage']) }}</td>
                        <td>{{ $course['instructor'] }}</td>
                        <td>{{ $course['duration'] }}</td>
                        <td>{{ $course['price'] }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course['id']) }}" class="btn btn-sm btn-primary">Details</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No courses available at the moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
