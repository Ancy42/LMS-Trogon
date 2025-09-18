<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::withCount('enrollments');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $courses = $query->get()->map(function($course) {
            return [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'price' => (float) $course->price,
                'enrolled_students_count' => $course->enrollments_count,
                'is_enrolled' => Auth::check() ? Auth::user()->courses->contains($course->id) : false,
                'created_at' => $course->created_at->toISOString(),
                'updated_at' => $course->updated_at->toISOString()
            ];
        });

        return response()->json([
            'data' => $courses,
            'message' => 'Courses retrieved successfully'
        ]);
    }

    public function show(Course $course)
    {
        $course->loadCount('enrollments');

        return response()->json([
            'data' => [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'price' => (float) $course->price,
                'enrolled_students_count' => $course->enrollments_count,
                'is_enrolled' => Auth::check() ? Auth::user()->courses->contains($course->id) : false,
                'created_at' => $course->created_at->toISOString(),
                'updated_at' => $course->updated_at->toISOString()
            ],
            'message' => 'Course retrieved successfully'
        ]);
    }

    public function userCourses(Request $request)
    {
        $user = $request->user();
        $courses = $user->courses()->withCount('enrollments')->get()->map(function($course) {
            return [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'price' => (float) $course->price,
                'enrolled_students_count' => $course->enrollments_count,
                'enrolled_at' => $course->pivot->enrolled_at->toISOString(),
                'created_at' => $course->created_at->toISOString(),
                'updated_at' => $course->updated_at->toISOString()
            ];
        });

        return response()->json([
            'data' => $courses,
            'message' => 'User courses retrieved successfully'
        ]);
    }

    public function enroll(Request $request, Course $course)
    {
        $user = $request->user();

        if (!$user->isStudent()) {
            return response()->json([
                'message' => 'Only students can enroll in courses.'
            ], 403);
        }

        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return response()->json([
                'message' => 'You are already enrolled in this course.'
            ], 409);
        }
        
        $user->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'message' => 'Successfully enrolled in ' . $course->title,
            'data' => [
                'course_id' => $course->id,
                'course_title' => $course->title,
                'enrolled_at' => now()->toISOString()
            ]
        ], 201);
    }
}
