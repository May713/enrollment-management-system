<?php

namespace App\Http\Controllers\Backend\Academic\AcademicProgram;

use App\Http\Controllers\Controller;
use App\Models\Academic\AcademicLevel;
use Illuminate\Http\Request;
use Service\Backend\AcademicProgram\Service;
use App\Models\Academic\AcademicProgram;
use Illuminate\View\View;

class AcademicProgramController extends Controller
{
    //
    
    private $academicProgramService;
    private $base_path = "pages.academic_program.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $academicProgramService)
    {
        $this->academicProgramService = $academicProgramService;
    }
    /**
     * User list page.
     *
     * @return view() 
     */

     public function index():View
    {
        $academic_programs = $this->academicProgramService->showAcademicProgram();
        $academic_levels = AcademicLevel::pluck('level_name','id');


        return viewPath($this->base_path.'index', ['academic_programs' => $academic_programs,'academic_levels' => $academic_levels] );
    }

    public function storeAcademicProgram(Request $request){
        // dd($request);
        $academic = $this->academicProgramService->createAcademicProgram($request);

        if(!$academic) {

            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('academicprogram.index'));
       
    }

    public function destroy(AcademicProgram $academic)
    {
        $this->academicProgramService->deleteAcademicProgram($academic);

        return jsonResponse('success', 'Successfully Deleted.', route('academicprogram.index'));
    }
    public function update(Request $request, AcademicProgram $name)
    {

        $response = $this->academicProgramService->updateAcademicProgram($request, $name);
        if($response==true)
        {
            return jsonResponse('success', 'Successfully Saved.', route('academicprogram.index'));
        }
        else
        {
            return jsonResponse('error', 'Duplicate Name.', route('academicprogram.index'));
        }
       
    }

    public function storeAcademicAssign(Request $request,AcademicProgram $academic_program){

        $response = $this->academicProgramService->storeAcademicAssing($request,$academic_program);

        if(!$response) {

            return jsonResponse('error', 'Something went wrong!');
        }
        return  redirect()->route('academicprogram.index')->with('success', 'Success!');
        
       
    }

    

    public function showAcademicAssign(AcademicProgram $academic_program):View
    {
        $response = $this->academicProgramService->showAcademicAssign($academic_program);
        return viewPath($this->base_path.'detail', ['academic_program_details' => $response,'academic_program'=>$academic_program->name]);
    }
}
