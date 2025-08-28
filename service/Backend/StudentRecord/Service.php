<?php

namespace Service\Backend\StudentRecord;

use App\Models\Student\Student;
use App\Models\Student\StudentRecord;
use Illuminate\Http\Request;


class Service 
{
    
    public function getAllStudentRecord(){
    
        $studentRecords = StudentRecord::with('student')->paginate(request('pgn', 25));
        
        // Map the teachers to include department name
        $studentRecords->getCollection()->transform(function ($studentRecord) {
        return [
            'id' => $studentRecord->id,
            'academic_year' => $studentRecord->academic_year,
            'grade_level' => $studentRecord->grade_level,
            'enrollment_date' => $studentRecord->enrollment_date,
            'graduation_date' => $studentRecord->graduation_date,
            'roll_no' => $studentRecord->roll_no,
            'status' => $studentRecord->status,
            'student_name' => $studentRecord->student->name,
            'student_id' => $studentRecord->student->id,
            
        ];
    });
        return $studentRecords;
    }


    public function storeStudentRecord(Request $request, Student $student)
    {    
 
        $data = [
            'student_id' => $student->id,
            "academic_year" => $request->academic_year,
            "grade_level" => $request->grade_level,
            "enrollment_date" => $request->enrollmentdate,
            "graduation_date" => $request->graduation_date,
            "roll_no" => $request->roll_no,
            "status" => $request->status,
        ];
        $studentRecord = StudentRecord::create($data);
        return $studentRecord;
    }

    public function updateStudentRecord($request, StudentRecord $studentRecord)
    {    
 
        $data = $studentRecord->update([
            "academic_year" => $request->academic_year,
            "grade_level" => $request->grade_level,
            "enrollment_date" => $request->enrollment_date,
            "graduation_date" => $request->graduation_date,
            "roll_no" => $request->roll_no,
            "status" => $request->status,
        ]);
        return $data;
    }

    public function deleteStudentRecord($studentRecord)
    {
        if($studentRecord) {
            $studentRecord->delete();
        }
    }
    
    
}




