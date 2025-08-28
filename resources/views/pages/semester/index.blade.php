@extends('layouts.template.app')

@section('content')
<div class="text-center p-3">
        <h3 class="text-center">{{ __('Semester List') }}</h3>
    </div>
   

<div class="p-3">
@if (isSuperAdmin())
            <a href="{{ route('semester.create') }}" class="btn btn-success btn-hover" id="btn-create-edit">{{ __('New Semester') }}
                <i class="fa-solid fa-circle-plus"></i></a>
        @endif   
        <table class="table table-bordered mt-2">
            <tr>
                <th>{{ __('No.') }}</th>
                <th>{{ __('Semester Name') }}</th>
                <th>{{ __('Start Date') }}</th>
                <th>{{ __('End Date') }}</th>
                <th>{{ __('Action') }}</th>
            </tr>
            @isset($semester)
                @php
                    $getLastSerialNo = getLastSerialNo($semester);
                @endphp

                @foreach ($semester as $key => $semester)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            {{$semester->name}}
                        </td>
                        <td>
                            {{$semester->start_date}}
                        </td>
                        <td>
                            {{$semester->end_date}}
                        </td>
                        <td>
                            <x-utils.link :attrs="[
                                    'class' => 'btn btn-primary btn-hover fast-title',
                                   'url' => route('semester.edit', $semester->id),
                                    'type' => 'edit',
                                    'title' => 'Edit',
                                ]" />
                               
                                <x-utils.link :attrs="[
                                    'class' => 'btn btn-danger btn-hover fast-title delete-data',
                                    'url' => route('semester.delete', $semester->id),
                                    'type' => 'delete',
                                    'title' => 'Delete',
                                ]" />
                        </td>
                    </tr>
                    @endforeach
            @endisset
        </table>
       
    </div>
    @endsection
