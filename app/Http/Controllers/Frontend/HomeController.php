<?php

namespace App\Http\Controllers\Frontend;

use App\Models\NRC;
use App\Models\State;
use App\Models\Township;
use App\Models\User\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Course\Course;
use App\Models\Course\Teacher;
use App\Models\Student\Student;
use App\Models\Student\Entrance;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\Enrollment\Enrollment;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index(): View
    {
       
        $enrollmentCount = Enrollment::where('status', 'approved')->count();
        $teacherCount = Teacher::count();
        $courseCount=Course::count();
        $data = [
           'enrollmentCount' => $enrollmentCount,
           'teacherCount' => $teacherCount,
           'courseCount' => $courseCount
        ];

        return viewPath('website.pages.home',['data'=>$data]);
    }

    public function indexAnnouncement(): View
    {
       
        return viewPath('website.pages.announcement',[]);
    }

    public function indexAcademicProgramme(): View
    {
       
        return viewPath('website.pages.academic_programme',[]);
    }

    public function indexHistory(): View
    {
       
        return viewPath('website.pages.history',[]);
    }

    public function indexContactUs(): View
    {
       
        return viewPath('website.pages.contact_us',[]);
    }


    public function indexLogin(): View
    {
       
        return viewPath('website.pages.auth.login',[]);
    }

    public function indexRegister(Request $request): View
    {
        $states = $this->getStates();
        // $townships = $this->getTownships($request);
        return viewPath('website.pages.auth.registration',['states'=>$states]);
    }

    public function storeRegister(Request $request)
   {    
    $request->validate([
        'region' => 'required',
        'township' => 'required',
        'nation_code' => 'required',
        'number' => 'required|numeric|digits:6',
        'gender' => 'required',
        'dob' => ['required', 'date', function ($attribute, $value, $fail) {
            if (Carbon::parse($value)->isToday()) {
                $fail('The date of birth cannot be today.');
            }
        }],
        'email' => 'required|email|max:255|unique:users,email',
        'phone' => 'required|string|max:15',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $township = NRC::where('id', $request->township)->first();
    // dd($township);
    $nrc_number = $request->region . '/' . $township->name_en . '(' . $request->nation_code . ')' . $request->number;
    $entrance_student = Entrance::where('nrc', $nrc_number)->first();
    $nrc = Student::where('nrc_number', $nrc_number)->first();

    // Check if the student has an entrance record
    // $entrance_student = Entrance::where('nrc', $nrc_number)->first();
    
    // Check if the student is alreaady registered
    // $nrc = Student::where('nrc_number', $nrc_number)->first();
    if ($entrance_student) {
        if ($nrc) {
            return redirect()->route('website.register')->with('error', 'You have already been registered');
        }

    } else {
            // return redirect()->route('website.register')->with('error', 'You do not have entrance permission yet.');
            DB::beginTransaction();

            try {
                $user = $this->createUser($request);
                
                if ($user) {
                    $student = $this->createStudent($request, $user->id, $nrc_number);

                    if ($student) {
                        DB::commit();
                        return redirect()->route('home')->with('success', 'Successfully Registered. Please login for enrollment');
                    } else {
                        DB::rollBack();
                        return response()->json(['error' => 'Failed to create student.'], 500);
                    }
                } else {
                    return response()->json(['error' => 'Failed to create user.'], 500);
                }    
            
            } catch (\Exception $e) {
                // Rollback the transaction on error
                DB::rollBack();
                return response()->json(['error' => 'Failed to create user and student.'], 500);
            }
        }

        // incoming change
        
        
    
    }


    
    private function createUser(Request $request)
    {
    return User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'user_type' => 'register'
    ]);
    }

    private function createStudent(Request $request, $user_id, $nrc_number)
    {
    return Student::create([
        'user_id' => $user_id,
        'name' => $request->name,
        'email' => $request->email,
        'nrc_number' => $nrc_number,
        'date_of_birth' => $request->dob,
        'gender' => $request->gender,
        'phone' => $request->phone,
        'address' => $request->address,
        'status' => 'pending'
    ]);
    }


    public function getStates()
    {
        $states = NRC::select('nrc_code')->groupBy('nrc_code')->get();
        return $states;
    }

    public function getTownships(Request $request)
    {
        $townships = NRC::where('nrc_code', $request->nrc_code)->get();
        return response()->json($townships); 
    }
}
