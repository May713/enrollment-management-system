<?php

namespace Service\Backend\AcademicProgram;

use App\Models\Academic\AcademicProgramLevel;
use Illuminate\Support\Facades\DB;
use App\Models\Academic\AcademicProgram;

class Service
{
    public function showAcademicProgram()
    {
        $academic_programs = DB::table('academic_programs')->paginate(10);
        return $academic_programs;
    }

    public function createAcademicProgram($request)
    {
        // dd($request->all());
        $academic =  AcademicProgram::create(['name' => $request->academic]);
        return $academic;
    }

    public function DeleteAcademicProgram($academic)
    {
        if ($academic) {
            $academic->delete();
        }
    }

    public function updateAcademicProgram($request, AcademicProgram $name = null)
    {
        $academic_program = AcademicProgram::where('name', $request->program)->first();
        if (!$academic_program) {
            $name->update([
                'name' => $request->program
            ]);
            return true;
        } else {
            return false;
        }
    }

    public function storeAcademicAssing($request,$academic_program)
    {
        //  dd($request->all());
        $response =  AcademicProgramLevel::create(
            [
                'academic_program_id' => $academic_program->id,
                'academic_level_id' => $request->academic_level,
            ]);
        return $response;
    }

    public function showAcademicAssign($academic_program)
    {
        $data = AcademicProgramLevel::where('academic_program_id',$academic_program->id)->with('academicLevel')->paginate(10);
        return $data;
    }
}
