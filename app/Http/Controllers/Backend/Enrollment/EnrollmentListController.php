<?php

namespace App\Http\Controllers\Backend\Enrollment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Service\Backend\Enrollment\Service;

class EnrollmentListController extends Controller
{
    private $enrollmentService;
    private $base_path = "pages.backend.enrollment.";
    public function __construct(Service $enrollmentService)
    {
        $this->enrollmentService = $enrollmentService;
    }
    public function showList(Request $request): View
    {
        $filters = $request->only(['student_name', 'academic_year', 'academic_level', 'academic_program', 'enrollment_date']);
        $responses = $this->enrollmentService->getFilteredEnrollments($filters);
        return viewPath($this->base_path.'enrollment_list', ['students' => $responses]);
    }
}
