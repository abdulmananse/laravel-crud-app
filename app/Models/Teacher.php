<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['name'];

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
