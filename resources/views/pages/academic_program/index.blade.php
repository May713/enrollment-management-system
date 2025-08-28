@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Academic Program') }}</h3>
    </div>

    <div class="p-3">
        <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#academicProgram"><i class="fa-solid fa-circle-plus"></i>
            Create Academic Program
        </button>
    
        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Academic Program') }}</th>

                <th>{{ __('Action') }}</th>
            </tr>
            @isset($academic_programs)
                @php
                    $getLastSerialNo = getLastSerialNo($academic_programs);
                @endphp

                @foreach ($academic_programs as $key => $academic_program)
                    <tr>
                        <td>{{ $getLastSerialNo+ $key + 1 }}</td>
                        <td>
                            {{ $academic_program->name}}
                        </td>
                        <td>
                            @if (isSuperAdmin())
                                <button type="button" class="btn btn-primary btn-hover fast-title edit-academicProgram-button" data-toggle="modal"
                                    data-target="#updateAcademicProgram" data-id="{{ $academic_program->id }}"
                                    data-name="{{ $academic_program->name }}"  title="Edit Academic Program">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <button type="button" class="btn btn-success btn-hover fast-title academic-assign-button" data-toggle="modal"
                                    data-target="#academicAssign" data-program_id="{{ $academic_program->id }}"
                                      title="Assign Academic Program">
                                      <i class="fa-solid fa-plus"></i>
                                </button>
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-info btn-hover fast-title',
                                    'url' => route('show.academic_assign', $academic_program->id),
                                    // 'url' => '',
                                    'type' => 'view',
                                    'title' => 'View Detail',
                                ]" />
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                    'url' => route('academicprogram.delete', $academic_program->id),
                                    'type' => 'delete',
                                    'title' => 'Delete',
                                ]" />
                            @endif
                        </td>
                    </tr>
                @endforeach
             @endisset
        </table>
        {{ $academic_programs->links() }}
    </div>

    <div class="modal fade" id="academicProgram" tabindex="-1" role="dialog" aria-labelledby="academicProgramLebel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="academicProgramLebel">Create Academic Program</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <x-forms.form-tag :attrs="[
                'class' => 'academic-program-create-form' ,
                'id' => 'academic-program-create-form',
                'action' => route('academicprogram.store'),
                'method' => 'post',
                'formName' => 'academic-program-create-form'
                ]">
                
                <x-forms.text-input :attrs="[
                    'name' => 'academic',
                    'id' => 'academic_program',
                    'value' => '',
                    'label' => 'Academic Program',
                    'class' => 'academic_program',
                    'required' => 'required',
                    'placeholder' => ''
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
                        'name' => 'form-submit-button',
                        'form' => 'academic-program-create-form',
                        'class' => 'float-right mx-1',
                        'id' => 'academic-program-create-form'
                    ]"/>
            </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateAcademicProgram" tabindex="-1" role="dialog" aria-labelledby="updateAcademicprogram"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateAcademicprogram">Edit Academic Program</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <x-forms.form-tag :attrs="[
                            'class' => 'academic-program-update-form',
                            'id' => 'academic-program-update-form',
                            'action' => route('academicprogram.update','$academic_program->id'),
                            'method' => 'put',
                            'formName' => 'academic-program-update-form',
                        ]">

                            <x-forms.text-input :attrs="[
                                'name' => 'program',
                                'id' => 'update-academic-program',
                                'value' => '',
                                'label' => 'Academic Program',
                                'class' => 'academic',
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
                            'name' => 'form-submit-button',
                            'form' => 'academic-program-update-form',
                            'class' => 'float-right mx-1',
                            'id' => 'academic-program-update-form',
                        ]" />
                    </div>
                </div>
            </div>
    </div>


    <div class="modal fade" id="academicAssign" tabindex="-1" role="dialog" aria-labelledby="academicAssignLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="academicAssignLabel">Assign Academic Program</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <x-forms.form-tag :attrs="[
                    'class' => 'academic-assign-form',
                    'id' => 'academic-assign-form',
                    'action' => route('academicprogram.academic_assign','$academic_program->id'),
                    'method' => 'post',
                    'formName' => 'academic-assign-form',
                ]">

                    <x-forms.select-with-key-value  :attrs="[
                        'name' => 'academic_level',
                        'id' => 'academic_level',
                        'value' => '',
                        'label' => 'Academic Level',
                        'class' => 'academic_level',
                        'list' => $academic_levels,
                        'required' => 'required',
                        'placeholder' => ''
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
                    'label' => 'Save',
                    'name' => 'academic-assign-form',
                    'form' => 'academic-assign-form',
                    'class' => 'float-right mx-1',
                    'id' => 'academic-assign-form',
                ]" />
            </div>
        </div>
    </div>
</div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '.edit-academicProgram-button', function() {
            var academicProgramId = $(this).data('id');
            var academicProgramName = $(this).data('name');

            // Construct the route URL for updating the category
            var updateRoute = "{{ route('academicprogram.update', ':id') }}";
            updateRoute = updateRoute.replace(':id', academicProgramId);

            // Set the form action to update the correct category
            $('#academic-program-update-form').attr('action', updateRoute);

            // Populate the input fields with the current category data
            $('#update-academic-program').val(academicProgramName);


            // Open the modal
            $('#updateAcademicProgram').modal('show');
        });

        $(document).on('click', '.academic-assign-button', function() {
            var academicProgramId = $(this).data('program_id');
            var updateRoute = "{{ route('academicprogram.academic_assign', ':id') }}";
            updateRoute = updateRoute.replace(':id', academicProgramId);
            $('#academic-assign-form').attr('action', updateRoute);
            $('#academicAssign').modal('show');
        });
    </script>
    
@endsection
