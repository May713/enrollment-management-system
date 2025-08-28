<?php

namespace App\Http\Controllers\Backend\Courses\Department;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Domain\Application\Usecases\Dashboard\Usecase;
use Service\Backend\Department\Service;
use Illuminate\View\View;
use App\Models\Course\Department;
use Illuminate\Validation\Rule;


class DepartmentController extends Controller
{
    private $departmentService;
    private $base_path = "pages.backend.department.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $departmentService)
    {
        $this->departmentService = $departmentService;
    }
    /**
     * User list page.
     *
     * @return view() 
     */
    public function index(): View
    {
        $departmentData = $this->departmentService->getAllDepartment();
      

        $data = [
            'departments' => $departmentData,
            // 'roles' => Role::pluck('name', 'id'),
            
        ];
        // dd($departmentData);
        return viewPath($this->base_path.'index', $data);
    }

    /**
     * create user
     * @return view() 
     */
    public function create(): View
    {
        $form_data = [
            'route' => route('departments.store'),
            'method' => 'post',
            'title' => 'Create Department',
            'button' => 'Save',
            'department' => new Department(),
        ];

        return viewPath($this->base_path.'create', $form_data);
    }

    /**
     * store and update user
    */
    public function store(Request $request, Department $department=null)
    {

        $request->validate([
            'department_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments')->ignore($department->id ?? null),
            ],
            'description' => 'required|string|max:255',
            'head_of_department' => 'required|string|max:255',
            'room_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments')->ignore($department->id ?? null),
            ],
        ]);
        // dd($request);
        $department = $this->departmentService->storeDepartment($request, $department);
        
        if(!$department) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('departments.index'));
    }

    /**
     * edit user
     */
    public function edit(Department $department)
    {
        $form_data = [
            'route' => route('departments.store', $department->id),
            'method' => 'post',
            'title' => 'Edit Department',
            'button' => 'Update',
            'department' => $department,
            
             ];

        return viewPath($this->base_path.'create', $form_data);
    }
    
    // /**
    //  * delete user
    //  */
    public function destroy(Department $department)
    {
        $this->departmentService->deleteDepartment($department);

        return jsonResponse('success', 'Successfully Deleted.', route('departments.index'));
    }
}
