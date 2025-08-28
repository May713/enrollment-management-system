<?php

namespace App\Models\Academic;

use App\Models\Course\Course;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicLevel extends Model
{
    use HasFactory;

    protected $table = 'academic_levels';
    protected $fillable = [

        'level_name'
    ];


    public function academicYears()
    {
        return $this->hasMany(AcademicYear::class, 'academic_level_id');
    }

    public function academicProgramLevels()
    {
        return $this->hasMany(AcademicProgramLevel::class, 'academic_level_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'academic_level_id');
    }
}
