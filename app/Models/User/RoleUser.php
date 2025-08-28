<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Relations\Pivot;

class RoleUser extends Pivot
{
    protected $table = 'role_users';

    protected $guarded = [];

}
