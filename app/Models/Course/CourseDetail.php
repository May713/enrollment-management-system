<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Academic\AcademicYear;
use App\Models\Course\Course;
use App\Models\Course\Teacher;
use App\Models\Course\Semester;
class CourseDetail extends Model
{
    use HasFactory;
    protected $table = 'course_details';
    protected $fillable = ['id', 'course_id', 'teacher_id','academic_year_id','semester_id'];
    
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }
}
