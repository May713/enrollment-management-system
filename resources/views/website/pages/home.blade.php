@extends('website.layouts.app')
{{-- style="background-image: url({{asset('images/banner.jpg')}})" --}}

@section('content')
    
    <div class="container px-5" id="home">
   
        <div class="col-lg-12">
            <div id="carouselExampleIndicators" class="carousel slide " data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner" >
                    <div class="carousel-item active">
                        <img src="{{ asset('images/uni-photo.jpg') }}" class="d-block w-100 img-fluid"  alt="Assessment 1" style="height: 100%; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/uni-photo1.png') }}" class="d-block w-100 img-fluid" alt="Assessment 2" style="height: 100%; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                       <img src="{{ asset('images/uni-photo2.jpeg') }}" class="d-block w-100 img-fluid" alt="Assessment 3" style="height: 100%; object-fit: cover;"> 
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        
    </div>

    
    <div class="container list">
        <div class="row justify-content-center">
            <div class="col-md-3 col-sm-6 text-center mb-3">
                <i class="fa-solid fa-chalkboard-teacher fa-2x text-primary"></i>
                <span class="h5 font-bold mb-0">{{$data['teacherCount']}}</span> <br/> Teacher</span>
            </div>
            <div class="col-md-3 col-sm-6 text-center mb-3">
                <i class="fa-solid fa-graduation-cap fa-2x text-primary"></i>
                <span class="h5 font-bold mb-0">{{$data['courseCount']}}</span> <br/> Courses</span>
            </div>
            <div class="col-md-3 col-sm-6 text-center mb-3">
                <i class="fa-solid fa-users fa-2x text-primary"></i>
                <span class="h5 font-bold mb-0">{{$data['enrollmentCount']}}</span>  <br/> Students</span> 
            </div>
            <!-- <div class="col-md-3 col-sm-6 text-center mb-3">
                <i class="fa-solid fa-trophy fa-2x text-primary"></i>
                <span> 1000+ <br/> Gradulates</span>
            </div> -->
        </div>
    </div>
    <div class="container px-5" id="announcements">
        <div class="text-center mb-3">
            <h3>Announcements</h3>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="row justify-content-start">

                    <div class="col-md-4 col-sm-5 text-center mb-3">
                        <img src="{{ asset('images/Uni1.jpg') }}" alt="Categories" class="img-fluid">
                    </div>

                    <div class="col-md-6 col-sm-6 text-center mb-3">
                        <div class="mt-3 content" id="content-1">
                            <h5>၂၀၂၃-၂၀၂၄ ပညာသင်နှစ် သင်တန်းများဖွင့်လှစ်ကြောင်းကြေညာခြင်း</h5>
                        ကွန်ပျူတာတက္ကသိုလ်(သထုံ)တွင် ၂၀၂၃-၂၀၂၄ ပညာသင်နှစ်၊ ဘွဲ့ကြိုသင်တန်းများ 
                        (ပထမနှစ်၊ ဒုတိယနှစ်၊ တတိယနှစ်၊ စတုတ္ထနှစ်၊ ပဉ္စမနှစ် သင်တန်းများ) ကို 
                        ၂၃-၁၁-၂၀၂၃ ရက်တွင် ဖွင့်လှစ်သင်ကြားမည်ဖြစ်ရာ ပထမနှစ်ဝင်ခွင့်ရ ကျောင်းသား၊ ကျောင်းသူများအား 
                        ၁၆-၁၁-၂၀၂၃ ရက်နေ့မှ စတင်၍လည်းကောင်း၊ သင်တန်းနှစ်များအားလုံးမှ ကျောင်းသားကျောင်းသူများအား 
                        ၁၄-၁၁-၂၀၂၃ ရက်‌နေ့မှစတင်၍လည်းကောင်း ကျောင်းအပ်လက်ခံ ဆောင်ရွက်ပေးမည်ဖြစ်ပါသည်။
                        သိရှိလိုသည်များကို ၀၉-၇၈၄၁၁၁၄၅၃ ၊ ၀၉-၅၃၂၂၅၈၄ တို့သို့ ဆက်သွယ်မေးမြန်းစုံစမ်းနိုင်ပါသည်။
                        </div>
                        <a href="javascript:void(0);" onclick="toggleReadMore('content-1', this)"
                            class="read-more-link">ဆက်လက်ဖတ်ရှုရန်...</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row justify-content-end">

                    <div class="col-md-4 col-sm-5 text-center mb-3">
                        <img src="{{ asset('images/robot.jpg') }}" alt="Categories" class="img-fluid">
                    </div>

                    <div class="col-md-6 col-sm-6 text-center mb-3">
                        <div class="mt-3 content" id="content-2">
                       <h5> World Robot Game (Myanmar)</h5>
                        ဇန်နဝါရီလ ၂၅ ၊ ၂၆ ရက်နေ့တွေမှာ Clash of Robots Team နှင့် 
                        MCPA တို့ပူးပေါင်းစီစဉ်ကျင်းပခဲ့တဲ့ World Robot Game (Myanmar) 
                        ပြိုင်ပွဲကြီးတွင် ကွန်ပျူတာတက္ကသိုလ်(သထုံ) မှ BRWTနှင့် 1:1အသင်းတို့သည် 
                        on Water Robot တွင်ဝင်ရောက်ယှဉ်ပြိုင်ခဲ့ရာ နှစ်သုံးလုံး quarter final 
                        သို့တက်ရောက်နိုင်ခဲ့ပြီး 1:1 အသင်းသည် semi-final 
                        အထိတက်ရောက်နိုင်ခဲ့ကာနှစ်သင်းလုံးသည် performance prize ရရှိခဲ့ပါသည်။
                        </div>
                        <a href="javascript:void(0);" onclick="toggleReadMore('content-2', this)"
                            class="read-more-link">ဆက်လက်ဖတ်ရှုရန်...</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6">
            <div class="row justify-content-start">

