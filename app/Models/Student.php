<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'father_name', 'email'])]
class Student extends Model
{
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function hobbies()
    {
        return $this->belongsToMany(Hobby::class);
    }
}
