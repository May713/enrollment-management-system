<?php

namespace App\Http\Controllers\Backend\Students\StudentRecord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Domain\Application\Usecases\Dashboard\Usecase;
use Service\Backend\StudentRecord\Service;
use Illuminate\View\View;
use App\Models\Student\StudentRecord;
use App\Models\Student\Student;

class StudentRecordController extends Controller
{
    private $studentRecordService;
    private $base_path = "pages.backend.studentRecord.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $studentRecordService)
    {
        $this->studentRecordService = $studentRecordService;
    }
    public function store(Request $request, Student $student)
    {
        
        $request->validate([
            'academic_year' => 'required',
            'grade_level'=> 'required',
            'enrollmentdate' => 'required|date',
            'graduation_date' => 'required|date',
            'roll_no' => 'required|string|max:255',
            'status' => 'required',
        ]);
        
        $studentRecord = $this->studentRecordService->storeStudentRecord($request, $student);
        
        if(!$studentRecord) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return  redirect()->route('enrollments.index')->with('success', 'Successfully Record Save.');

    }
    
    

    public function update(Request $request, StudentRecord $studentRecord)
    {
       
        $request->validate([
            'academic_year' => 'required',
            'grade_level' => 'required',
            'enrollment_date' => 'required|date',
            'graduation_date' => 'required|date',
            'roll_no' => 'required|string|max:255',
            'status' => 'required',
        ]);


        $studentRecord = $this->studentRecordService->updateStudentRecord($request, $studentRecord);

        if(!$studentRecord) {
            return jsonResponse('error', 'Something went wrong!');
        }
        return  redirect()->route('enrollments.index')->with('success', 'Successfully Record Update.');
        // return jsonResponse('success', 'Successfully Saved.', route('enrollments.index'));
    }

    // /**
    //  * delete user
    //  */
    public function destroy(StudentRecord $studentRecord)
    {
        $this->studentRecordService->deleteStudentRecord($studentRecord);

        return jsonResponse('success', 'Successfully Deleted.', route('enrollments.index'));
    }

    public function fetchStudentRecord($id)
    {
        // Logic to fetch student record based on $id
        $studentRecord = StudentRecord::findOrFail($id); // Adjust with your actual model and logic

        return response()->json($studentRecord);
    }

}