<div class="col-md-4 col-sm-5 text-center mb-3">
    <img src="{{ asset('images/reexam1.jpg') }}" alt="Categories" class="img-fluid">
</div>

<div class="col-md-6 col-sm-6 text-center mb-3">
    <div class="mt-3 content" id="content-3">
    <h5>2018-2019 Mid Term Re-Exam TimeTable</h5>
    ကွန်ပျူတာတက္ကသိုလ်(သထုံ) ၏ ပညာသင်နှစ် ပထမနှစ်မှ စတုတ္ထနှစ်အထိ 
    အတန်းများအတွက် ဒုတိယနှစ်ဝက်ပြန်ဖြေစာမေးပွဲဖြေဆိုမည့် အစီအစဉ်ဇယားအား အောက်ပါအတိုင်း ထုတ်ပြန် ကြေညာလိုက်ပါသည်။

    <img src="{{ asset('images/reexam.jpg') }}" alt="Categories" class="img-fluid">
    </div>
    <a href="javascript:void(0);" onclick="toggleReadMore('content-3', this)"
        class="read-more-link">ဆက်လက်ဖတ်ရှုရန်...</a>
</div>
</div>
            </div>
            <div class="col-md-6">
                <div class="row justify-content-end">

                    <div class="col-md-4 col-sm-5 text-center mb-3">
                        <img src="{{ asset('images/seminar.jpg') }}" alt="Categories" class="img-fluid">
                    </div>

                    <div class="col-md-6 col-sm-6 text-center mb-3">
                        <div class="mt-3 content" id="content-4">
                        <h5>မြန်မာနိုင်ငံကွန်ပျူတာအသင်း(မွန်)ဦးဆောင်မှု့ဖြင့်Green Hackers Institute မှ
                        ဆရာများကနည်းပညာများကိုခေါင်းစဉ်အသီးသီးဖြင့်ဟောပြောပို့ချခဲ့ပါသည်။</h5>
                          
                    </div>
                        <a href="javascript:void(0);" onclick="toggleReadMore('content-4', this)"
                            class="read-more-link">ဆက်လက်ဖတ်ရှုရန်...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container px-5 list">
        <div class="row justify-content-center" id="academicProgramme">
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

    <div class="container px-5 list border border-5" id="backgroundHistory" style="background-color:#c3a374">
        <div class="row justify-content-center">
            <div class="text-center mb-3">
                <h3>Background History</h3>
            </div>
            <div class="col-md-4 col-sm-4 text-center mb-3">
                <img src="{{ asset('images/history-image.png') }}" alt="Categories" class="img-fluid">
            </div>

            <div class="col-md-8 col-sm-6 mb-3">
                <div class="mt-3">
                    <p class="card-text">
                    ကွန်ပျူတာတက္ကသိုလ် (တောင်ငူ) ကို ၂၀၀၀ ပြည့်နှစ်၊ စက်တင်ဘာလ (၄) ရက်နေ့တွင် 
                    အစိုးရ ကွန်ပျူတာကောလိပ်အဖြစ်တောင်ငူမြို့၊ ကေတုမတီမြို့သစ်၌  စတင်ဖွင်‌့လှစ်ခဲ့ပါသည်။ 
                    ၂၀၀၇ ခုနှစ်၊ ဇန်န၀ါရီလ (၂၀) ရက်နေ့တွင် တက္ကသိုလ်အဆင့်သို့ တိုးမြှင့်ခဲ့ပြီး ၂၀၀၈ ခုနှစ်၊ 
                    ဧပြီလ (၂၀) ရက်နေ့တွင် တောင်ငူမြို့၊ ကန်ရိုးကျေးရွာရှိ နည်းပညာတက္ကသိုလ် (တောင်ငူ) 
                    ကျောင်းနယ်မြေအား ကွန်ပျူတာတက္ကသိုလ် (တောင်ငူ) အဖြစ် လွှဲပြောင်းလက်ခံ ဖွင်‌့လှစ်ခဲ့ပါသည်။</p>
                </div>
            </div>

        </div>
    </div>


    <div class="container px-5 list" id="contactUs">
        <div class="row justify-content-center">
            <div class="text-center mb-3">
                <h3>Contact Us</h3>
            </div>
            <div class="col-md-4 col-sm-4 text-center mb-3">
            <img src="{{ asset('images/contact-image.png') }}" alt="Categories" class="img-fluid" style="max-width: 50%; height: auto;">
            </div>

            <div class="col-md-8 col-sm-6 mb-3">
            <div class="mt-3">
           
                            <address>
                                <strong>Address:</strong><br>
                                Field (Block) No. 669(a), 669(b),<br>
                                Plot No.(191, 192, 193, 194, 197, 682, 683, 684, 685, 694, 695, 696, 697, N10, N23),<br>
                                God Village,<br>
                                Thaton Township,<br>
                                Mon State.
                            </address>
                            <p><strong>Phones:</strong> +95 95322584</p>
                            <p><strong>Email:</strong> <a href="mailto:admin@ucstt.edu.mm">admin@ucstt.edu.mm</a></p>
                            <p><strong>Facebook:</strong> <a href="https://www.facebook.com/computeruniversity.thaton" target="_blank">https://www.facebook.com/computeruniversity.thaton</a></p>
            </div>
            </div>

        </div>
    </div>

    
    <div class="container px-5 list">
        <div class="text-center mb-3">
            <h3>Historical Photos</h3>
        </div>

        <div class="row justify-content-center">
    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
            <img src="{{ asset('images/record1.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>

    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
            <img src="{{ asset('images/record2.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>

    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
        <img src="{{ asset('images/record3.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>

    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
            <img src="{{ asset('images/record4.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>

