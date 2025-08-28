<?php

namespace App\Http\Controllers\Backend\Enrollment;

use App\Http\Controllers\Controller;
use App\Traits\Response\jsonResponseTrait;
use Illuminate\Http\Request;
use Service\Backend\StudentRecord\Service as StudentRecordService;
use Service\Backend\Parent\Service as ParentService;
use Service\Backend\Student\Service as StudentService;
use Service\Backend\Enrollment\Service as EnrollmentService;
use Illuminate\View\View;
use App\Models\Enrollment\Enrollment;
use App\Models\Student\StudentRecord;
use App\Models\Student\Student;
use App\Models\Academic\AcademicYear;
use App\Models\Student\ParentModel;

class EnrollmentController extends Controller
{
    use jsonResponseTrait;
    private $studentService;
    private $studentRecordService;
    private $parentService;
    private $enrollmentService;
    private $base_path = "pages.backend.enrollment.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(StudentService $studentService, StudentRecordService $studentRecordService, ParentService $parentService, EnrollmentService $enrollmentService)
    {
        $this->studentService = $studentService;
        $this->studentRecordService = $studentRecordService;
        $this->parentService = $parentService;
        $this->enrollmentService = $enrollmentService;
        
    }

    /**
     * User list page.
     *
     * @return view() 
     */
    public function index(): View
    {   
        $response = $this->studentService->studentInfo(); 
        $data = $this->enrollmentService->getAllEnrollment();
        return viewPath($this->base_path.'index', [
            'student' => $response['student'],
            'currentEnroll' => $response['currentEnroll'],
            'data' => $data,
        ]);
    }

    public function store(Request $request, Enrollment $enrollment = null,Student $student = null)
    {
        
        // dd($request->all());
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year' => 'required|string|max:255',
            'academic_program' => 'required|string|max:255',
            'academic_level' => 'required',
            'roll_no' => 'required|string|max:255',
            'enrollment_date' => 'required|date',
        ]);
        // $file = $request->file('profile');
        // $path = $file->store('uploads', 'public');
        $year = Enrollment::where('academic_year_id', $request->academic_year)
               ->where('student_id', $request->student_id) // Assuming you have student_id in your request
               ->first();
        $name = Student::where('name', $request->name)->first();
        if ($year && $name) {
        return redirect()->route('enrollments.index')->with('error', 'You cannot enroll more than once in the same academic year.');
        }

        $path = 'path_to_save'; // Define your path logic here
        $enrollment = $this->enrollmentService->storeEnrollment($request, $enrollment, $path);
        return redirect()->route('enrollments.index')->with('success', 'Successfully Enrolled.');


        
        
        // $enrollment = $this->enrollmentService->storeEnrollment($request, $enrollment, $path);
        // return redirect()->route('enrollments.index')->with('success', 'Successfully Enrolled.');
        


        // $parent = $this->parentService->storeParent($request, $student);
        // if($request->academic_level == 1 && empty($parents)){
        //     return redirect()->route('enrollments.index')->with('error', 'Please Fill ParentInfo.');
        //    }
        //    else {
        //     return redirect()->route('enrollments.index')->with('error', 'Please Fill StudentInfo and ParentInfo.');  
        //    } 
        //  if ($request->academic_level == 1 && !empty($parents)) {
                
        //     $enrollment = $this->enrollmentService->storeEnrollment($request, $enrollment, $path);
            
        //      return redirect()->route('enrollments.index')->with('success', 'Successfully Enrolled.');
        //     }

    }

    public function showStudentRecords($studentId)
    {
        $student = Student::findOrFail($studentId); // Fetch the student by ID
        $studentRecords = StudentRecord::where('student_id', $studentId)->get();
        
        return view('pages.backend.enrollment.student_records', [
            'studentRecords' => $studentRecords,
            'studentName' => $student->name // Pass student's name to the view
        ]);
    }


    public function showParentInfo(Student $student)
    {
        $parents = $student->parentmodels; // Assuming the relationship is defined in Student model

        return view('pages.backend.enrollment.parent_info', [
            'student' => $student,
            'parents' => $parents,
        ]);
    }


}
