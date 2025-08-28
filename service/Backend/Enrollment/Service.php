<?php

namespace Service\Backend\Enrollment;

use App\Models\Enrollment\Enrollment;
use App\Models\Student\Student;
use Illuminate\Support\Facades\DB;
use App\Models\Student\StudentRecord;
use App\Models\Parent\ParentInfo;

class Service 
{
    // service/Backend/Enrollment/Service.php
    public function getAllEnrollment()
    {
        $enrollments = Enrollment::with('student', 'academicProgram', 'academicLevel', 'academicYear')
            ->paginate(request('pgn', 25));

        $academicProgram = DB::table('academic_programs')->pluck('name', 'id');
        $academicYear = DB::table('academic_years')->pluck('name', 'id');
        $academicLevel = DB::table('academic_levels')->pluck('level_name', 'id');

        $data = [
            'enrollments' => $enrollments,
            'academic_program' => $academicProgram,
            'academic_year' => $academicYear,
            'academic_level' => $academicLevel,
        ];

        return $data;
    }


public function getFilteredEnrollments($filters)
{
    $query = Enrollment::with('student', 'academicYear', 'academicLevel', 'academicProgram')
    ->where('status', 'pending'); // Add this line
    if (!empty($filters['student_name'])) {
        $query->whereHas('student', function ($q) use ($filters) {
            $q->where('name', 'like', '%' . $filters['student_name'] . '%');
        });
    }

    if (!empty($filters['academic_year'])) {
        $query->whereHas('academicYear', function ($q) use ($filters) {
            $q->where('name', 'like', '%' . $filters['academic_year'] . '%');
        });
    }

    if (!empty($filters['academic_level'])) {
        $query->whereHas('academicLevel', function ($q) use ($filters) {
            $q->where('level_name', 'like', '%' . $filters['academic_level'] . '%');
        });
    }

    if (!empty($filters['academic_program'])) {
        $query->whereHas('academicProgram', function ($q) use ($filters) {
            $q->where('name', 'like', '%' . $filters['academic_program'] . '%');
        });
    }

    if (!empty($filters['enrollment_date'])) {
        $query->whereDate('enrollment_date', $filters['enrollment_date']);
    }

    return $query->paginate(request('pgn', 25));
}


    public function storeEnrollment($request, $enrollment, $path)
    {
        // dd($request->all());
        $data = [
            'name' => $request->name,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'student_id' => $request->student_id,
            'academic_year_id' => $request->academic_year,
            'academic_program_id' => $request->academic_program,
            'academic_level_id' => $request->academic_level,
            'roll_no' => $request->roll_no,
            'enrollment_date' => $request->enrollment_date,
            'status' => 'pending',
        ];

        $user_id = auth()->user()->id;
        $studentInfo = Student::with('parentmodels', 'studentRecords')->where('user_id', $user_id)->first();
        $currentEnroll = Enrollment::where('student_id', $studentInfo->id)->where('status', 'pending')->first();

        if ($currentEnroll) {
            $currentEnroll->update($data);
            return $enrollment;
        } else {
            $enrollment= Enrollment::create($data);
            return $enrollment;
        }
        
    }

    public function deleteEnrollment($enrollment)
    {
        if ($enrollment) {
            $enrollment->delete();
        }
    }

    public function enrollmentList()
    {
       $enrollments=Enrollment::with('student', 'academicYear','academicLevel','academicProgram')->paginate(request('pgn', 25));
       return $enrollments;
    }

    public function studentApproved($enrollment)
    {
        $enrollment->update(['status' => 'approved']);
        return $enrollment;
    }
    
}
