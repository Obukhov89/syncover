<?php

namespace App\Http\Controllers;

use App\Services\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    protected CourseService $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function saveCourse(Request $request): \Illuminate\Http\JsonResponse|\App\Models\Course
    {
        $data = $request->all();
        try {
            return $this->courseService->save($data);
        } catch (\Exception $exception) {
            return response()->json(['error' => $exception->getMessage()]);
        }
    }

    public function getAllCourses(): \Illuminate\Http\JsonResponse|\App\Models\Course
    {
        return response()->json($this->courseService->getAllCourses());
    }
}
