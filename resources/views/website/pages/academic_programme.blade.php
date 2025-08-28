@extends('website.layouts.app')

@section('content')

<div class="container px-5 list">
        <div class="row justify-content-center" id="academicProgramme">
        <div class="text-center mb-3">
                <br>
            </div>    
        <div class="text-center mb-3">
                <h3>Academic Programme</h3>
            </div>
            <div class="col-md-4 col-sm-4 text-center mb-3">
                <img src="{{ asset('images/academic_programme.jpg') }}" alt="Categories" class="img-fluid">
            </div>

            <div class="col-md-8 col-sm-6 mb-3">
            <div class="mt-3">
                <h5>Programme Structure for Bachelor Degrees (B.C.Sc./B.C.Tech.)</h5>
                <ul>
                    <li>Students have to take five years (10 semesters) course work for bachelor degree.</li>
                    <li>Students are required to pass all semesters in mid-term and final examination for course work.</li>
                    <li>Students are required to fulfill the attendance percentage up to 75% for every course work year. Otherwise, they have no chance to sit for the exams.</li>
                    <li>After five years of course work, qualified students can join to Master degree.</li>
                </ul>

                <h5>Duration of Programme</h5>
                <p>The bachelor programme is full-time and divided into two semesters in every course work year.</p>
                <ul>
                    <li><strong>First Semester:</strong> December to April</li>
                    <li><strong>Second Semester:</strong> June to October</li>
                </ul>
            </div>
            </div>

        </div>
    </div>
@endsection

