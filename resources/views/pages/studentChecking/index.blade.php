@extends('layouts.template.app')

@section('content')

<div class="text-center p-3">
    <h3 class="text-center">{{ __('Student Checking') }}</h3>
</div>

@include('pages.studentChecking.forms.filter')
    
<div class="p-3">
    <table class="table table-bordered mt-2">
        <tr>
            <th>{{ __('No.') }}</th>
            <th>{{ __('Name') }}</th>
            <th>{{ __('NRC Number') }}</th>
            <th>{{ __('Date of Birth') }}</th>
            <th>{{ __('Gender') }}</th>
            <th>{{ __('Email') }}</th>
            <th>{{ __('Phone') }}</th>
            <th>{{ __('Address') }}</th>
            <th>{{ __('Action') }}</th>
        </tr>

        @foreach ($students as $key => $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->nrc_number }}</td>
                <td>{{ $student->date_of_birth }}</td>
                <td>{{ $student->gender }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->address }}</td>
                <td>
                <form method="POST" action="{{ route('student.approve', $student->id) }}">
                    @csrf
                    @method('POST')
                    <button type="submit" class="btn btn-primary btn-hover" title="Approved">
                        <x-forms.icon src="{{ asset('images/approved.png') }}" alt="" text="" />
                    </button>
                </form>

                </td>
            </tr>
        @endforeach
    </table>
    {{ $students->links() }}
</div>

@endsection
