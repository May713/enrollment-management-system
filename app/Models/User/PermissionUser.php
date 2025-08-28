<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PermissionUser extends Pivot
{
    protected $table = 'permission_users';
    protected $guarded = [];
}
