<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResolutionAction extends Model
{
    protected $fillable = ['code', 'name'];
    public $timestamps = false;
}
