@extends('website.layouts.app')

@section('content')

<div class="container px-5" id="announcements">
    <div class="content text-center mb-3">
            <h3>Announcements</h3>
        </div>
        <div class="text-center mb-3">
            <br>
        </div>
        <div class="text-center mb-3">
            <h3>Announcements</h3>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="row justify-content-start">

                    <div class="col-md-4 col-sm-5 text-center mb-3">
                        <img src="{{ asset('images/uni-photo.jpg') }}" alt="Categories" class="img-fluid">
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

<br>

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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

</div>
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

    /* .content{
        padding-bottom: 100px; 
    } */
</style>