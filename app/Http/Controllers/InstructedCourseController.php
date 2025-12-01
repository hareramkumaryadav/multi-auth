<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Helper\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
class InstructedCourseController extends Controller
{
    //
    use ApiResponse;
    // Get Courses Instructed by Authenticated User
    public function getInstructedCourses(Request $request)
    {
        try {
        $this->authorize('viewAny', Course::class);

        $user = $request->user();
        if (!$user) {
            return $this->apiError('User not authenticated', null, 401);
        }
        if($user->role==='admin'){
            $courses = Course::all()->map(function ($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'description' => $course->description,
                    'duration' => $course->duration,
                    'price' => $course->price,
                    'course_code' => $course->course_code,
                    'department' => $course->department,
                    'semester' => $course->semester,

                ];
            });
            return $this->apiSuccess('All Courses retrieved successfully', $courses, 200);
        }
       
        $courses = $user->instructedCourses()->get()->map(function ($course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'description' => $course->description,
                'duration' => $course->duration,
                'price' => $course->price,
                'course_code' => $course->course_code,
                'department' => $course->department,
                'semester' => $course->semester,

            ];
        });
        return $this->apiSuccess('Instructed Courses retrieved successfully', $courses, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);

    }
}
// Assign Course to Authenticated User
    public function assignCourse(Request $request, Course $course)
    {
        try {
             $user = $request->user();
        $this->authorize('create', $user);
       
       
        // Avoid duplicate assignments
        if ($user->instructedCourses()->where('course_id', $course->id)->exists()) {
            return $this->apiError('Course already assigned', null, 409);
        }
        $user->instructedCourses()->attach($course->id);
        return $this->apiSuccess('Course assigned successfully', null, 201);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);

    }
}

    // Remove Course from Authenticated User
     public function removeCourse(Request $request, Course $course)
    {
        try {
        $this->authorize('delete', $course);
        $user = $request->user();
        // Check if the course is assigned
        if (!$user->instructedCourses()->where('course_id', $course->id)->exists()) {
            return $this->apiError('Course not assigned', null, 404);
        }
        $user->instructedCourses()->detach($course->id);
        return $this->apiSuccess('Course removed successfully', null, 200);
    } catch (AuthorizationException $e) {
        return $this->apiError('Unauthorized', null, 403);

    }
}
    // End of removeCourse
    


    
}
