<x-forms.form-tag :attrs="[
    'id' => 'teacher-form',
    'formName' => 'teacher-form',
    'class' => 'teacher-form',
    'method' => $method,
    'action' => $route
]">

@csrf
    
    
    <x-forms.text-input :attrs="[
        'name' => 'teacher_name',
        'id' => 'teacher_name',
        'value' => $teacher->teacher_name,
        'label' => 'Teacher Name',
        'class' => 'teacher_name',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    <x-forms.select-with-key-value :attrs="[
        'name' => 'department_id',
        'id' => 'department_id',
        'label' => 'Department Name',
        'class' => 'department_id',
        'selected' => '',
        'required' => 'required',
        'placeholder' => '',
        'list' => $departments,
    ]"/>
    

    <x-forms.text-input :attrs="[
        'name' => 'date_of_birth',
        'id' => 'date_of_birth',
        'value' => $teacher->date_of_birth,
        'label' => 'Date of Birth',
        'class' => 'date-picker',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    <x-forms.text-input :attrs="[
        'name' => 'email',
        'id' => 'email',
        'value' => old('email', $teacher->email),
        'label' => 'Email',
        'class' => 'email',
        'required' => 'required',
        'placeholder' => ''
    ]" />
    @error('email')
    <span class="text-danger">{{ $message }}</span>
    @enderror

    <x-forms.text-input :attrs="[
        'name' => 'phone',
        'id' => 'phone',
        'value' => $teacher->phone,
        'label' => 'Phone',
        'class' => 'phone',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    @error('phone')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <x-forms.text-input :attrs="[
        'name' => 'address',
        'id' => 'address',
        'value' => $teacher->address,
        'label' => 'Address',
        'class' => 'address',
        'required' => 'required',
        'placeholder' => ''
    ]" />

</x-forms.form-tag>

<div class="text-center pt-5">
    <a href="{{ route('teachers.create') }}" class="btn btn-danger">Reset</a>
    <button type="submit" name="form-submit-button" form="teacher-form" class="btn btn-success btn-hover">
        {{ __($button) }}
    </button>

</div>




