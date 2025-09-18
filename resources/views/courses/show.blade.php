@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>{{ $course->title }}</h2>
                </div>

                <div class="card-body">
                    <div class="mb-4">
                        <h4>Description</h4>
                        <p>{{ $course->description }}</p>
                    </div>

                    <div class="mb-4">
                        <h4>Price</h4>
                        <p class="h5 text-primary">₹{{ number_format($course->price, 2) }}</p>
                    </div>

                    <div class="mb-4">
                        <h4>Enrollment Status</h4>
                        @if(Auth::check())
                            @if(Auth::user()->isStudent())
                                @if(Auth::user()->courses->contains($course->id))
                                    <span class="badge bg-success">You are enrolled in this course</span>
                                @else
                                    <form action="{{ route('courses.enroll', $course) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" class="btn btn-success">Enroll in this Course</button>
                                    </form>
                                @endif
                            @endif
                        @else
                            <p class="text-muted">Please log in to enroll in this course.</p>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
                        
                        @can('update', $course)
                            <div>
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">Edit Course</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this course?')">Delete Course</button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection