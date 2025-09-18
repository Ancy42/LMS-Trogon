@extends('layouts.app')

@section('content')
<div class="container">
    <h1>My Courses</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-primary">View Course</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            You haven't enrolled in any courses yet. <a href="{{ route('courses.index') }}">Browse courses</a>
        </div>
    @endif
</div>
@endsection



