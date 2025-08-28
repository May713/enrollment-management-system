@extends('layouts.template.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">{{ __('Preview Student Card') }}</h3>
                    </div>
                    <div class="card-body">
                        <!-- First Student Card Frame -->
                        <div class="student-card-frame" style="width: 575px; height: 350px; border: 2px solid #ddd; padding: 20px; border-radius: 15px; background: #f8f9fa; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-bottom: 20px; position: relative;">
                            <!-- Logo and University Text Parallel -->

                            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                                <!-- Logo Frame -->
                                <!-- <div style="float: left; width: 90px; height: 90px; background-color: #ededed; border-radius: 8px; margin-right: 20px;"></div> -->
                                <img src="{{ asset('images/uni-logo.png') }}" alt="University Logo" class="img-fluid" style="max-width: 100px;">
<!-- <img src="file:///{{ str_replace('\\', '/', asset('images/uni-logo.png')) }}" width="100" height="100"> -->



<!-- @php
    $logoPath = asset('images/uni-logo.png');
@endphp

@if(file_exists($logoPath))
    <img src="{{ $logoPath }}" width="100" height="100">
@else
    <div style="width:100px;height:100px;border:2px dashed #ccc;display:flex;align-items:center;justify-content:center;">
        No Image
    </div>
@endif -->




                                <!-- University Text -->
                                <div style="text-align: center; flex: 1;">
                                    <p style="margin: 0; font-size: 1.25rem;">Ministry of Science and Technology</p>
                                    <p style="margin: 0; font-size: 1.25rem;">Department of Advanced Science and Technology</p>
                                    <p style="margin: 0; color: #0463CA; font-size: 1.25rem;">University Of Computer Studies (Thaton)</p>
                                    <p style="margin: 0; font-size: 1.25rem;">Academic Year - {{ $studentCard->academic_year_name }}</p>
                                </div>
                            </div>
                            
                            <hr style="border-top: 0.5px solid #0463CA;">

                            <!-- Student Photo and Details -->
                            <div style="display: flex; align-items: center; margin-bottom: 20px; margin-top: 20px;">
                                <!-- <div style="float: left; width: 140px; height: 150px; background-color: #ededed; border-radius: 10px; margin-right: 20px;"></div> -->

                                <div class="photo-container mr-3">
                                    <!-- @if ($studentCard->photo) -->
                                        <!-- <img src="{{ asset('storage/' . $studentCard->photo) }}" alt="Student Photo" class="student-photo img-fluid" style="width: 150px; height: 150px;"> -->
                                    <!-- @else -->
                                        <img src="{{ asset('images/default-photo.jpg') }}" alt="Default Photo" class="student-photo img-fluid" style="width: 150px; height: 150px;">
                                    <!-- @endif -->
                                </div>
                                <div class="details-container">
                                    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                                        <tbody>
                                            <tr>
                                                <th style=" width: 170px; text-align: left; padding-left: 175px;">{{ __('Name:') }}</th>
                                                <td  style="">{{ $studentCard->student_name }}</td>
                                            </tr>
                                            <tr>
                                                <th style=" width: 170px; text-align: left; padding-left: 175px;">{{ __('Academic Level:') }}</th>
                                                <td  style="">{{ $studentCard->academic_level_name }}</td>
                                            </tr>
                                            <tr>
                                                <th style=" width: 170px; text-align: left; padding-left: 175px;">{{ __('Academic Program:') }}</th>
                                                <td  style="">{{ $studentCard->academic_program_name }}</td>
                                            </tr>
                                            <tr>
                                                <th style=" width: 170px; text-align: left; padding-left: 175px;">{{ __('Roll No:') }}</th>
                                                <td  style="">{{ $studentCard->student_roll_no }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Signature and Rector Text -->
                            <div class="signature-rector" style="text-align: right; position: absolute; bottom: 10px; right: 10px;">
                                <p style="margin-right: 10px;">Rector Signature</p>
                            </div>
                        </div>

                        <!-- New Student Card Frame for Additional Details -->
                        <div class="student-card-frame" style="width: 575px; height: 350px; border: 2px solid #ddd; padding: 20px; border-radius: 15px; background: #f8f9fa; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-bottom: 20px; position: relative;">
    <table style="width: 100%; border-collapse: collapse; margin-top: 30px;">
        <tbody>
            <tr>
                <th style="width: 170px;  text-align: left; padding-right: 10px; padding-bottom: 8px;">{{ __('NRC Number:') }}</th>
                <td style="padding-bottom: 8px;">{{ $studentCard->student_nrc }}</td>
            </tr>
            <tr>
                <th style=" text-align: left; padding-right: 10px; padding-bottom: 8px;">{{ __('Father\'s Name:') }}</th>
                <td style="padding-bottom: 8px;">{{ $studentCard->father_name }}</td>
            </tr>
            <tr>
                <th style=" text-align: left; padding-right: 10px; padding-bottom: 8px;">{{ __('Address:') }}</th>
                <td style="padding-bottom: 8px;">{{ $studentCard->student_address }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Signature and Rector Text -->
    <div class="signature-rector" style="text-align: right; position: absolute; bottom: 10px; right: 10px;">
        <p style="margin-right: 10px;">Student Signature</p>
    </div>
</div>

                    </div>
                    <div class="text-center mt-4 mb-4">
                        <a href="{{ route('student-cards.index') }}" class="btn btn-primary">{{ __('Back to List') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
