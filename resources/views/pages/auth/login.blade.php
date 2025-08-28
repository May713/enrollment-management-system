@extends('layouts.template.login')
@section('content')
    {{-- @include('pages/auth/nav') --}}

    <div class="container pt-5 mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info" style="background-color: #17a2b8!important">
                        <h3>{{ __('Login') }}</h3>
                    </div>
    
                    <div class="card-body mt-4 mb-4">
                        <x-forms.form-tag :attrs="[
                            'id' => 'login-form',
                            'formName' => 'login-form',
                            'id' => 'login-form',
                            'class' => 'login-form',
                            'method' => 'post',
                            'action' => route('user.login')
                        ]">
                            @csrf
    
                            <div class="form-group row">
                                <label for="username" class="col-md-4 col-form-label text-md-right">{{ __('Username') }}</label>
                                <div class="col-md-6">
                                    <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" placeholder="User Name or Gmail" autofocus>
                                    @error('username')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
    
                            <div class="form-group row">
                                <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>
                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
    
                            <div class="form-group row">
                                <div class="col-md-6 offset-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
    
                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">
                                    <button class="btn btn-info" type="submit" name="form-submit-button" form="login-form">{{ __('Login') }}</button>
                                </div>
                            </div>
                        </x-forms.form-tag>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection