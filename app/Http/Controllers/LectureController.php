<?php

namespace App\Http\Controllers;

use App\Services\LectureService;
use Illuminate\Http\Request;

class LectureController extends Controller
{
    protected LectureService $lectureService;

    public function __construct(LectureService $lectureService){
        $this->lectureService = $lectureService;
    }
    public function newLecture(Request $request){
        $file = $request->file('uploadFile');
        $courseId = $request->input('courseId');
        $structuredData = $this->lectureService->parseAndStructure($file, $courseId);
        $savedLecture = $this->lectureService->saveLecture($courseId, $structuredData);
        return response()->json($savedLecture);
    }

    public function getLecturesWithCourse(Request $request)
    {
        $courseId = $request->input('course_id');
        return response()->json($this->lectureService->getLecturesWithCourse($courseId));
    }

    public function lectureGetById(Request $request)
    {
        $lectureId = $request->input('lecture_id');
        return response()->json($this->lectureService->lectureGetById($lectureId));
    }
}
