<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Support\Facades\DB;

class CourseService
{
    public function save(array $data): Course
    {
        return DB::transaction(function () use ($data) {
            $course = Course::create([
                'name_course' => $data['name_course'],
                'id_user_create' => $data['id_user_create']
                ]);
            return $course;
        });
    }

    public function getAllCourses():array
    {
        return Course::all()->map(function ($course) {
            return [
                'id_course' => $course->id,
                'name_course' => $course->name_course,
            ];
        })->toArray();
    }
}
