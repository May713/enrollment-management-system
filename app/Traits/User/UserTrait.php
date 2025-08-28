<?php

namespace App\Traits\User;

trait UserTrait
{
    public function ScopeFilter($query)
    {
        if(request('name')) {
            $query->where('name', 'LIKE', '%'. request('name') .'%');
        }

        if(request('login_id')) {
            $query->where('login_id', 'LIKE', '%'. request('login_id') .'%');
        }

        if(request('status')) {
            $query->where('status', request('status'));
        }

        if(request('email')) {
            $query->where('email', 'LIKE', '%'. request('email') .'%');
        }

        if(request('role_id') ) {
            $query->whereHas('roles', function ($role) {
               $role->where('role_id', request('role_id'));
           });  
       }
       
    }
}