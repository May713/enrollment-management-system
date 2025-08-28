<?php

namespace App\Models\Enrollment;

use App\Models\Academic\AcademicLevel;
use App\Models\Academic\AcademicProgram;
use App\Models\Academic\academicProgramLevel;
use App\Models\Academic\AcademicYear;
use App\Models\Student\Student;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $table = 'enrollments';


    protected $fillable = [
        'student_id',
        'academic_year_id',
        'academic_program_id',
        'academic_level_id',
        'roll_no',
        'photo',
        'enrollment_date',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function academicProgramLevel()
    {
        return $this->belongsTo(AcademicProgramLevel::class, 'academic_program_level_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function academicLevel()
    {
        return $this->belongsTo(AcademicLevel::class, 'academic_level_id');
    }

    public function academicProgram()
    {
        return $this->belongsTo(AcademicProgram::class, 'academic_program_id');
    }

    public function father()
    {
        return $this->hasOne(ParentModel::class)->where('relationship', 'father');
    }
}
