<?php

namespace App\Http\Controllers\Backend\Students;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntranceImportRequest;
use App\Imports\EntranceImport;
use App\Models\Student\Entrance; 
use Illuminate\Http\Request;
use Maatwebsite\Excel\Validators\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Exceptions\NoTypeDetectedException;
use Maatwebsite\Excel\Facades\Excel;

class EntranceController extends Controller
{
    private $base_path = 'pages.backend.student.';
   
    public function studentEntrance(): View
    {
        $entrances = Entrance::paginate(15); // Paginate results with 15 per page
        return viewPath($this->base_path . 'entrance', compact('entrances'));
    }
    
    public function studentImport(EntranceImportRequest $request)
    {
        $status= Excel::Import(new EntranceImport, $request->file('entrance_file'));
        // dd($status);
        if($status==true){
         return  redirect()->route('student.entrance')->with('success', 'Data imported success!');
        }else{
            return  redirect()->route('student.entrance')->with('success', 'Data imported success!');
        }
    }
}
