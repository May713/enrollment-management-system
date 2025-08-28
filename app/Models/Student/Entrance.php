<?php

namespace App\Models\Student;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrance extends Model
{
    use HasFactory;
    protected $table = 'entrances';
    protected $fillable = [
        'roll_no',
        'nrc',
        'name',
        'total_marks',
        'pass_year',
    ];
}
