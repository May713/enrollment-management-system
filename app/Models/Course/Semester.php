<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;

    protected $table = 'semesters';
    protected $fillable=[
        'name',
        'start_date',
        'end_date',
    ];

    public function course_details()
    {
        return $this->hasMany(CourseDetail::class, 'semester_id');
    }
}

