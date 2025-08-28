<?php

namespace App\Http\Controllers\Backend\Courses\Semester;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Service\Backend\Semester\Service;
use App\Models\Course\Semester;
use Illuminate\View\View;
class SemesterController extends Controller
{
    private $semesterService;
        private $base_path = 'pages.semester.';
        public function __construct(Service $semesterService)
        {
            $this->semesterService=$semesterService;
        }
        public function index(): View
        {
            $semester = $this->semesterService->getAllSemester();
            return viewPath($this->base_path . 'index', ['semester' => $semester]);
        }
    public function create(): View
    {
        $form_data = [
            'route' => route('semester.store'),
            'method' => 'post',
            'title' => 'Create Semester',
            'button' => 'Save',
            'semester' => new Semester(),
            
        ];

        return viewPath($this->base_path.'create', $form_data);
    }
    public function store(Request $request, Semester $semester=null)
    {
       
        $semester = $this->semesterService->storeSemester($request,$semester);
        if(!$semester) {
            return jsonResponse('error', 'Something went wrong!');
        }

        
        return jsonResponse('success', 'Successfully Saved.', route('semester.index'));
    }
    public function edit(Semester $semester)
    {
        $form_data = [
            'route' => route('semester.store', $semester->id),
            'method' => 'post',
            'title' => 'Edit Semester',
            'button' => 'Update',
            'semester' => $semester,
        ] ;

        return viewPath($this->base_path.'create', $form_data);
    }
    public function destroy(Semester $semester)
    {
        $this->semesterService->deleteSemester($semester);

        return jsonResponse('success', 'Successfully Deleted.', route('semester.index'));
    }
}

