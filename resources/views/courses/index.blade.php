@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-between align-items-center mb-4">
        <div class="col">
            <h1>Courses</h1>
        </div>
        @can('create', App\Models\Course::class)
        <div class="col-auto">
            <a href="{{ route('courses.create') }}" class="btn btn-primary">Create New Course</a>
        </div>
        @endcan
    </div>

    <!-- Search Form -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('courses.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search courses by title or description..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Search</button>
                    @if(request('search'))
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-danger">Clear</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($courses->count() > 0)
        <div class="row">
            @foreach($courses as $course)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $course->title }}</h5>
                        <p class="card-text">{{ Str::limit($course->description, 100) }}</p>
                        <p class="card-text"><strong>Price: ₹{{ number_format($course->price, 2) }}</strong></p>
                        <p class="card-text">
                            <small class="text-muted">
                                {{ $course->enrollments_count }} students enrolled
                            </small>
                        </p>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-info btn-sm">View Details</a>
                            
                            @if(Auth::user()->isStudent())
                                @if(!Auth::user()->courses->contains($course->id))
                                    <form action="{{ route('courses.enroll', $course) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Enroll</button>
                                    </form>
                                @else
                                    <span class="badge bg-success">Enrolled</span>
                                @endif
                            @endif
                        </div>

                        @can('update', $course)
                        <div class="mt-2">
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure you want to delete this course?')">Delete</button>
                            </form>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            @if(request('search'))
                No courses found matching your search criteria.
            @else
                No courses available at the moment.
            @endif
        </div>
    @endif
</div>
@endsection