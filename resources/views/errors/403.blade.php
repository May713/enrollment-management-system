@extends('layouts.template.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Forbidden') }}</div>

                    <div class="card-body">
                        <h5 class="card-title">You do not have permission to access this page.</h5>
                        <p class="card-text">Please contact the administrator if you believe this is an error.</p>
                        {{-- <a href="{{ url()->previous() }}" class="btn btn-primary">Go Back</a>
                        <a href="{{ url('/') }}" class="btn btn-secondary">Home</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
