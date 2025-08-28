<?php

namespace Service\Dashboard;

use App\Models\Course\Course;
use App\Models\Course\Teacher;
use App\Models\Student\Student;
use App\Models\Enrollment\Enrollment;



class Service 
{
    public function showDashboard()
    {
        $enrollmentCount = Enrollment::where('status', 'approved')->count();
        $requestCount = Enrollment::where('status', 'pending')->count();
        $teacherCount = Teacher::count();
        $courseCount=Course::count();
        $submittedCount=Enrollment::count();
        $data = [
           'enrollmentCount' => $enrollmentCount,
           'teacherCount' => $teacherCount,
           'courseCount' => $courseCount,
           'requestCount' => $requestCount,
           'submittedCount' => $submittedCount
        ];
        return $data;
    }
}

