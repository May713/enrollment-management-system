@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Academic Year') }}</h3>
    </div>
    @if (isSuperAdmin())
        @include('pages.academicYear.forms.filter')
    @endif

    <div class="p-3">
        <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#academicYear"><i class="fa-solid fa-circle-plus"></i>
            Create Academic Year
        </button>
    
        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Academic Level') }}</th>
                <th>{{ __('Academic Year ') }}</th>
                <th>{{ __('Start Date') }}</th>
                <th>{{ __('End Date') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>
            @isset($data['academic'])
                @php
                    $getLastSerialNo = getLastSerialNo($data['academic']);
                @endphp

                @foreach ($data['academic'] as $key => $academic_year)
                    <tr>
                        <td>{{  $key + 1 }}</td>
                        <td>
                            {{ $academic_year->academicLevel ? $academic_year->academicLevel->level_name : 'N/A'}}  
                        </td>
                        <td>
                            {{ $academic_year->name }}
                        </td>
                        <td>
                            {{ $academic_year->start_date }}
                        </td>
                        <td>
                            {{ $academic_year->end_date }}
                        </td>
                        <td>
                            @if (isSuperAdmin())
                                <button type="button" class="btn btn-primary btn-hover fast-title edit-academicYear-button" data-toggle="modal"
                                    data-target="#updateAcademicYear" data-id="{{ $academic_year->id }}" data-level="{{ $academic_year->academicLevel ? $academic_year->academicLevel->level_name : '' }}"
                                    data-name="{{ $academic_year->name }}"  data-startdate="{{ $academic_year->start_date }}"  data-enddate="{{ $academic_year->end_date }}" title="Edit Academic Year">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                    'url' => route('academic.year.delete', $academic_year->id),
                                    'type' => 'delete',
                                    'title' => 'Delete',
                                ]" />
                            @endif
                        </td>
                    </tr>
                @endforeach
             @endisset
        </table>
        {{ $data['academic']->links() }}
    </div>

    <div class="modal fade" id="academicYear" tabindex="-1" role="dialog" aria-labelledby="academicYearLebel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="academicYearLebel">Create Academic Year</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <x-forms.form-tag :attrs="[
                'class' => 'academic-year-create-form',
                'id' => 'academic-year-create-form',
                'action' => route('academicyear.store'), // Modified line
                'method' => 'post',
                'formName' => 'academic-year-create-form'
                ]">
                
                <x-forms.select-with-key-value  :attrs="[
                'name' => 'academic_level_id',
                'id' => 'academic_level_id',
                'value' => '',
                'label' => 'Academic Level',
                'class' => 'academic_level_id',
                'list' => $data['levels'],
                'required' => 'required',
                'placeholder' => ''
                ]" /> 
                <x-forms.select-with-key-value  :attrs="[
                'name' => 'year',
                'id' => 'year',
                'value' => '',
                'label' => 'Academic Year',
                'class' => 'year',
                'list' => $data['year_lists'],
                'required' => 'required',
                'placeholder' => ''
                ]" />

                <x-forms.text-input :attrs="[
                'name' => 'start_date',
                'id' => 'start_date',
                'value' => '',
                'label' => 'Start Date',
                'class' => 'date-picker',
                'list' => $data['start_date'],
                'required' => 'required',
                'placeholder' => ''
                ]" />

                <x-forms.text-input :attrs="[
                'name' => 'end_date',
                'id' => 'end_date',
                'value' =>'',
                'label' => 'End Date',
                'class' => 'date-picker',
                'list' => $data['end_date'],
                'required' => 'required',
                'placeholder' => ''
                ]" />
                
                <div class="row">
                <div class="col-md-5"></div>
                <div class="col-md-2"></div>
                <div class="col-md-5 pt-5">

                </div>
                </div>
            </x-forms.form-tag>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <x-forms.submit-button :attrs="[
                        'label' => 'Add',
                        'name' => 'form-submit-button',
                        'form' => 'academic-year-create-form',
                        'class' => 'float-right mx-1',
                        'id' => 'academic-year-create-form'
                    ]"/>
            </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="updateAcademicYear" tabindex="-1" role="dialog" aria-labelledby="updateAcademicyear"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateAcademicyear">Edit Academic Year</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <x-forms.form-tag :attrs="[
                            'class' => 'academic-year-update-form',
                            'id' => 'academic-year-update-form',
                            'action' => route('academicyear.update','$academic_year->id'),
                            'method' => 'put',
                            'formName' => 'academic-year-update-form',
                        ]">
                        <x-forms.select-with-key-value  :attrs="[
                            'name' => 'academic_level_id',
                            'id' => 'academic_level_id',
                            'value' => '',
                            'label' => 'Academic Level',
                            'class' => 'academic_level_id',
                            'list' => $data['levels'],
                            'required' => 'required',
                            'placeholder' => ''
                            ]" /> 

                        <x-forms.text-input :attrs="[
                            'name' => 'year',
                            'id' => 'academic-year-update',
                            'value' => '',
                            'label' => 'Academic Year',
                            'class' => 'year',
                            'required' => 'required',
                            'placeholder' => '',
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'start_date',
                            'id' => 'start-date',
                            'value' => '',
                            'label' => 'Start Date',
                            'class' => 'date-picker',
                            'required' => 'required',
                            'placeholder' => '',
                            
                        ]" />
                        <x-forms.text-input :attrs="[
                            'name' => 'end_date',
                            'id' => 'end-date',
                            'value' =>'',
                            'label' => 'End Date',
                            'class' => 'date-picker',
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />

                    
                             
                            <div class="row">
                                <div class="col-md-5"></div>
                                <div class="col-md-2"></div>
                                <div class="col-md-5 pt-5">

                                </div>
                            </div>
                        </x-forms.form-tag>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <x-forms.submit-button :attrs="[
                            'label' => 'Update',
                            'name' => 'form-submit-button',
                            'form' => 'academic-year-update-form',
                            'class' => 'float-right mx-1',
                            'id' => 'academic-year-update-form',
                        ]" />
                    </div>
                </div>
            </div>
        </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '.edit-academicYear-button', function() {
            var academicYearId = $(this).data('id');
            var academicLevelId = $(this).data('level');
            var academicYearName = $(this).data('name');
            var academicYearStartdate = $(this).data('startdate');
            var academicYearEnddate = $(this).data('enddate');

            // Construct the route URL for updating the category
            var updateRoute = "{{ route('academicyear.update', ':id') }}";
            updateRoute = updateRoute.replace(':id', academicYearId);

            // Set the form action to update the correct category
            $('#academic-year-update-form').attr('action', updateRoute);

            // Populate the input fields with the current category data
            $('#academic-level-update').val(academicLevelId);
            $('#academic-year-update').val(academicYearName);
            $('#start-date').val(academicYearStartdate);
            $('#end-date').val(academicYearEnddate);

            // Open the modal
            $('#updateAcademicYear').modal('show');
        });
    </script>

@endsection
