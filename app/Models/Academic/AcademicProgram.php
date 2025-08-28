<?php

namespace App\Models\Academic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicProgram extends Model
{
    use HasFactory;

    protected $table = 'academic_programs';
    protected $fillable = [
        
        'name'
    ];

    public function academicProgramLevels()
    {
        return $this->hasMany(AcademicProgramLevel::class, 'academic_program_id');
    }
}
