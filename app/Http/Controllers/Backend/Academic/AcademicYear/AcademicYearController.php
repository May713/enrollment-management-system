<?php

namespace App\Http\Controllers\Backend\Academic\AcademicYear;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use  Service\Backend\AcademicYear\Service;
use App\Models\Academic\AcademicYear;


class AcademicYearController extends Controller
{
    //
    private $AcademicYearService;
    private $base_path = "pages.academicYear.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $AcademicYearService)
    {
        $this->AcademicYearService = $AcademicYearService;
    }
    /**
     * User list page.
     *
     * @return view() 
     */

     public function index()
    {
        $data=$this->AcademicYearService->showAcademicYear();
        // dd($data);
        return viewPath($this->base_path.'index', ['data' =>$data] );
    }

    public function storeAcademicYear(Request $request)
    {
        // dd($request->all());
        $academic_year = $this->AcademicYearService->createAcademicYear($request);
        if(!$academic_year) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('academicyear.index'));
    }

    public function destroy(AcademicYear $academic)
    {
        $this->AcademicYearService->deleteAcademicYear($academic);

        return jsonResponse('success', 'Successfully Deleted.', route('academicyear.index'));
    }

    public function update(Request $request, AcademicYear $year)
    {   

        if(!$request->academic_level_id){
            return jsonResponse('error', 'Please Select Academic Level!');
        }
        $response = $this->AcademicYearService->updateAcademicYear($request, $year);
        
        if(!$response) 
        {
            return jsonResponse('error', 'Something went wrong!');
        }
    
        return jsonResponse('success', 'Successfully Saved.', route('academicyear.index'));
    }


}
