<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    

    protected $table = 'teachers';
    protected $fillable = [
        'department_id',
        'teacher_name',
        'date_of_birth',
        'email',
        'phone',
        'address',
    ];


    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function course_details()
    {
        return $this->hasMany(courseDetail::class, 'teacher_id');
    }


    public function scopeFilter($query)
    {
        
        if (request()->has('department_name')) {
            $query->whereHas('department', function ($q) {
                $q->where('department_name', 'like', '%' . request()->input('department_name') . '%');
            });
        }

        if (request()->has('teacher_name')) {
            $query->where('teacher_name', 'like', '%' . request()->input('teacher_name') . '%');
        }

        return $query;
    }
}
