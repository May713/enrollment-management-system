<?php

namespace App\Models\Student;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = [
        'student_id',
        'name',
        'email',
        'phone',
        'address',
        'relationship',
        'job',
    ];
    public $timestamps = false; // Disable timestamps


    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
    
}
