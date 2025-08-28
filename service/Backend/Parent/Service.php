<?php

namespace Service\Backend\Parent;

use App\Models\Student\ParentModel;
use App\Models\Student\Student;
use Illuminate\Http\Request;

class Service
{
    public function getAllParent()
    {

        $parents = ParentModel::with('student')->paginate(request('pgn', 25));

        // Map the teachers to include department name
        $parents->getCollection()->transform(function ($parent) {
            return [
                'id' => $parent->id,
                'name' => $parent->name,
                'email' => $parent->email,
                'phone' => $parent->phone,
                'address' => $parent->address,
                'relationship' => $parent->relationship,
                'job' => $parent->job,
                'student_name' => $parent->student->name,
                'student_id' => $parent->student->student_id,
                // 'student_name' => $parent->student ? $parent->student->name : 'N/A',
                // 'student_id' => $parent->student ? $parent->student->student_id : 'N/A',

            ];
        });
        // dd($parents);
        return $parents;
    }


    public function storeParent(Request $request, Student $student = null)
    {
        if (!$student) {
            return response()->json(['error' => 'Student not found.'], 404);
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'relationship' => $request->relationship,
            'job' => $request->job,
            'student_id' => $student->id,
        ];
        $response = ParentModel::create($data);
        return $response;
    }

    public function updateParent(Request $request, ParentModel $parent = null)
    {
        if (!$parent) {
            return response()->json(['error' => 'Parent not found.'], 404);
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'relationship' => $request->relationship,
            'job' => $request->job,
        ];
        $response = $parent->update($data);
        return $response;
    }

    public function deleteParent($parent)
    {
        if ($parent) {
            $parent->delete();
        }
    }
    
}
