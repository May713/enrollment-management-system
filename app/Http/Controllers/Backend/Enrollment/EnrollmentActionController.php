<?php

namespace App\Http\Controllers\Backend\Enrollment;

use App\Http\Controllers\Controller;
use App\Models\Enrollment\Enrollment;
use Illuminate\Http\Request;
use Service\Backend\Enrollment\Service;

class EnrollmentActionController extends Controller
{
    private $enrollmentService;
    private $base_path = "pages.backend.enrollment.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $enrollmentService)
    {
        $this->enrollmentService = $enrollmentService;
    }

    public function approvedAction(Enrollment $enrollment)
    {
        // dd($enrollment);
        $response = $this->enrollmentService->studentApproved($enrollment);
        // dd($response);
        if(!$response) 
        {

            return jsonResponse('error', 'Something went wrong!');
        }
        
        return  redirect()->route('enrollments.list')->with('success', 'Success!');
    }
}
