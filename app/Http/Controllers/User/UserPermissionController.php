<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\User;
use Domain\Application\Usecases\Permission\Usecase;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Service\Permission\Service;

class UserPermissionController extends Controller
{

    private $service;
    private $base_path = "pages.permission.";

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Service $service)
    {
        $this->service = $service;
    }
    

    /**
     * create permission page
     * @return view() 
     */
    public function create(User $user): View
    {
        $permissions = $this->service->getAllPermission();

        $form_data = [
            'route' => route('user_permission.store', ['user' => $user->id]),
            'method' => 'post',
            'title' => 'Permission for '. $user->name,
            'button' => 'Save',
            'user' => $user,
            'permissions' => $permissions,
            'given_permissions' => $user->permissions->pluck('id')->toArray()
        ];

        return viewPath($this->base_path.'create', $form_data);
    }

    /**
     * store and update permission
    */
    public function store(Request $request,User $user)
    {
        $permission = $this->service->store($request, $user);

        if(!$permission) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('users.list'));
    }
}
