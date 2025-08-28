<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Academic\AcademicLevel;
use App\Models\Academic\AcademicProgram;
class Course extends Model
{
    use HasFactory;
    protected $table = 'courses';
    protected $fillable = ['id', 'academic_level_id','academic_program_id', 'course_name', 'course_code'];

    public function academicLevel()
    {
        return $this->belongsTo(AcademicLevel::class);
    }

    public function courseDetails()
    {
        return $this->hasMany(CourseDetail::class, 'course_id');
    }


    public function academicProgram()
    {
        return $this->belongsTo(academicProgram::class);
    }

    public function scopeFilter($query)
    {
        if (request()->has('academic_level_id')) {
            $query->whereHas('academicLevel', function ($q) {
                $q->where('level_name', 'like', '%' . request()->input('academic_level_id') . '%');
            });
        }
        
        if (request()->has('course_name')) {
             $query->where('course_name', 'like', '%' . request()->input('course_name') . '%');
        }

        return $query;
    }

    
}
