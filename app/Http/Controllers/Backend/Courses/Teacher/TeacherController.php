<?php

namespace App\Http\Controllers\Backend\Courses\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Service\Backend\Teacher\Service;
use Illuminate\View\View;
use App\Models\Course\Teacher;
use App\Models\Course\Department;
use Illuminate\Support\Facades\Validator;

class TeacherController extends Controller
{
    private $teacherService;
    private $base_path = "pages.backend.teacher.";

    public function __construct(Service $teacherService)
    {
        $this->teacherService = $teacherService;
    }

    public function index(): View
    {
        $teacherData = $this->teacherService->getAllTeacher();

        $data = [
            'teachers' => $teacherData,
        ];

        return viewPath($this->base_path.'index', $data);
    }

    public function create(): View
    {
        $departments = Department::pluck('department_name', 'id');

        $form_data = [
            'route' => route('teachers.store'),
            'method' => 'post',
            'title' => 'Create Teacher',
            'button' => 'Save',
            'teacher' => new Teacher(),
            'departments' => $departments,
        ];

        return viewPath($this->base_path.'create', $form_data);
    }

    public function store(Request $request, Teacher $teacher = null)
    {
        $rules = [
            'department_id' => 'required|exists:departments,id',
            'teacher_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'email' => 'required|email|max:255|unique:teachers,email' . ($teacher ? ',' . $teacher->id : ''),
            'phone' => 'required|numeric|digits_between:8,15',
            'address' => 'required|string|max:255',
        ];

        $request->validate($rules);

        $teacher = $this->teacherService->storeTeacher($request, $teacher);

        if (!$teacher) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('teachers.index'));
    }

    public function edit(Teacher $teacher): View
    {
        $departments = Department::pluck('department_name', 'id');

        $form_data = [
            'route' => route('teachers.store', $teacher->id),
            'method' => 'post',
            'title' => 'Edit Teacher',
            'button' => 'Update',
            'teacher' => $teacher,
            'departments' => $departments,
        ];

        return viewPath($this->base_path.'create', $form_data);
    }

    public function destroy(Teacher $teacher)
    {
        $this->teacherService->deleteTeacher($teacher);

        return jsonResponse('success', 'Successfully Deleted.', route('teachers.index'));
    }
}
