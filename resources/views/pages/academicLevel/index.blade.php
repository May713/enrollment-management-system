@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Academic Level') }}</h3>
    </div>

    <div class="p-3">
        <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#academicLevel"><i class="fa-solid fa-circle-plus"></i>
            Create Academic Level
        </button>
    
        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Academic Level') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>
            @isset($academic_levels)
                @php
                    $getLastSerialNo = getLastSerialNo($academic_levels);
                @endphp

                @foreach ($academic_levels as $key => $academic_level)
                    <tr>
                        <td>{{ $getLastSerialNo + $key + 1 }}</td>
                        <td>
                            {{ $academic_level->level_name}}
                        </td>
                        <td>
                            @if (isSuperAdmin())
                            <button type="button" class="btn btn-primary btn-hover fast-title edit-academicLevel-button" data-toggle="modal"
                                data-target="#updateAcademicLevel" data-id="{{ $academic_level->id }}"
                                data-name="{{ $academic_level->level_name }}"  title="Edit Academic Level">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                    'url' => route('academiclevel.delete', $academic_level->id),
                                    'type' => 'delete',
                                    'title' => 'Delete',
                                ]" />
                            @endif
                        </td>
                    </tr>
                @endforeach
             @endisset
        </table>
        {{ $academic_levels->links() }}
    </div>
    
    <div class="modal fade" id="academicLevel" tabindex="-1" role="dialog" aria-labelledby="createacademicLevel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createacademicLevel">Create Academic Level </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <x-forms.form-tag :attrs="[
                    'class' => 'academic-level-create-form',
                    'id' => 'academic-level-create-form',
                    'action' => route('academiclevel.store'),
                    'method' => 'post',
                    'formName' => 'academic-level-create-form'
                    ]">
                    
                        <x-forms.text-input :attrs="[
                            'name' => 'academic',
                            'id' => 'academic_level',
                            'value' => '',
                            'label' => 'Academic Level',
                            'class' => 'academic_level',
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
                            'form' => 'academic-level-create-form',
                            'class' => 'float-right mx-1',
                            'id' => 'academic-level-create-form'
                        ]"/>
                </div>
            </div>
        </div>
    </div>
    

    <div class="modal fade" id="updateAcademicLevel" tabindex="-1" role="dialog" aria-labelledby="updateAcademiclevel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateAcademiclevel">Edit Academic Level</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <x-forms.form-tag :attrs="[
                            'class' => 'academic-level-update-form',
                            'id' => 'academic-level-update-form',
                            'action' => route('academiclevel.update','$academic_level->id'),
                            'method' => 'put',
                            'formName' => 'academic-level-update-form',
                        ]">

                            <x-forms.text-input :attrs="[
                                'name' => 'level_name',
                                'id' => 'academic-level-update',
                                'value' => '',
                                'label' => 'Academic Level',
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
                            'form' => 'academic-level-update-form',
                            'class' => 'float-right mx-1',
                            'id' => 'academic-level-update-form',
                        ]" />
                    </div>
                </div>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '.edit-academicLevel-button', function() {
            var academicLevelId = $(this).data('id');
            var academicLevelName = $(this).data('name');

            // Construct the route URL for updating the category
            var updateRoute = "{{ route('academiclevel.update', ':id') }}";
            updateRoute = updateRoute.replace(':id', academicLevelId);

            // Set the form action to update the correct category
            $('#academic-level-update-form').attr('action', updateRoute);

            // Populate the input fields with the current category data
            $('#academic-level-update').val(academicLevelName);


            // Open the modal
            $('#updateAcademicLevel').modal('show');
        });
    </script>
@endsection
