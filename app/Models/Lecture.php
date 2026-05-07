<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecture extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'discipline_name',
        'number_hours',
        'type_lecture',
        'content'
    ];
    public function courses()
    {
        return $this->belongsTo(Course::class);
    }
}
