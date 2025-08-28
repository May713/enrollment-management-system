<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany('App\Models\User\User', 'permission_users');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }

    

}
