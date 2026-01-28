<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index(Request $request)
    {
        $query = Course::query();

        // Get paginated courses (15 per page)
        $courses = $query->orderBy('course_code', 'asc')->paginate(15);

        return view('courses.index', compact('courses'));
    }
}
