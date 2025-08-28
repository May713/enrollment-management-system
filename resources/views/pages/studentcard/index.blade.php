@extends('layouts.template.app')

@section('content')
    <div class="text-center p-3">
        <h3 class="text-center">{{ __('Student Card') }}</h3>
    </div>

    @if (isSuperAdmin())
        @include('pages.studentcard.forms.filter')
    @endif

    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif
    <div class="p-3">
        <table class="table table-bordered mt-2">
            <thead>
                <tr>
                    <th>{{ __('No.') }}</th>
                    <th>{{ __('Student Name') }}</th>
                    <th>{{ __('Academic Year') }}</th> <!-- New Column -->
                    <th>{{ __('Academic Level') }}</th>
                    <th>{{ __('Academic Program') }}</th>
                    <th>{{ __('Student Roll No') }}</th>
                    <th class="col-1">{{ __('Student NRC') }}</th>
                    <th>{{ __('Father Name') }}</th>
                    <th>{{ __('Student Address') }}</th>
                    <th>{{ __('Status') }}</th> <!-- New Column -->
                    <th class="col-2">{{ __('Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cardLists as $key => $card)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $card->student_name }}</td>
                        <td>{{ $card->academic_year_name }}</td> <!-- New Data -->
                        <td>{{ $card->academic_level_name }}</td>
                        <td>{{ $card->academic_program_name }}</td>
                        <td>{{ $card->student_roll_no }}</td>
                        <td>{{ $card->student_nrc }}</td>
                        <td>{{ $card->father_name ?? '-' }}</td>
                        <td>{{ $card->student_address }}</td>
                        <td>
            @if (in_array($card->student_id, session()->get('generated_cards', [])))
                <span class="text-success">✔</span>
            @else
                <span class="text-danger">✘</span>
            @endif
        </td>
                        <td>
                            <a class="btn btn-primary btn-hover" title="Generate Card" href="{{ route('student-cards.generate', ['id' => $card->student_id]) }}" aria-expanded="false">
                                <x-forms.icon src="{{ asset('images/id-card.png') }}" alt="Generate Card" text="" />
                            </a>
                            <a class="btn btn-primary btn-hover" title="Preview Card" href="{{ route('student-cards.preview', ['id' => $card->student_id]) }}" aria-expanded="false">
                                <x-forms.icon src="{{ asset('images/preview4.png') }}" alt="Preview Card" text="" />
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $cardLists->links() }}
    </div>
@endsection
