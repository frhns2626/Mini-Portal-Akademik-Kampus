<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class ApiCourseController extends Controller
{
    /**
     * Search courses by name or code.
     */
    public function search(Request $request)
    {
        $query = $request->get('query', '');

        $courses = Course::where('name', 'like', "%{$query}%")
            ->orWhere('course_code', 'like', "%{$query}%")
            ->orWhere('lecturer', 'like', "%{$query}%")
            ->orderBy('course_code', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $courses,
            'count' => $courses->count(),
        ]);
    }
}
