<?php

namespace App\Models\Student;

use App\Models\Enrollment\Enrollment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'name',
        'nrc_number',
        'date_of_birth',
        'gender',
        'email',
        'phone',
        'address',
        'status'
    ];

    public $timestamps = true; // Disable timestamps

    protected $table = 'students';

    public function parentmodels()
{
    return $this->hasMany(ParentModel::class, 'student_id', 'id');
}

    public function studentRecords()
    {
        return $this->hasMany(StudentRecord::class, 'student_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }
    public function currentEnrollment()
    {
        return $this->belongsTo(Enrollment::class, 'student_id')->where('status','pending')->first();
        
    }
    
    public function father()
    {
        return $this->hasOne(ParentModel::class)->where('relationship', 'father');
    }
}
