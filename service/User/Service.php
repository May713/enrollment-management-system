<?php

namespace Service\User;


use App\Models\User\User;
use Illuminate\Support\Facades\Hash;

class Service {
    /**
     * Get all user
     *
     * @return array $users
     */
    public function getAllUser()
    {
        $users = User::with(['roles'])->filter()->paginate(request('pgn', 25));

        return $users;
    }
    
    /**
     * Store user
     *
     * @return array $users
     */
    public function storeUser($request, $user)
    {
        $data = $request->except('password') + [
            'password' => Hash::make($request->password)
        ];

        if($user) {
            if ( is_null($request->password) ) {
                $data = $request->except('password');
            }

            try {
                $user->update($data);
                $user->roles()->sync( [$request->sub_role ?? $request->role_id] );
            } catch (\Throwable $th) {
                return false;
            }

            return $user;
        }

        try {
            $user = User::create($data);
            $user->roles()->sync( [$request->sub_role ?? $request->role_id] );
        } catch (\Throwable $th) {
            return false;
        }

        // Delete All Cached Permissions and Roles
        cache()->forget('permissions_' . $user->id);
        cache()->forget('roles' . $user->id);

        return $user;
    }

    /**
     * delete user
     */
    public function DeleteUser($user)
    {
        if($user) {
            $user->delete();
        }
    }
}