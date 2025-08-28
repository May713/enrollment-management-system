<?php

namespace App\Models\Academic;

use App\Models\Enrollment\Enrollment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicProgramLevel extends Model
{
    use HasFactory;

    protected $table = 'academic_program_levels';

    protected $fillable = ['academic_program_id','academic_level_id'];
    public $timestamps = false; 
    public function academicProgram()
    {
        return $this->belongsTo(AcademicProgram::class, 'academic_program_id');
    }

    public function academicLevel()
    {
        return $this->belongsTo(AcademicLevel::class, 'academic_level_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'academic_program_level_id');
    }

}
