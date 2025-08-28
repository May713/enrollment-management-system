<?php

namespace Service\Backend\Course;
use Illuminate\Support\Facades\DB;
use App\Models\Course\Course;
use App\Models\Course\CourseDetail;

class Service 
{
    public function getAllCourse()

        {
            
            // $course = DB::table('courses')->paginate(10);

            $courses = Course::with('academicLevel')->filter()->paginate(request('pgn',10));

            $academic_level = DB::table('academic_levels')->pluck('level_name','id');
            $academic_program = DB::table('academic_programs')->pluck('name','id');
            $teachers = DB::table('teachers')->pluck('teacher_name','id');
            // $academic_year = DB::table('academic_years')->pluck('name','id');
            $academic_year = DB::table('academic_years as a')
                            ->select('a.id', 'a.name')
                            ->whereIn('a.id', function($query) {
                                $query->select(DB::raw('MIN(id)'))
                                    ->from('academic_years')
                                    ->groupBy('name');
                            })
                            ->pluck('name','id');

            $semester = DB::table('semesters')->pluck('name','id');
            
            $data = [
                'courses' => $courses,
                'academicLevel'=>$academic_level,
                'academicProgram'=>$academic_program,
                'teachers' => $teachers,
                'academic_year'=>$academic_year,
                'semester'=>$semester,
            ];
            return $data;
        }

    public function storeCourse($request,$course)
        {
            $course = Course::create([
            'academic_level_id' => $request['academic_level_id'],
            'academic_program_id' => $request['academic_program_id'],
            'course_name' => $request['course_name'],
            'course_code'=>$request['course_code'],
            ]);
            return $course;
        }
    public function updateCourse($request, $course)
        {
            $data=$request->all();
            if($course){
                $course->update($data);
            }
            else{
                $course->create($data);
            }
            return $course;
        }
    public function deleteCourse($course)
    {
        if($course) {
            $course->delete();
        }
        
    }

    public function storeAssignTeacher($request,$course)
    {
        // dd($request->all());
        //TODO::create course detail data insert teacher_id,and course_id only
         $course = CourseDetail::create([
            'course_id' => $course->id,
            'teacher_id' => $request->teacher_id,
            'academic_year_id'=>$request->year,
            'semester_id'=>$request->name,
         ]);
         return $course;
        
    }
    public function showTeacherAssign($course)
    {
        
        $data = CourseDetail::where('course_id',$course->id)->with(['teacher','semester','academicYear'])->paginate(10);
        return $data;
    }
}

