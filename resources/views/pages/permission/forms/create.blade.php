<x-forms.form-tag :attrs="[
    'id' => 'permission-form',
    'formName' => 'permission-form',
    'id' => 'permission-form',
    'class' => 'permission-form',
    'method' => $method,
    'action' => $route
]">
    @foreach($permissions as $app_module => $permissionArr)
            <h4 class="mb-2">{{ strtoupper($app_module) }}</h4>
            <hr>
            <div class="row pb-5 mb-5">
                @foreach($permissionArr as $k => $permissions)
                    <div class="col-md-4 pb-4">
                        <h5 class="mb-4"><u>{{ strtoupper($k) }}</u></h5>
                        <label class="col-md-12">
                            <input type="checkbox" value="{{ strtolower($app_module.$k) }}" class="select-all" />
                            <b> All</b>
                        </label>
                        @foreach($permissions as $permission)
                            <label class="col-md-12" for="{{ $permission->id }}">
                                <input type="checkbox" class="child-item-{{ strtolower($app_module.$k) }} child-item"
                                @if(in_array($permission->id, $given_permissions)) checked="checked" @endif
                                id="{{ $permission->id }}"
                                value="{{ $permission->id }}"
                                name="permissions[{{ strtolower($app_module) }}][{{ strtolower($k) }}][{{$permission->id}}]" /> 
                                {{ $permission->name }}
                            </label>
                        @endforeach
                    </div>
                @endforeach
            </div>
    @endforeach
</x-forms.form-tag>

<div class="text-center pt-5">
    <button type="submit" name="form-submit-button" form="permission-form" class="btn btn-success btn-hover">
        {{ __($button) }}
    </button>
</div>

