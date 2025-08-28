@extends('layouts.template.app')

@section('content')
<!-- <div class="card-header" style="background-color: #8dd9cc;">
<h4 class="card-title">Please First Fill ParentInfo If You are First Year Student! </h4>
<h4 class="card-title">Please First Fill Student Record and ParentInfo If You are not First Year!</h4>
</div> -->
    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Enrollment') }}</h3>
    </div>

    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header" style="background-color: #8dd9cc;">
                    <h5 class="card-title">Create Student</h5>
                </div>

                <div class="card-body">

                    <x-forms.form-tag :attrs="[
                        'class' => 'student-create-form',
                        'id' => 'student-create-form',
                        'action' => route('enrollments.store'),
                        'method' => 'post',
                        'formName' => 'student-create-form',
                    ]">


                        @csrf

                        <x-forms.text-input :attrs="[
                            'name' => 'name',
                            'id' => 'name',
                            'value' => $student->name,
                            'label' => 'Name',
                            'class' => 'name form-control',
                            'required' => 'required',
                            'placeholder' => 'Enter student name',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'date_of_birth',
                            'id' => 'date_of_birth',
                            'value' => $student->date_of_birth,
                            'label' => 'Date of Birth',
                            'class' => 'date-picker form-control',
                            'required' => 'required',
                            'placeholder' => 'Select date of birth',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'gender',
                            'id' => 'gender',
                            'value' => $student->gender,
                            'label' => 'Gender',
                            'class' => 'gender form-control',
                            'required' => 'required',
                            'placeholder' => 'Enter gender',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'email',
                            'id' => 'email',
                            'value' => $student->email,
                            'label' => 'Email',
                            'class' => 'email form-control',
                            'required' => 'required',
                            'placeholder' => 'Enter email',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'phone',
                            'id' => 'phone',
                            'value' => $student->phone,
                            'label' => 'Phone',
                            'class' => 'phone form-control',
                            'required' => 'required',
                            'placeholder' => 'Enter phone number',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'address',
                            'id' => 'address',
                            'value' => $student->address,
                            'label' => 'Address',
                            'class' => 'address form-control',
                            'required' => 'required',
                            'placeholder' => 'Enter address',
                        ]" />

                        <!-- other fields for enrollment -->
                        <input type="hidden" name="student_id" id="student_id" value="{{ $student->id ?? '' }}"
                            class="student_id" required="required">
                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'academic_year',
                            'id' => 'academic_year',
                            'selected' => $currentEnroll?->academic_year_id ?? '',
                            'label' => 'Academic Year',
                            'class' => 'academic_year form-control',
                            'required' => 'required',
                            'list' =>$data['academic_year'],
                        ]" />

                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'academic_program',
                            'id' => 'academic_program',
                            'selected' => $currentEnroll?->academic_program_id ?? '',
                            'label' => 'Academic Program',
                            'class' => 'academic_program form-control',
                            'required' => 'required',
                            'list' => $data['academic_program'],
                        ]" />

                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'academic_level',
                            'id' => 'academic_level',
                            'label' => 'Academic Level',
                            'selected' => $currentEnroll?->academic_level_id ?? '',
                            'label' => 'Academic Level',
                            'class' => 'academic_level form-control',
                            'required' => 'required',

                            'list' => $data['academic_level'],

                        ]" />

                        
                        


                        <x-forms.text-input :attrs="[
                            'name' => 'roll_no',
                            'id' => 'roll_no',
                            'value' => $currentEnroll?->roll_no ?? '',
                            'label' => 'Roll No',
                            'class' => 'roll_no form-control',
                            'required' => '',
                            'placeholder' => 'Enter Roll No',
                        ]" />
                        <x-forms.text-input :attrs="[
                            'name' => 'enrollment_date',
                            'id' => 'enrollment_date',
                            'value' => $currentEnroll?->enrollment_date ?? '',
                            'label' => 'Enrollment Date',
                            'class' => 'date-picker form-control',
                            'required' => 'required',
                            'placeholder' => 'Select Enrollment date',
                        ]" />
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('enrollments.index') }}" class="btn btn-danger">Reset</a>

                            <x-forms.submit-button :attrs="[
                                'label' => 'Enrollment',
                                'name' => 'student-create-form',
                                'form' => 'student-create-form',
                                'class' => 'btn btn-primary',
                                'id' => 'student-create-form',
                            ]" />

                        </div>
                    </x-forms.form-tag>
                </div>
            </div>
        </div>
    </div>


    <div class="p-3">



        <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#createStudentRecord">
            <i class="fa-solid fa-circle-plus"></i>
            {{ __('New Student Record') }}
        </button>

        <!-- <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#createStudentRecord" ><i class="fa-solid fa-circle-plus"></i>
            {{ __('New Student Record') }}
            </button> -->


        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Academic Year') }}</th>

                <th>{{ __('Grade Level') }}</th>
                <th>{{ __('Enrollment Date') }}</th>
                <th>{{ __('Graduation Date') }}</th>
                <th>{{ __('Roll No') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>
            
            @if(count($student->studentRecords) > 0)
                @php
                    $getLastSerialNo = getLastSerialNo($student->studentRecords);
                @endphp

                @foreach ($student->studentRecords as $key => $studentRecord)
                    <tr>
                        <td>{{ $getLastSerialNo + $key + 1 }}</td>
                        <td>{{ $studentRecord['academic_year'] }}</td>
                        <td>{{ $studentRecord['grade_level'] }}</td>
                        <td>{{ $studentRecord['enrollment_date'] }}</td>
                        <td>{{ $studentRecord['graduation_date'] }}</td>
                        <td>{{ $studentRecord['roll_no'] }}</td>
                        <td>{{ $studentRecord['status'] }}</td>
                        <td>

                            <button type="button" class="btn btn-primary btn-hover fast-title edit-studentRecord-button"
                                data-toggle="modal" data-target="#updateStudentRecord"
                                data-record-id="{{ $studentRecord['id'] }}"
                                data-academic-year="{{ $studentRecord['academic_year'] }}"
                                data-grade-level="{{ $studentRecord['grade_level'] }}"
                                data-enrollment-date="{{ $studentRecord['enrollment_date'] }}"
                                data-graduation-date="{{ $studentRecord['graduation_date'] }}"
                                data-roll-no="{{ $studentRecord['roll_no'] }}" data-status="{{ $studentRecord['status'] }}"
                                title="Edit Student Record">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>


                            <x-utils.link :attrs="[
                                'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                'url' => route('student-records.delete', $studentRecord['id']),
                                'type' => 'delete',
                                'title' => 'Delete',
                            ]" />

                        </td>
                    </tr>
                @endforeach
            @endif

        </table>

    </div>

    <div class="p-3">

        <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#createParent"><i
                class="fa-solid fa-circle-plus"></i>
            {{ __('Parents Info') }}
        </button>


        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Parent Name') }}</th>

                <th>{{ __('Email') }}</th>
                <th>{{ __('Phone') }}</th>
                <th>{{ __('Address') }}</th>
                <th>{{ __('Relationship') }}</th>
                <th>{{ __('Job') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>

            @if(count($student->parentmodels) > 0)
                @php
                    $getLastSerialNo = getLastSerialNo($student->parentmodels);
                @endphp

                @foreach ($student->parentmodels as $key => $parent)
                    <tr>
                        <td>{{ $getLastSerialNo + $key + 1 }}</td>
                        <td>{{ $parent['name'] }}</td>
                        <td>{{ $parent['email'] }}</td>
                        <td>{{ $parent['phone'] }}</td>
                        <td>{{ $parent['address'] }}</td>
                        <td>{{ $parent['relationship'] }}</td>
                        <td>{{ $parent['job'] }}</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-hover fast-title edit-parent-button"
                                data-toggle="modal" data-target="#updateParent" title="Edit Parent"
                                data-parent-id="{{ $parent['id'] }}" data-name="{{ $parent['name'] }}"
                                data-email="{{ $parent['email'] }}" data-phone="{{ $parent['phone'] }}"
                                data-address="{{ $parent['address'] }}" data-relationship="{{ $parent['relationship'] }}"
                                data-job="{{ $parent['job'] }}">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>



                            <x-utils.link :attrs="[
                                'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                'url' => route('parents.delete', $parent['id']),
                                'type' => 'delete',
                                'title' => 'Delete',
                            ]" />

                        </td>
                    </tr>
                @endforeach
            @endif


        </table>

    </div>



    <div class="modal fade" id="createStudentRecord" tabindex="-1" role="dialog"
        aria-labelledby="createStudentRecordLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createStudentRecordLabel">Create Student Record</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <x-forms.form-tag :attrs="[
                        'class' => 'student-record-create-form',
                        'id' => 'student-record-create-form',
                        'action' => route('student-records.store', $student->id),
                        'method' => 'post',
                        'formName' => 'student-record-create-form',
                    ]">

                        {{-- <input type="hidden" name="student_id" id="student_id" value="{{ $firstStudent->id ?? '' }}"  class="student_id" required="required"> --}}

                        <x-forms.text-input :attrs="[
                            'name' => 'academic_year',
                            'id' => 'academic_year',
                            'value' => '',
                            'label' => 'Academic year',
                            'class' => 'academic_year',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'grade_level',
                            'id' => 'grade_level',
                            'value' => '',
                            'label' => 'Grade Level',
                            'class' => 'grade_level',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'enrollmentdate',
                            'id' => 'enrollmentdate',
                            'value' => '',
                            'label' => 'Enrollment date',
                            'class' => 'date-picker',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'graduation_date',
                            'id' => 'graduation_date',
                            'value' => '',
                            'label' => 'Graduation Date',
                            'class' => 'date-picker',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'roll_no',
                            'id' => 'roll_no',
                            'value' => '',
                            'label' => 'Roll No',
                            'class' => 'roll_no',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'status',
                            'id' => 'status',
                            'value' => '',
                            'label' => 'Status',
                            'class' => 'status',
                            'required' => 'required',
                            'list' => [
                                'pass' => 'Pass',
                                'fill' => 'Fail',
                            ],
                        ]" />

                        <div class="row">
                            <div class="col-md-5"></div>
                            <div class="col-md-2"></div>
                            <div class="col-md-5 pt-5">

                            </div>
                        </div>
                        </x-forms-form-tag>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <x-forms.submit-button :attrs="[
                        'label' => 'Add',
                        'name' => 'student-record-create-form',
                        'form' => 'student-record-create-form',
                        'class' => 'float-right mx-1',
                        'id' => 'student-record-create-form',
                    ]" />
                </div>
            </div>
        </div>
    </div>




    <!-- parent create modal  -->

    <div class="modal fade" id="createParent" tabindex="-1" role="dialog" aria-labelledby="createParentLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createParentLabel">Parent Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <x-forms.form-tag :attrs="[
                        'class' => 'parent-create-form',
                        'id' => 'parent-create-form',
                        'action' => route('parents.store', $student->id),
                        'method' => 'post',
                        'formName' => 'parent-create-form',
                    ]">

                        <x-forms.text-input :attrs="[
                            'name' => 'name',
                            'id' => 'parent_name',
                            'value' => '',
                            'label' => 'Parent Name',
                            'class' => 'name',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'email',
                            'id' => 'email',
                            'value' => '',
                            'label' => 'Email',
                            'class' => 'email',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'phone',
                            'id' => 'parent_phone',
                            'value' => '',
                            'label' => 'Phone',
                            'class' => 'phone',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'address',
                            'id' => 'parent_address',
                            'value' => '',
                            'label' => 'Address',
                            'class' => 'address',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'relationship',
                            'id' => 'relationship',
                            'value' => '',
                            'label' => 'Relationship',
                            'class' => 'relationship',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'job',
                            'id' => 'job',
                            'value' => '',
                            'label' => 'Job',
                            'class' => 'job',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <div class="row">
                            <div class="col-md-5"></div>
                            <div class="col-md-2"></div>
                            <div class="col-md-5 pt-5">

                            </div>
                        </div>
                        </x-forms-form-tag>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <x-forms.submit-button :attrs="[
                        'label' => 'Add',
                        'name' => 'parent-create-form',
                        'form' => 'parent-create-form',
                        'class' => 'float-right mx-1',
                        'id' => 'parent-create-form',
                    ]" />
                </div>
            </div>
        </div>
    </div>



    <!-- studentRecord update modal  -->
    @if(count($student->studentRecords) > 0)
        <div class="modal fade" id="updateStudentRecord" tabindex="-1" role="dialog"
            aria-labelledby="updateStudentRecordLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateStudentRecordLabel">Edit StudentRecord</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <x-forms.form-tag :attrs="[
                            'class' => 'studentRecord-update-form',
                            'id' => 'studentRecord-update-form',
                            'action' => route('student-records.update', $studentRecord['id'] ?? ''),
                            'method' => 'post',
                            'formName' => 'studentRecord-update-form',
                        ]">

                            @csrf
                            @method('POST')


                            <x-forms.text-input :attrs="[
                                'name' => 'academic_year',
                                'id' => 'academic_year_update',
                                'value' => $studentRecord['academic_year'] ?? '',
                                'label' => 'Academic year',
                                'class' => 'academic_year',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'grade_level',
                                'id' => 'grade_level_update',
                                'value' => $studentRecord['grade_level'] ?? '',
                                'label' => 'Grade Level',
                                'class' => 'grade_level',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'enrollment_date',
                                'id' => 'enrollment_date_update',
                                'value' => $studentRecord['enrollment_date'] ?? '',
                                'label' => 'Enrollment date',
                                'class' => 'date-picker',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'graduation_date',
                                'id' => 'graduation_date_update',
                                'value' => $studentRecord['graduation_date'] ?? '',
                                'label' => 'Graduation Date',
                                'class' => 'date-picker',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'roll_no',
                                'id' => 'roll_no_update',
                                'value' => $studentRecord['roll_no'] ?? '',
                                'label' => 'Roll No',
                                'class' => 'roll_no',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.select-with-key-value :attrs="[
                                'name' => 'status',
                                'id' => 'status',
                                'selected' => $studentRecord['status'],
                                'label' => 'Status',
                                'class' => 'status',
                                'required' => 'required',
                                'list' => [
                                    'pass' => 'Pass',
                                    'fill' => 'Fail',
                                ],
                            ]" />

                            <div class="row">
                                <div class="col-md-5"></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-5 pt-5">

                                </div>
                            </div>
                            </x-forms-form-tag>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <x-forms.submit-button :attrs="[
                            'label' => 'Update',
                            'name' => 'studentRecord-update-form',
                            'form' => 'studentRecord-update-form',
                            'class' => 'float-right mx-1',
                            'id' => 'studentRecord-update-form',
                        ]" />
                    </div>
                </div>
            </div>
        </div>
    @endif
    <!-- parent update modal  -->
    @if(count($student->parentmodels) > 0)
        <div class="modal fade" id="updateParent" tabindex="-1" role="dialog" aria-labelledby="updateParentLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateParentLabel">Edit Parent</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <x-forms.form-tag :attrs="[
                            'class' => 'parent-update-form',
                            'id' => 'parent-update-form',
                            'action' => route('parents.update', $parent['id'] ?? ''),
                            'method' => 'post',
                            'formName' => 'parent-update-form',
                        ]">

                            @csrf
                            @method('POST')


                            <x-forms.text-input :attrs="[
                                'name' => 'name',
                                'id' => 'name_update',
                                'value' => $parent['name'] ?? '',
                                'label' => 'Parent Name',
                                'class' => 'name',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'email',
                                'id' => 'email_update',
                                'value' => $parent['email'] ?? '',
                                'label' => 'Email',
                                'class' => 'email',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'phone',
                                'id' => 'phone_update',
                                'value' => $parent['phone'] ?? '',
                                'label' => 'Phone',
                                'class' => 'phone',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'address',
                                'id' => 'address_update',
                                'value' => $parent['address'] ?? '',
                                'label' => 'Address',
                                'class' => 'address',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'relationship',
                                'id' => 'relationship_update',
                                'value' => $parent['relationship'] ?? '',
                                'label' => 'Relationship',
                                'class' => 'relationship',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <x-forms.text-input :attrs="[
                                'name' => 'job',
                                'id' => 'job_update',
                                'value' => $parent['job'] ?? '',
                                'label' => 'Job',
                                'class' => 'job',
                                'required' => 'required',
                                'placeholder' => '',
                            ]" />

                            <div class="row">
                                <div class="col-md-5"></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-5 pt-5">

                                </div>
                            </div>
                            </x-forms-form-tag>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <x-forms.submit-button :attrs="[
                            'label' => 'Update',
                            'name' => 'parent-update-form',
                            'form' => 'parent-update-form',
                            'class' => 'float-right mx-1',
                            'id' => 'parent-update-form',
                        ]" />
                    </div>
                </div>
            </div>
        </div> 
    @endif
@endsection
