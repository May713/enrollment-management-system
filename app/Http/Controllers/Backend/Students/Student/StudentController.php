<?php

namespace App\Http\Controllers\Backend\Students\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Domain\Application\Usecases\Dashboard\Usecase;
use Service\Backend\Student\Service;
use Illuminate\View\View;
use App\Models\Student\Student;

class StudentController extends Controller
{

    private $studentService;
    private $base_path = "pages.backend.enrollment.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $studentService)
    {
        $this->studentService = $studentService;
    }
    public function store(Request $request, Student $student=null)
    {
        // dd($request);
        $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender'=> 'required',
            'email' => 'required|email|max:255',
            'phone' => 'required|numeric|digits_between:8,15',
            'address' => 'required|string|max:255',
        ]);
        
        $student = $this->studentService->storeStudent($request, $student);
        
        if(!$student) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('enrollments.index'));
    }
}
