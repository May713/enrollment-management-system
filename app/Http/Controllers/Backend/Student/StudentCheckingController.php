<?php

namespace App\Http\Controllers\Backend\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Student\Student;
use App\Models\User\User;

class StudentCheckingController extends Controller
{
    public function index(Request $request): View
{
    $query = Student::query();

    if ($request->filled('name')) {
        $query->where('name', 'like', '%' . $request->name . '%');
    }

    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    $students = $query->where('status', 'pending')->paginate(10);

    return view('pages.studentChecking.index', compact('students'));
}

public function approve($studentId)
{
    // Find the student by ID
    $student = Student::findOrFail($studentId);

    // Update the student's status
    $student->status = 'approved';
    $student->save();

    // Find the user associated with this student
    $user = User::findOrFail($student->user_id);

    // Update the user's user_type to 'student'
    $user->user_type = 'student';
    $user->save();

    // Redirect back with a success message
    return redirect()->route('student.list.checking')->with('success', 'Student approved successfully.');
}

}
