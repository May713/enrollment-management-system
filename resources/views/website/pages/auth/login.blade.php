@extends('website.layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row login-background"></div>
    <div class="row login">
        <div class="background-layer"></div>
        <div class="row g-0 login-box justify-content-center">
            
            <div class="col-lg-5 col-7 login-form" style="border: 3px solid grey;">
                
                <h3 class="mb-4 mt-0">Login</h3>
                <form action="{{route('user.login')}}" method="POST">
                    @csrf
                   

                    <div class="form-group mb-3">
                        <label class="mb-2">Username or Email </label>
                        <div class="input-group">
                            <input type="email" class="form-control rounded-0 @error('username') is-invalid @enderror"  name="username" value="{{ old('username') }}" required autocomplete="username" placeholder="Username or Email" />
                            <span class="input-group-text  bg-none rounded-0"><i class="fa-regular fa-envelope"></i></span>
                            @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="mb-2">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" class="form-control rounded-0 @error('password') is-invalid @enderror" name="password" required  autocomplete="current-password" placeholder="Password *" />
                            <span class="input-group-text bg-none rounded-0"><i id="changetype" class="fa-solid fa-eye"></i></span>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <a class="nav-link text-info mb-3" href="#">Forgot Password?</a>
                        </div>
                    </div>

                    
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-lg rounded-0 login-btn">Login</button>
                    </div>
                    <div class="d-flex justify-content-center">
                        <p class="form-check-label">Don't have an account?</p>
                        <a href="{{ route('website.register') }}" class="nav-link text-info"> Create One</a>
                    </div>
                </form>
            </div>
        </div>
        {{-- <div class="row logo-background justify-content-center mt-5">
            <img src="{{asset('images/logo.png')}}" alt="logo" />
        </div>
        <div class="row logo-text">
            <h4 class="text-center"></h4>
            <p class="text-center"></p>
        </div> --}}
    </div>
</div>

@endsection