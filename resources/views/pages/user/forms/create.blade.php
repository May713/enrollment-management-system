<x-forms.form-tag :attrs="[
    'id' => 'user-form',
    'formName' => 'user-form',
    'id' => 'user-form',
    'class' => 'user-form',
    'method' => $method,
    'action' => $route
]">
    <x-forms.text-input :attrs="[
        'name' => 'name',
        'id' => 'name',
        'value' => $user->name,
        'label' => 'Name',
        'class' => 'name',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    <x-forms.text-input :attrs="[
        'name' => 'email',
        'id' => 'email',
        'value' => $user->email,
        'label' => 'Email',
        'class' => 'email',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    <x-forms.password-input :attrs="[
        'name' => 'password',
        'id' => 'password',
        'value' => '',
        'label' => 'Password',
        'class' => 'password',
        'required' => $user->id ? '' : 'required',
        'placeholder' => ''
    ]" />

    <x-forms.password-input :attrs="[
        'name' => 'password_confirmation',
        'id' => 'password_confirmation',
        'value' => '',
        'label' => 'Confirm Password',
        'class' => 'password_confirmation',
        'required' => $user->id ? '' : 'required',
        'placeholder' => ''
    ]" />

    <x-forms.select-with-key-value :attrs="[
        'name' => 'role_id',
        'id' => 'role_id',
        'label' => 'Role',
        'class' => 'role_id',
        'selected' => $parentId,
        'required' => 'required',
        'placeholder' => '',
        'list' => $roles,
    ]"/>

    <div class="form-group sub-role-wrapper row" style="display: noane;">
        <div class="col-md-3"></div>
        <div class="col-md-9">
            <select class="form-control select2 sub-role-select" id="sub_role" name="sub_role"></select>
            @if($errors->has('sub_role'))
                <div class="error mt-2 text-danger">{{ $errors->first('sub_role') }}</div>
            @endif
        </div>
    </div>

    
    <x-forms.select-with-key-value :attrs="[
        'name' => 'status',
        'label' => 'Status', 
        'value' => '', 
        'placeholder' => '', 
        'selected'=> $user->status,
        'list' => [
          'active' => 'Active',
          'inactive' => 'Inactive'
        ]
    ]"/>

</x-forms.form-tag>

<div class="text-center pt-5">
    <a href="{{ route('users.create') }}" class="btn btn-danger">Reset</a>
    <button type="submit" name="form-submit-button" form="user-form" class="btn btn-success btn-hover">
        {{ __($button) }}
    </button>
</div>

