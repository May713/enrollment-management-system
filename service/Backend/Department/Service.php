<?php

namespace Service\Backend\Department;

use App\Models\Course\Department;
use Illuminate\Support\Facades\DB;


class Service 
{
    public function getAllDepartment(){
    
        $query = Department::query();

        if (request()->has('department_name')) {
            $query->where('department_name', 'like', '%' . request()->input('department_name') . '%');
        }

        if (request()->has('description')) {
            $query->where('description', 'like', '%' . request()->input('description') . '%');
        }

        if (request()->has('head_of_department')) {
            $query->where('head_of_department', 'like', '%' . request()->input('head_of_department') . '%');
        }

        if (request()->has('room_no')) {
            $query->where('room_no', 'like', '%' . request()->input('room_no') . '%');
        }

        $departments = $query->paginate(request('pgn', 5));

        return $departments;
    }


    public function storeDepartment($request, $department)
    {

        // dd($request);
        $data = $request->all();

        if ($department) {
            // Update existing department
            $department->update($data);
        } else {
            // Create new department
            $department = Department::create($data);
        }
        return $department;
    }

    public function deleteDepartment($department)
    {
        if($department) {
            $department->delete();
        }
    }

    
}

