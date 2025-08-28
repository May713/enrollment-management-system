<?php

namespace App\Http\Controllers\Backend\Students;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentRegisterController extends Controller
{
    // 
    private $base_path = 'pages.backend.student.student_register_list';
    public function showStudentRegister()
    {
        return viewPath('pages.backend.student.student_register_list',[]);
    }
}
