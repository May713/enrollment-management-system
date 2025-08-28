<?php

// Path: C:\laragon\www\project-base-frame\app\Http\Controllers\Frontend\Courses\CourseController.php
// Path: C:\laragon\www\project-base-frame\app\Http\Controllers\Frontend\Courses\CourseController.php

namespace App\Http\Controllers\Frontend\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Service\Frontend\Courses\Service;

class CourseController extends Controller
{
    protected $service;

    public function __construct(Service $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $programName = 'Computer Science';
        $courses = $this->service->getCoursesWithDetails($programName);
        $title = "Computer Science Courses";
        return view('pages.frontend.courses.index', compact('courses', 'title'));
    }

    public function show()
    {
        $programName = 'Computer Technology';
        $courses = $this->service->getCoursesWithDetails($programName);
        $title = "Computer Technology Courses";
        return view('pages.frontend.courses.index', compact('courses', 'title'));
    }

    public function display()
    {
        $programName = 'Computer Science and Technology';
        $courses = $this->service->getCoursesWithDetails($programName);
        $title = "Computer Science & Technology Courses";
        return view('pages.frontend.courses.index', compact('courses', 'title'));
    }
}
