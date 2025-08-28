<!-- resources/views/pages/backend/enrollment/forms/filter.blade.php -->
<div class="mt-3 ml-3">
    <a class="btn btn-primary dropdown-toggle" style="background:#3e6261" data-toggle="collapse" data-parent="#accordian-4" href="#Toggle-2" aria-expanded="true" aria-controls="Toggle-2">
        <span>Search</span>
    </a>
    <div id="Toggle-2" class="multi-collapse collapse pb-5" style="">
        <div class="card-body widget-content">
            <form action="{{ route('enrollments.list') }}" method="GET">
                <div class="row">
                    <div class="col-md-6">
                        <x-forms.text-input :attrs="[
                            'name' => 'student_name',
                            'id' => 'student_name',
                            'label' => 'Student Name',
                            'value' => request('student_name'),
                        ]"/>  
                    </div>

                    <div class="col-md-5">
                        <x-forms.text-input :attrs="[
                            'name' => 'academic_year',
                            'id' => 'academic_year',
                            'label' => 'Academic Year',
                            'value' => request('academic_year'),
                        ]"/>  
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <x-forms.text-input :attrs="[
                            'name' => 'academic_level',
                            'id' => 'academic_level',
                            'label' => 'Academic Level',
                            'value' => request('academic_level'),
                        ]"/>  
                    </div>

                    <div class="col-md-5">
                        <x-forms.text-input :attrs="[
                            'name' => 'academic_program',
                            'id' => 'academic_program',
                            'label' => 'Academic Program',
                            'value' => request('academic_program'),
                        ]"/>  
                    </div>

                    <div class="col-md-6">
                        <x-forms.text-input :attrs="[
                            'name' => 'enrollment_date',
                            'id' => 'enrollment_date',
                            'label' => 'Enrollment Date',
                            'class' => 'date-picker form-control',
                            'value' => request('enrollment_date'),
                        ]"/>  
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5"></div>
                    <div class="col-md-1"></div>
                    <div class="col-md-5">
                        <button type="submit" class="btn btn-warning btn-hover search float-right ml-3">Search</button>   
                        <a href="{{ route('enrollments.list') }}" class="btn btn-danger float-right">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
