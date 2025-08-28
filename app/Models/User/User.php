<?php

namespace App\Models\User;

use App\Models\DynamicReport\ReportUpload\ReportUpload;

use App\Traits\User\UserTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, UserTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * is super admin
     */
    public function isSuperAdmin()
    {
        return ($this->id ?? 0) === 1;
    }

    public function isAdmin()
    {
        return ($this->user_type) === 'admin';
    }
    public function isStaff()
    {
        return ($this->user_type) === 'staff';
    }
    
    public function isStudent()
    {
        return ($this->user_type) === 'student';
    }
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_users');
    }

    public function permissions()
    {
        return $this->belongsToMany('App\Models\User\Permission', 'permission_users');
    }


    public function cachedPermissions()
    {
        $key = 'permissions_' . $this->id;

        return cache()->rememberForever($key, function () {

            return $this->permissions;
        });

    }

    public function hasPermission($main_module, $sub_module, $permission)
    {
        return in_array(
            $permission,
            $this->cachedPermissions()->where('app_module', strtolower($main_module))
                ->where('sub_app_module', strtolower($sub_module))
                ->pluck('code', 'name')->toArray()
        );
    }

    public function scopeExcludingMe($q)
    {
        return $q->whereNotIn('id', [1, 2, get_user_id()]);
    }

    public function scopeStatus($q, $value)
    {
        if( $value ) {
            return $q->where('status', $value);
        }
    }


}
