<?php

namespace Service\Backend\Teacher;

use App\Models\Course\Teacher;
use App\Models\Course\Department; 
use Illuminate\Support\Facades\DB;


class Service 
{
    public function getAllTeacher(){
    
        $teachers = Teacher::with('department')->filter()->paginate(request('pgn', 25)); // Eager load departments

        // Map the teachers to include department name
    $teachers->getCollection()->transform(function ($teacher) {
        return [
            'id' => $teacher->id,
            'teacher_name' => $teacher->teacher_name,
            'date_of_birth' => $teacher->date_of_birth,
            'email' => $teacher->email,
            'phone' => $teacher->phone,
            'address' => $teacher->address,
            'department_name' => $teacher->department->department_name,
            
        ];
    });
        return $teachers;
    }


    public function storeTeacher($request, $teacher)
    {

        // dd($request);
        $data = $request->all();

        if ($teacher) {
            // Update existing department
            $teacher->update($data);
        } else {
            // Create new department
            $teacher = Teacher::create($data);
        }
        return $teacher;
    }

    public function deleteTeacher($teacher)
    {
        if($teacher) {
            $teacher->delete();
        }
    }

    
}


