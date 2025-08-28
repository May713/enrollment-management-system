<x-forms.form-tag :attrs="[
    'id' => 'semester_form',
    'formName' => 'semester_form',
    'class' => 'semester_form',
    'method' => $method,
    'action' => $route
]" >
                
    <x-forms.text-input :attrs="[
        'name' => 'name',
        'id' => 'name',
        'value' => $semester->name,
        'label' => 'Semester Name',
        'class' => 'name',
        'required' => 'required',
        'placeholder' => ''
    ]" />
    <x-forms.text-input :attrs="[
        'name' => 'start_date',
        'id' => 'start_date',
        'value' => $semester->start_date,
        'label' => 'Start Date',
        'class' => 'date-picker',
        'required' => 'required',
        'placeholder' => ''
    ]" />
    <x-forms.text-input :attrs="[
        'name' => 'end_date',
        'id' => 'end_date',
        'value' => $semester->end_date,
        'label' => 'End Date',
        'class' => 'date-picker',
        'required' => 'required',
        'placeholder' => ''
    ]" />
</x-forms.form-tag>
    <div class="text-center pt-5">
    <a href="{{ route('semester.create') }}" class="btn btn-danger">Reset</a>
        <button type="submit" name="form-submit-button" form="semester_form" class="btn btn-success btn-hover">
            {{ __($button) }}
        </button>
    </div>
                
