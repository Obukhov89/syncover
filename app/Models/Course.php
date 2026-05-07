<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name_course', 'id_user_create'];

    public function lectures()
    {
        return $this->hasMany(Lecture::class);
    }
}
