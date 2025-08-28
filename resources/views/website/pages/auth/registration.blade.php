@extends('website.layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row register-background">
    
    </div>
    <div class="row register">
        <div class="background-layer"></div>
        <div class="row g-0 justify-content-center register-box">
            <div class="col-lg-5 col-7 register-form" style="border: 3px solid grey;">
                
                <h3 class="mb-4 mt-0">Register</h3>
                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label class="mb-2">NRC Number <span class="required">*</span></label>
                        <div class="row">
                            <div class="col-lg-3 mb-3 mb-lg-0">
                                <select id="region" class="custom-select custom-select-lg rounded-0 @error('region') is-invalid @enderror" name="region" required>
                                    <option value="">State</option>
                                    @foreach ($states as $state)
                                    <option value="{{ $state->nrc_code }}">{{ $state->nrc_code }}</option>
                                    @endforeach
                                </select>
                                @error('region')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <select id="township" class="custom-select custom-select-lg rounded-0 @error('township') is-invalid @enderror" name="township" required>
                                    <option value="">Township</option>
                                    
                                </select>
                                @error('township')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-lg-2 mb-3 mb-lg-0">
                                <select id="number_type" name="nation_code" class="custom-select custom-select-lg rounded-0">
                                    <option value="N">နိုင်</option>
                                    <option value="(ဧည့်)">ဧည့်</option>
                                    <option value="(ပြု)">ပြု</option>
                                </select>
                            </div>
                            
                            <div class="col-lg-3">
                                <input type="number" id="number" class="form-control form-control-lg rounded-0 @error('number') is-invalid @enderror" name="number" pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==6) return false;" required placeholder="Number" value="{{ old('number') }}" />
                                @error('number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="mb-2">Gender <span class="required">*</span></label>
                        <select id="gender" name="gender" class="custom-select custom-select-lg rounded-0">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            
                        </select>
                        
                    </di>
                    </div>
                    <div class="form-group mb-3">
                        <label class="mb-2">Date of Birth <span class="required">*</span></label>
                        <div class="input-group">
                            <input type="date" id="dob" class="form-control form-control-lg rounded-0 @error('dob') is-invalid @enderror" name="dob" required value="{{ old('dob') }}" />
                            @error('dob')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="mb-2">Name <span class="required">*</span> </label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg rounded-0 @error('name') is-invalid @enderror"  name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Name" />
                            <span class="input-group-text  bg-none rounded-0"><i class="fa-regular fa-user"></i></span>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong></strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="mb-2">Email <span class="required">*</span> </label>
                        <div class="input-group">

                            <input type="email" class="form-control rounded-0 @error('email') is-invalid @enderror"  name="email" value="{{ old('') }}" required autocomplete="" placeholder="Email" />

                            <span class="input-group-text  bg-none rounded-0"><i class="fa-regular fa-envelope"></i></span>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong></strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="mb-2">Phone  <span class="required">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control rounded-0 @error('phone') is-invalid @enderror"  name="phone" value="{{ old('phone') }}" required autocomplete="phone" placeholder="Phone" />
                            <span class="input-group-text  bg-none rounded-0"><i class="fa-solid fa-phone"></i></span>
                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong></strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group mb-3">
    <label class="mb-2">Address <span class="required">*</span> </label>
    <div class="input-group">
        <input type="text" class="form-control rounded-0 @error('address') is-invalid @enderror"  name="address" value="{{ old('address') }}" required autocomplete="address" placeholder="Address" />
        <span class="input-group-text bg-none rounded-0"><i class="fa-solid fa-map-marker-alt"></i></span>
        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong></strong>
            </span>
        @enderror
    </div>
</div>


                    <div class="form-group mb-3">
                        <label class="mb-2">Password <span class="required">*</span></label>
                        <div class="input-group">
                            <input type="password" id="password" class="form-control rounded-0 @error('password') is-invalid @enderror" name="password" required  autocomplete="current-password" placeholder="Password" />
                            <span class="input-group-text bg-none rounded-0"><i id="changetype" class="fa-solid fa-eye"></i></span>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong></strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="mb-2">Confirm Password <span class="required">*</span></label>
                        <div class="input-group">
                            <input type="password" id="password_confirmation" class="form-control rounded-0 @error('password_confirmation') is-invalid @enderror" name="password_confirmation" required autocomplete="current-password" placeholder="Confirm Password" />
                            <span class="input-group-text bg-none rounded-0"><i id="changetype-confirm" class="fa-solid fa-eye"></i></span>
                            @error('password_confirmation')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-lg rounded-0 register-btn">Register</button>
                    </div>
                    <div class="d-flex justify-content-center">
                        <p class="form-check-label">Already have an account?</p>
                        <a href="{{ route('website.login') }}" class="nav-link text-info"> Login</a>
                    </div>
                </form>
            </div>
        </div>
        <!--  <div class="row logo-background justify-content-center mt-5">
            <img src="{{asset('images/logo.png')}}" alt="logo" />
        </div>
        <div class="row logo-text">
            <h4 class="text-center"></h4>
            <p class="text-center"></p>
        </div>  -->
    </div>
</div>

@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        $(document).ready(function() {
        $('#region').on('change', function() {
            var regionId = $(this).val();
            if (regionId) {
                $.ajax({
                    url: '{{ route("getTownships") }}',
                    type: 'GET',
                    data: { nrc_code: regionId },
                    dataType: 'json',
                    success: function(data) {
                        $('#township').empty().append('<option value="">Township</option>');
                        $.each(data, function(key, value) {
                            $('#township').append('<option value="' + value.id + '">' + value.name_en+'/'+value.name_mm + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            } else {
                $('#township').empty().append('<option value="">Township</option>');
            }
        });
    });
    document.getElementById('number').addEventListener('input', function (e) {
    this.value = this.value.replace(/\D/g, ''); // Remove non-numeric characters
    if (this.value.length > 6) {
        this.value = this.value.slice(0, 6);
    }
});
    });
    
</script>
<style>
    .required {
    color: red;
}
</style>