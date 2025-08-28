<?php

namespace App\Http\Controllers\Backend\Academic\AcademicLevel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Service\Backend\AcademicLevel\Service;
use App\Models\Academic\AcademicLevel;

class AcademicLevelController extends Controller
{
    //
    private $AcademicLevelService;
    private $base_path = "pages.academicLevel.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $AcademicLevelService)
    {
        $this->AcademicLevelService = $AcademicLevelService;
    }
    /**
     * User list page.
     *
     * @return view() 
     */

     public function index()
    {
        $academic_levels=$this->AcademicLevelService->showAcademicLevel();
        // dd($this->base_path.'index');
        return viewPath($this->base_path.'index', ['academic_levels' =>$academic_levels] );
    }

    public function storeAcademicLevel(Request $request){
        // dd($request);
        $academic = $this->AcademicLevelService->createAcademicLevel($request);

        if(!$academic) {

            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('academiclevel.index'));
       
    }

    public function destroy(AcademicLevel $academic)
    {
        $this->AcademicLevelService->deleteAcademicLevel($academic);

        return jsonResponse('success', 'Successfully Deleted.', route('academiclevel.index'));
    }

   
    public function update(Request $request, AcademicLevel $level)
    {

        $response = $this->AcademicLevelService->updateAcademicLevel($request, $level);
        if($response==true){
            return jsonResponse('success', 'Successfully Saved.', route('academiclevel.index'));
        }else{
            return jsonResponse('error', 'Duplicate Name.', route('academiclevel.index'));
        }
       
    }
    
}
