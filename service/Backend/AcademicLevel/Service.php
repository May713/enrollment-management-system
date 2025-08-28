<?php

namespace Service\Backend\AcademicLevel;

use Illuminate\Support\Facades\DB;
use App\Models\Academic\AcademicLevel;

class Service 
{
    public function showAcademicLevel()
    {
     $academic_levels=DB::table('academic_levels')->paginate(10);
     return $academic_levels;
    }

    
    public function createAcademicLevel($request){
        // dd($request->all());
        $academic =  AcademicLevel::create (['level_name'=>$request->academic]);
        return $academic;

     }

     public function DeleteAcademicLevel($academic)
    {
        if($academic) {
            $academic->delete();
        }
    }

    public function updateAcademicLevel($request, AcademicLevel $level = null)
    {
        $academic_level = AcademicLevel::where('level_name',$request->level_name)->first();
        if(!$academic_level){
            $level->update([
                'level_name'=>$request->level_name
            ]);
            return true;
        }else{
            return false;
        }
    }

}


