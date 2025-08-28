@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Course List') }}</h3>
    </div>
    @if (isSuperAdmin())
        @include('pages.course.forms.filter')
    @endif
    
    <div class="p-3">
        <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#createCourse"><i class="fa-solid fa-circle-plus"></i>
            Create Course
        </button>
    
        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Level Name') }}</th>
                <th>{{ __('Academic Program') }}</th>
                <th>{{ __('Course Name') }}</th>
                <th>{{ __('Course Code') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>

            @foreach ($data['courses'] as $key => $course_data)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                     {{ $course_data->academicLevel->level_name ?? 'N/A' }}
                    </td>
                    <td>
                    {{ $course_data->academicProgram->name ?? 'N/A' }} 
                    </td>
                    <td>
                        {{ $course_data->course_name }}
                    </td>
                    <td>
                        {{ $course_data->course_code }}
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-hover fast-title edit-course-button" data-toggle="modal"
                                data-target="#updateCourse" data-id="{{ $course_data->id }}"
                                data-name="{{ $course_data->course_name }}" data-code="{{ $course_data->course_code }}" data-academic-id="{{ $course_data->academicLevel->level_name }}" title="Edit Course">
                                <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                        
                        <button type="button" class="btn btn-success btn-hover fast-title teacher-assign-button" data-toggle="modal"
                                    data-target="#teacherAssign" data-course_id="{{ $course_data->id }}"  data-name="{{ $course_data->course_name }}" data-code="{{ $course_data->course_code }}"
                                      title="Teacher Assign">
                                      <i class="fa-solid fa-plus"></i>
                        </button>

                        <x-utils.link :attrs="[
                            'class' => 'btn btn-info btn-hover fast-title',
                            'url' => route('show.teacher_assign', $course_data->id),
                            'type' => 'view',
                            'title' => 'Detail',
                        ]" />

                        <x-utils.link :attrs="[
                            'class' => 'btn btn-danger btn-hover fast-title delete-data',
                            'url' => route('course_info.delete', $course_data->id),
                            'type' => 'delete',
                            'title' => 'Delete',
                        ]" />
                    </td>
                </tr>
            @endforeach
        </table>
        {{ $data['courses']->links() }}
    </div>

    <!-- Create Course Modal -->
    <div class="modal fade" id="createCourse" tabindex="-1" role="dialog" aria-labelledby="createCourseLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createCourseLabel">Create Course</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <x-forms.form-tag :attrs="[
                        'class' => 'course-create-form',
                        'id' => 'course-create-form',
                        'action' => route('course.store'),
                        'method' => 'post',
                        'formName' => 'course-create-form'
                    ]">
                    <x-forms.select-with-key-value :attrs="[
                            'name' => 'academic_level_id',
                            'id' => 'academic_level_id',
                            'value' => '',
                            'label' => 'Academic Level',
                            'class' => 'academic_level_id',
                            'list' => $data['academicLevel'],
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />

                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'academic_program_id',
                            'id' => 'academic_program_id',
                            'value' => '',
                            'label' => 'Academic Program',
                            'class' => 'academic_program_id',
                            'list' => $data['academicProgram'],
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                        <x-forms.text-input :attrs="[
                            'name' => 'course_name',
                            'id' => 'course_name',
                            'value' => '',
                            'label' => 'Course Name',
                            'class' => 'course_name',
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                         
                         <x-forms.text-input :attrs="[
                            'name' => 'course_code',
                            'id' => 'course_code',
                            'value' => '',
                            'label' => 'Course Code',
                            'class' => 'course_code',
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                       
                    </x-forms-form-tag>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <x-forms.submit-button :attrs="[
                        'label' => 'Add',
                        'name' => 'form-submit-button',
                        'form' => 'course-create-form',
                        'class' => 'float-right mx-1',
                        'id' => 'course-create-form'
                    ]"/>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Course Modal -->
    <div class="modal fade" id="updateCourse" tabindex="-1" role="dialog" aria-labelledby="updateCourseLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateCourseLabel">Edit Course</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <x-forms.form-tag :attrs="[
                        'class' => 'course-update-form',
                        'id' => 'course-update-form',
                        'action' => route('course.edit', '$course_data->id'),
                        'method' => 'post',
                        'formName' => 'course-update-form'
                    ]">
                        
                    <x-forms.select-with-key-value :attrs="[
                            'name' => 'academic_level_id',
                            'id' => 'academic_level_id',
                            'value' => '',
                            'label' => 'Academic Level',
                            'class' => 'academic_level_id',
                            'list' => $data['academicLevel'],
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />

                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'academic_program_id',
                            'id' => 'academic_program_id',
                            'value' => '',
                            'label' => 'Academic Program',
                            'class' => 'academic_program_id',
                            'list' => $data['academicProgram'],
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'course_name',
                            'id' => 'update-course-name',
                            'value' => '',
                            'label' => 'Course Name',
                            'class' => 'course_name',
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                        <x-forms.text-input :attrs="[
                            'name' => 'course_code',
                            'id' => 'update-course-code',
                            'value' => '',
                            'label' => 'Course Code',
                            'class' => 'course_code',
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                    </x-forms-form-tag>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <x-forms.submit-button :attrs="[
                        'label' => 'Update',
                        'name' => 'form-submit-button',
                        'form' => 'course-update-form',
                        'class' => 'float-right mx-1',
                        'id' => 'course-update-form',
                    ]" />
                </div>
            </div>
        </div>
    </div>
    
    
    <div class="modal fade" id="teacherAssign" tabindex="-1" role="dialog" aria-labelledby="teacherAssignLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="teacherLabelAssign">Assign Teacher</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <x-forms.form-tag :attrs="[
                            'class' => 'teacher-assign-form',
                            'id' => 'teacher-assign-form',
                            'action' => route('course.teacher_assign', '$course_data->id'),
                            'method' => 'post',
                            'formName' => 'teacher-assign-form'
                        ]">
  
                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'teacher_id',
                            'id' => 'teacher_id',
                            'value' => '',
                            'label' => 'Teacher Name',
                            'class' => 'teacher_id',
                            'list' => $data['teachers'],
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                        <x-forms.select-with-key-value :attrs="[
                            'name' => 'year',
                            'id' => 'academic_year_id',
                            'value' => '',
                            'label' => 'Academic Year',
                            'class' => 'academic_year_id',
                            'list' => $data['academic_year'],
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                         <x-forms.select-with-key-value :attrs="[
                            'name' => 'name',
                            'id' => 'semester_id',
                            'value' => '',
                            'label' => 'Semester Name',
                            'class' => 'semester_id',
                            'list' => $data['semester'],
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />

                        <x-forms.text-input :attrs="[
                            'name' => 'course_name',
                            'id' => 'assign-course-name',
                            'value' => '',
                            'label' => 'Course Name',
                            'class' => 'course_name',
                            'required' => 'required',
                            'placeholder' => ''
                        ]" />
                        <x-forms.text-input :attrs="[
                            'name' => 'course_code',
                            'id' => 'assign-course-code',
                            'value' => '',
                            'label' => 'Course Code',
                            'class' => 'course_code',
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
                        'name' => 'teacher-assign-form',
                        'form' => 'teacher-assign-form',
                        'class' => 'float-right mx-1',
                        'id' => 'teacher-assign-form',
                    ]" />
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '.edit-course-button', function() {
            var courseId = $(this).data('id');
            var academicLevelId = $(this).data('academic-id');
            var courseName = $(this).data('name');
            var courseCode = $(this).data('code');

            // Construct the route URL for updating the category
            var updateRoute = "{{ route('course.edit', ':id') }}";
            updateRoute = updateRoute.replace(':id', courseId);

            // Set the form action to update the correct category
            $('#course-update-form').attr('action', updateRoute);

            // Populate the input fields with the current category data
            $('#update-academic-level-id').val(academicLevelId);
            $('#update-course-name').val(courseName);
            $('#update-course-code').val(courseCode);

            // Open the modal
            $('#updateCourse').modal('show');
        });
        $(document).on('click', '.teacher-assign-button', function() {
            var courseId = $(this).data('course_id');
            var courseName = $(this).data('name');
            var courseCode = $(this).data('code');
            var updateRoute = "{{ route('course.teacher_assign', ':id') }}";
            updateRoute = updateRoute.replace(':id', courseId);
            $('#teacher-assign-form').attr('action', updateRoute);
            $('#assign-course-name').val(courseName);
            $('#assign-course-code').val(courseCode);
            $('#teacherAssign').modal('show');
        });
    </script>
    @endsection