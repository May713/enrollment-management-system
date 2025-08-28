<x-forms.form-tag :attrs="[
    'id' => 'department-form',
    'formName' => 'department-form',
    'class' => 'department-form',
    'method' => $method,
    'action' => $route
]">
    <x-forms.text-input :attrs="[
        'name' => 'department_name',
        'id' => 'department_name',
        'value' => $department->department_name,
        'label' => 'Department Name',
        'class' => 'department_name',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    <x-forms.text-input :attrs="[
        'name' => 'description',
        'id' => 'description',
        'value' => $department->description,
        'label' => 'Description',
        'class' => 'description',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    <x-forms.text-input :attrs="[
        'name' => 'head_of_department',
        'id' => 'head_of_department',
        'value' => $department->head_of_department,
        'label' => 'Head of Department',
        'class' => 'head_of_department',
        'required' => 'required',
        'placeholder' => ''
    ]" />

    <x-forms.text-input :attrs="[
        'name' => 'room_no',
        'id' => 'room_no',
        'value' => $department->room_no,
        'label' => 'Room No',
        'class' => 'room_no',
        'required' => 'required',
        'placeholder' => ''
    ]" />

</x-forms.form-tag>

<div class="text-center pt-5">
    <a href="{{ route('departments.create') }}" class="btn btn-danger">Reset</a>
    <button type="submit" name="form-submit-button" form="department-form" class="btn btn-success btn-hover">
        {{ __($button) }}
    </button>
</div>

