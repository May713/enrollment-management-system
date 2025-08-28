<?php

namespace App\Http\Controllers\Backend\Courses\Course;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Service\Backend\Course\Service;
use App\Models\Course\Course; 
use Illuminate\View\View;
class CourseController extends Controller
{
    private $courseService;
    private $base_path = 'pages.course.';
    public function __construct(Service $courseService)
    {
        $this->courseService=$courseService;
    }
    public function index(): View
    {
        $data = $this->courseService->getAllCourse();
       
        return viewPath($this->base_path . 'index', ['data' => $data]);
    }
    /**
     * store and update permission
    */
    public function store(Request $request,Course $course)
    {
        // dd($request);
        $course = $this->courseService->storeCourse($request, $course);
        
        if(!$course) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('course.index'));
    }
        public function update(Request $request,Course $course)
    {
        $course = $this->courseService->updateCourse($request,$course);

        if (!$course) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Updated.', route('course.index'));
    }
    
    public function destroy(Course $course)
    {
        $this->courseService->deleteCourse($course);
        return jsonResponse('success', 'Successfully Deleted.', route('course.index'));
    }
    
    
    public function storeTeacherAssign(Request $request,Course $course)
    {
    //   dd($course,$request->all());
        //TODO::create service for teacher assign
        $course = $this->courseService->storeAssignTeacher($request, $course);
        
        if(!$course) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return  redirect()->route('course.index')->with('success', 'Success!');
    }
    public function showTeacherAssign(Course $course):View
    {
        $response = $this->courseService->showTeacherAssign($course);
        return viewPath($this->base_path.'detail', ['course_details' => $response,'course'=>$course->course_name]);
    }
}
