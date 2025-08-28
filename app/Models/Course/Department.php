<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;



    protected $fillable = [
        'department_name',
        'description',
        'head_of_department',
        'room_no',
    ];

    protected $table = 'departments';

    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'department_id');
    }

    
}
