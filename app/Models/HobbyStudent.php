<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;


#[Fillable(['student_id', 'hobby_id'])]
class HobbyStudent extends Model
{
    protected $table = 'hobby_student';

}
