<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Store;
use App\Models\User\Role;
use Domain\Application\Usecases\User\Usecase;
use App\Models\User\User;
use Illuminate\View\View;
use Service\User\Service;

class NewController extends Controller
{
    private $userService;
    private $base_path = "pages.user.";
    public function __construct(Service $userService)
    {
        $this->userService = $userService;
    }
    /**
     * User list page.
     *
     * @return view() 
     */
    public function index(): View
    {
        $userData = $this->userService->getAllUser();
      

        $data = [
            'users' => $userData,
            'roles' => Role::pluck('name', 'id'),
            
        ];
        return viewPath($this->base_path.'index', $data);
    }

    /**
     * create user
     * @return view() 
     */
    public function create(): View
    {
        $form_data = [
            'route' => route('users.store'),
            'method' => 'post',
            'title' => 'Create User',
            'button' => 'Save',
            'user' => new User(),
            'parentId' => 0,
            
        ] + Role::arrangeRoles();

        return viewPath($this->base_path.'create', $form_data);
    }

    /**
     * store and update user
    */
    public function store(Store $request, User $user=null)
    {
        $user = $this->userService->storeUser($request, $user);
        if(!$user) {
            return jsonResponse('error', 'Something went wrong!');
        }

        return jsonResponse('success', 'Successfully Saved.', route('users.list'));
    }

    /**
     * edit user
     */
    public function edit(User $user)
    {
        $form_data = [
            'route' => route('users.store', $user->id),
            'method' => 'post',
            'title' => 'Edit User',
            'button' => 'Update',
            'user' => $user,
            
            'parentId' => (!empty($user->roles->first()->parent_id)?$user->roles->first()->parent_id: ($user->roles->first()->id?? 0)),
        ] + Role::arrangeRoles();

        return viewPath($this->base_path.'create', $form_data);
    }
    
    /**
     * delete user
     */
    public function destroy(User $user)
    {
        $this->userService->deleteUser($user);

        return jsonResponse('success', 'Successfully Deleted.', route('users.list'));
    }

}
