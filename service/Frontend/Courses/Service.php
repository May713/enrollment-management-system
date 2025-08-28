<?php 

// Path: C:\laragon\www\project-base-frame\service\Frontend\Courses\Service.php

namespace Service\Frontend\Courses;

use App\Models\Course\CourseDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Service
{
    public function getCoursesWithDetails($programName)
    {
        $today = Carbon::today()->toDateString();

        return CourseDetail::with(['course.academicLevel', 'academicYear', 'semester', 'teacher'])
            ->whereHas('course.academicProgram', function($query) use ($programName) {
                $query->where('name', $programName);
            })
            ->whereHas('academicYear', function($query) use ($today) {
                $query->where('start_date', '<=', $today)->where('end_date', '>=', $today);
            })
            ->whereHas('semester', function($query) use ($today) {
                $query->where('start_date', '<=', $today)->where('end_date', '>=', $today);
            })
            ->get();
    }
}
