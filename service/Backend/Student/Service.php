<?php

namespace Service\Backend\Student;

use Illuminate\Http\Request;
use App\Models\Student\Student;
use Illuminate\Support\Facades\DB;
use App\Models\Enrollment\Enrollment;
use App\Models\Academic\AcademicLevel;

class Service 
{
    public function getAllStudent(){
    $students = DB::table('students')->where('id', 1)->paginate(10);
     return $students;
    }
    

    public function storeStudent($request, $student)
    {

        // dd($request);
        $data = $request->all();

        if ($student) {
            // Update existing department
            $student->update($data);
        } else {
            // Create new department
            $student = Student::create($data);
        }
        return $student;
    }

    public function showStudentList(){
        $students=DB::table('students')->paginate(10);
        return $students;
    }


    public function studentInfo(){
        $user_id = auth()->user()->id;
        $studentInfo = Student::with('parentmodels','studentRecords')->where('user_id',$user_id)->first();
        // dd($studentInfo);
        // $student_id = 
        $currentEnroll = Enrollment::where('student_id',$studentInfo->id)->where('status','pending')->first();
        
        return ['student' => $studentInfo,'currentEnroll'=> $currentEnroll,];
    }
    
}




