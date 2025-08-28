<?php

namespace Service\Permission;

use App\Models\User\Permission;

class Service {
    /**
     * get all permission
     */
    public function getAllPermission()
    {
        $permissions = Permission::get()->groupBy(['app_module', 'sub_app_module']);

        return $permissions;
    }

    /**
     * store and update permission
     */
    public function store($request, $user)
    {
        $all_permissions = $request->permissions?? [];

        $prepared_permissions = [];

        foreach($all_permissions as $permissions) {
            foreach($permissions as $all_permission_id) {
                foreach($all_permission_id as $permission_id) {
                    $prepared_permissions[] = $permission_id;
                }
            }
        }
        try {
            $user->permissions()->sync($prepared_permissions);

           // Delete All Cached Permissions and Roles
            cache()->forget('permissions_' . $user->id);
            cache()->forget('roles' . $user->id);
        } catch (\Throwable $th) {
            dd($th);
            return false;
        }

        return true;
    }
}