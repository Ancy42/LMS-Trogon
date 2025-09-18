<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Enrollment;
class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function enroll(Course $course)
    {
        $user = Auth::user();

        if (!$user->isStudent()) {
            return redirect()->back()->with('error', 'Only students can enroll in courses.');
        }

        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->back()->with('error', 'You are already enrolled in this course.');
        }

        // $user->courses()->attach($course->id);

        $user->courses()->attach($course->id, [
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('my-courses')->with('success', 'Successfully enrolled in ' . $course->title);
    }

    public function myCourses()
    {
        $user = Auth::user();
        $courses = $user->courses()->withPivot('enrolled_at')->get();

        return view('enrollments.my-courses', compact('courses'));
    }

    public function unenroll(Course $course)
    {
        $user = Auth::user();

        if (!$user->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->back()->with('error', 'You are not enrolled in this course.');
        }

        $user->courses()->detach($course->id);

        return redirect()->route('my-courses')
            ->with('success', 'Successfully unenrolled from ' . $course->title);
    }
}
