<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['first_name', 'last_name', 'date_of_birth', 'email', 'phone'];

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'student_class', 'student_id', 'class_id');
    }
}
