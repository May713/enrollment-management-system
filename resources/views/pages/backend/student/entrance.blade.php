@extends('layouts.template.app')

@section('content')

    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Entrance List') }}</h3>
    </div>

    <button type="button" class="btn btn-success btn-hover" data-toggle="modal" data-target="#createEntrance">
        <x-forms.icon 
            src="{{ asset('images/excel.png') }}" 
            alt="Entrance Data" 
            text="{{ __('Import Data') }}" 
        />
    </button>

    <table class="table table-bordered mt-2">
        <thead>
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('NRC') }}</th>
                <th>{{ __('Total Mark') }}</th>
                <th>{{ __('Roll No') }}</th>
                <th>{{ __('Gender') }}</th>
                <th>{{ __('Pass Year') }}</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach ($entrances as $key => $entrance)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $entrance->name }}</td>
                    <td>{{ $entrance->nrc }}</td>
                    <td>{{ $entrance->total_marks }}</td>
                    <td>{{ $entrance->roll_no }}</td>
                    <td>{{ ($entrance->gender) }}</td> <!-- Displaying gender with first letter capitalized -->
                    <td>{{ $entrance->pass_year }}</td>
                    
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="modal fade" id="createEntrance" tabindex="-1" role="dialog" aria-labelledby="createEntrancelabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createEntrancelabel">Create Entrance</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <x-forms.form-tag :attrs="[
                        'class' => 'entrance-create-form',
                        'id' => 'entrance-create-form',
                        'action' => route('entrance.import'),
                        'method' => 'post',
                        'formName' => 'entrance-create-form'
                    ]">
                        <x-forms.file-input :attrs="[
                            'name' => 'entrance_file',
                            'id' => 'entrance_file',
                            'fileType' => 'Excel',
                            'label' => 'Entrance',
                            'class' => 'entrance_file',
                            'required' => 'required',
                        ]" />
                    </x-forms.form-tag>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <x-forms.submit-button :attrs="[
                        'label' => 'Import',
                        'name' => 'entrance-create-form',
                        'form' => 'entrance-create-form',
                        'class' => 'float-right mx-1',
                        'id' => 'entrance-create-form'
                    ]"/>
                </div>
            </div>
        </div>
    </div>

@endsection
