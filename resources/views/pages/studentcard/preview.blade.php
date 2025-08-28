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
                        <div class="student-card-frame p-3 mb-4 position-relative">
                            <!-- University Logo and Name Centered -->
                            <div class="university-info d-flex justify-content-center align-items-center mb-4">
                                <img src="{{ asset('images/uni-logo.png') }}" alt="University Logo" class="img-fluid" style="max-width: 100px;">
                                <div class="text-center ml-3">
                                    <h5>Ministry of Science and Technology</h5>
                                    <h6>Department of Advanced Science and Technology</h6>
                                    <br>
                                    <h6 style="color: #0463CA;">University Of Computer Studies (Thaton)</h6>
                                    <h5>Academic Year - {{ $studentCard->academic_year_name }}</h5>
                                </div>
                            </div>
                            <hr> <!-- Moved hr here -->

                            <!-- Student Photo and Details -->
                            <div class="d-flex mb-4 align-items-center">
                                <div class="photo-container mr-3">
                                    @if ($studentCard->photo)
                                        <img src="{{ asset('storage/' . $studentCard->photo) }}" alt="Student Photo" class="student-photo img-fluid" style="width: 150px; height: 150px;">
                                    @else
                                        <img src="{{ asset('images/default-photo.jpg') }}" alt="Default Photo" class="student-photo img-fluid" style="width: 150px; height: 150px;">
                                    @endif
                                </div>
                                <div class="details-container">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <th style="width: 45%; padding-right: 10px;">{{ __('Name:') }}</th>
                                                <td>{{ $studentCard->student_name }}</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 45%; padding-right: 10px;">{{ __('Academic Level:') }}</th>
                                                <td>{{ $studentCard->academic_level_name }}</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 45%; padding-right: 10px;">{{ __('Academic Program:') }}</th>
                                                <td>{{ $studentCard->academic_program_name }}</td>
                                            </tr>
                                            <tr>
                                                <th style="width: 45%; padding-right: 10px;">{{ __('Roll No:') }}</th>
                                                <td>{{ $studentCard->student_roll_no }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Signature and Rector Text -->
                            <div class="signature-rector text-right position-absolute" style="bottom: 10px; right: 10px;">
                                <img src="{{ asset('images/rector-sign.png') }}" alt="Signature" class="img-fluid" style="max-width: 50px;">
                                <p class="mb-0 mt-1">Rector Signature</p>
                            </div>
                        </div>

                        <!-- New Student Card Frame for Additional Details -->
                        <div class="student-card-frame p-3 mb-4 position-relative">
                            <table class="table table-borderless" style="margin-top: 30px;">
                                <tbody>
                                    <tr>
                                        <th style="width: 45%; padding-right: 10px;">{{ __('NRC Number:') }}</th>
                                        <td>{{ $studentCard->student_nrc }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 45%; padding-right: 10px;">{{ __('Father\'s Name:') }}</th>
                                        <td>{{ $studentCard->father_name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="width: 45%; padding-right: 10px;">{{ __('Address:') }}</th>
                                        <td>{{ $studentCard->student_address }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Signature and Rector Text -->
                            <div class="signature-rector text-right position-absolute" style="bottom: 10px; right: 10px;">
                                <img src="{{ asset('images/rector-sign.png') }}" alt="Signature" class="img-fluid" style="max-width: 50px;">
                                <p class="mb-0 mt-1">Student Signature</p>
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

    <style>
        .student-card-frame {
            width: 575px; /* Fixed width */
            height: 350px; /* Fixed height */
            border: 2px solid #ddd;
            padding: 20px;
            border-radius: 15px;
            background: linear-gradient(to bottom right, #f8f9fa, #e9ecef);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden; /* Ensure content doesn't overflow */
        }
        .student-card-frame .card-title {
            font-weight: bold;
            color: #007bff;
        }
        .student-card-frame hr {
            border-top: 1px solid #0463CA;
        }
        .student-card-frame .card-text strong {
            color: #343a40;
        }
        .university-info {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .university-info img {
            max-width: 100px;
            margin-right: 10px;
        }
        .university-info h4, .university-info h5, .university-info h6 {
            margin: 0;
            color: #343a40;
        }
        .university-info h4 {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .university-info h5 {
            font-size: 1.25rem;
        }
        .university-info h6 {
            font-size: 1rem;
        }
        .photo-container {
            flex-shrink: 0;
            margin-left: 20px;
        }
        .photo-container img.student-photo {
            width: 150px;
            height: 150px;
            object-fit: cover; /* Ensures the photo covers the dimensions without stretching */
            border-radius: 10px; /* Adds a slight border radius for a softer look */
        }
        .details-container {
            flex-grow: 1;
            margin-top: -5px; /* Adjust the margin between table rows */
        }
        .details-container table {
            margin-bottom: 0; /* Remove bottom margin of the table */
            width: 100%;
        }
        .details-container th, .details-container td {
            vertical-align: top; /* Ensures vertical alignment of content */
            padding: 5px; /* Adjust padding for better spacing */
            border: none; /* Remove border from th and td */
        }
        .signature-rector img {
            max-width: 50px;
        }

        .signature-rector {
            margin-right: 25px;
        }

        .sky-blue-text {
        color: #87CEEB; /* Sky blue color */
        }

        
    </style>
@endsection
