<?php

namespace App\Http\Controllers\Backend\Students\Parent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Domain\Application\Usecases\Dashboard\Usecase;
use Service\Backend\Parent\Service;
use Illuminate\View\View;
use App\Models\Student\ParentModel;
use App\Models\Student\Student;

class ParentController extends Controller
{
    private $parentService;
    private $base_path = "pages.backend.enrollment.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $parentService)
    {
        $this->parentService = $parentService;
    }
    public function store(Request $request, Student $student = null)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits_between:8,15',
            'address' => 'required|string|max:255',
            'relationship' => 'required|string|max:255',
            'job' => 'required|string|max:255',
        ]);

        $parent = $this->parentService->storeParent($request, $student);

        if (!$parent) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return  redirect()->route('enrollments.index')->with('success', 'Successfully Save.');
    }

    public function update(Request $request, ParentModel $parent)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits_between:8,15',
            'address' => 'required|string|max:255',
            'relationship' => 'required|string|max:255',
            'job' => 'required|string|max:255',
        ]);

        $parent = $this->parentService->updateParent($request, $parent);

        if (!$parent) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return  redirect()->route('enrollments.index')->with('success', 'Successfully Save.');
    }

    // /**
    //  * delete user
    //  */
    public function destroy(ParentModel $parent)
    {
        $this->parentService->deleteParent($parent);

        return jsonResponse('success', 'Successfully Deleted.', route('enrollments.index'));
    }
}
