<?php

namespace Service\Backend\Semester;
use Illuminate\Support\Facades\DB;
use App\Models\Course\Semester;
class Service 
{
    public function getAllSemester()
    {
        $semester = DB::table('semesters')->paginate(10);  
        return $semester;
    }
    public function storeSemester($request,$semester)
    {
        $data = $request->all();

        if ($semester) {
            $semester->update($data);
        } else {
            // Create new department
            $semester = Semester::create($data);
        }
        return $semester;
    }

    public function deleteSemester($semester){
        if ($semester) {
            $semester->delete();
        }
    }
       
}


