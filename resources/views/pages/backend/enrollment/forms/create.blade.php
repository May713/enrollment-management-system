<x-forms.form-tag :attrs="[
    'id' => 'teacher-form',
    'formName' => 'teacher-form',
    'class' => 'teacher-form',
    'method' => $method,
    'action' => $route
]">

@csrf
    
    

    <x-forms.text-input :attrs="[
        'name' => 'student_name',
        'id' => 'student_name',
        'label' => 'Student Name',
        'class' => 'student_name',
        'selected' => '',
        'required' => 'required',
        'placeholder' => '',
        
    ]"/>

    <x-forms.text-input :attrs="[
        'name' => 'academic_program_level_name',
        'id' => 'academic_program_level_name',
        'label' => 'Academic Program Level Name',
        'class' => 'academic_program_level_name',
        'selected' => '',
        'required' => 'required',
        'placeholder' => '',
        
    ]"/>

    <x-forms.text-input :attrs="[
        'name' => 'academic_year_name',
        'id' => 'academic_year_name',
        'label' => 'Academic Year Name',
        'class' => 'academic_year_name',
        'selected' => '',
        'required' => 'required',
        'placeholder' => '',
        
    ]"/>

    <x-forms.text-input :attrs="[
        'name' => 'roll_no',
        'id' => 'roll_no',
        'label' => 'Roll No',
        'class' => 'roll_no',
        'selected' => '',
        'required' => 'required',
        'placeholder' => '',
        
    ]"/>

    <!-- <x-forms.text-input :attrs="[
        'name' => 'photo',
        'id' => 'photo',
        'label' => 'Photo',
        'class' => 'photo',
        'selected' => '',
        'required' => 'required',
        'placeholder' => '',
        
    ]"/> -->


    <x-forms.text-input :attrs="[
        'name' => 'enrollment_date',
        'id' => 'enrollment_date',
        'value' => $enrollment->enrollment_date,
        'label' => 'Enrollment_date',
        'class' => 'date-picker',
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




