<?php

namespace App\Models\Student;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Academic\AcademicYear;  // Adjust the namespace as needed

class StudentRecord extends Model
{
    use HasFactory;

    protected $table = 'student_records';


    protected $fillable = [
        'student_id',
        'academic_year',
        'grade_level',
        'enrollment_date',
        'graduation_date',
        'roll_no',
        'status',
    ];
    public $timestamps = false; // Disable timestamps

    



    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Assuming AcademicYear is a model and 'academic_year_id' is a foreign key in student_records table
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year');
    }
}