</div>
<div class="row justify-content-center">
    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
            <img src="{{ asset('images/record5.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
            <img src="{{ asset('images/record6.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
            <img src="{{ asset('images/record7.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="w-100 h-100">
            <img src="{{ asset('images/record8.jpg') }}" alt="Categories" class="img-fluid rounded w-100 h-100">
        </div>
    </div>
</div>

    </div>

    <style>


        .content {
            position: relative;
            max-height: 100px;
            /* Adjust this value as needed */
            overflow: hidden;
            text-align: justify;
            transition: max-height 0.3s ease;
        }

        .content::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50px;
            /* Adjust this value as needed */
            background: linear-gradient(to bottom, transparent, white);
        }

        .content.expanded {
            max-height: none;
        }

        .content.expanded::after {
            display: none;
        }

        .read-more-link {
            display: block;
            margin-top: 10px;
            cursor: pointer;
            color: blue;
            text-decoration: underline;
        }
        html {
            scroll-behavior: smooth;
        }
    </style>
    <script>
        function toggleReadMore(contentId, linkElement) {
            var content = document.getElementById(contentId);

            if (content.classList.contains("expanded")) {
                content.classList.remove("expanded");
                linkElement.innerHTML = "ဆက်လက်ဖတ်ရှုရန်...";
            } else {
                content.classList.add("expanded");
                linkElement.innerHTML = "ပိတ်ရန်";
            }
        }
    </script>
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script> -->
<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->


    
@endsection
<style>
    .carousel-item img {
        max-width: 100%;
        height: auto;
    }

    .view-details-button {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 20px;
        font-size: 16px;
        color: white;
        background-color: #007bff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
    }

    .view-details-button:hover {
        background-color: #0056b3;
    }

    @media (max-width: 600px) {
        .view-details-button {
            padding: 8px 16px;
            font-size: 14px;
        }
    }

    .back-to-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 10px 15px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        display: none;
    }

    .back-to-top:hover {
        background-color: #0056b3;
    }


    .bg-image {
        height: 50vh;
        /* Adjust height as needed */
        background-size: cover;
        background-position: center;
        margin-bottom: 20px;
        /* Add some space between images */
    }
</style>
