<?php

namespace App\Models\Academic;
use App\Models\Enrollment\Enrollment;
use App\Models\Course\CourseDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $table = 'academic_years';
    protected $fillable = [
        'id',
        'academic_level_id',
        'name',
        'start_date',
        'end_date'
        // Add other fillable attributes here if needed
    ];

    public function academicLevel()
    {
        return $this->belongsTo(AcademicLevel::class, 'academic_level_id');
    }

    public function course_details()
    {
        return $this->hasMany(CourseDetail::class, 'academic_year_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'academic_year_id');
    }

    public function scopeFilter($query)
    {
        
        if (request()->has('academic_level')) {
            $query->whereHas('academicLevel', function ($q) {
                $q->where('level_name', 'like', '%' . request()->input('academic_level') . '%');
            });
        }

        if (request()->has('academic_year')) {
            $query->where('name', 'like', '%' . request()->input('academic_year') . '%');
        }

        return $query;
    }
}
