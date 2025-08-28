@extends('layouts.template.app')
@section('content')
    <div class="p-3">
        <h2 class="text-center">{{ __('Dashboard') }}</h2>
    </div>
                   <!-- Card stats -->
                <div class="row g-3 mb-5">
                    <div class="col-md-3 col-sm-4 col-12 mx-auto">
                        <div class="card shadow border-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Student</span>
                                         <span class="h3 font-bold mb-0">{{$data['enrollmentCount']}}</span> 
                                      
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape text-secondary text-lg ">
                                            <i class="fa-solid fa-layer-group" style="font-size: 50px;"></i>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="mt-2 mb-0 text-sm">
                                    <span class=" bg-soft-success text-success me-2">
                                       30%
                                    </span>
                                    <span class="text-nowrap text-xs text-muted">Since last month</span>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 col-12 mx-auto">
                        <div class="card shadow border-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Teacher</span>
                                         <span class="h3 font-bold mb-0">{{$data['teacherCount']}}</span>
                                       
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape  text-danger text-lg ">
                                            <i class="fa-solid fa-file-circle-question" style="font-size: 50px;"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 col-12 mx-auto">
                        <div class="card shadow border-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Course</span>
                                        <span class="h3 font-bold mb-0">{{$data['courseCount']}}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape text-primary text-lg ">
                                            <i class="fa-solid fa-clipboard-list " style="font-size: 50px;"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mb-5">
                    <div class="col-md-3 col-sm-4 col-12 mx-auto">
                        <div class="card shadow border-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Request List</span>
                                        <span class="h3 font-bold mb-0">{{$data['requestCount']}}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape text-warning text-lg ">
                                            <i class="fa-solid fa-hourglass-half"  style="font-size: 50px;"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 col-12 mx-auto">
                        <div class="card shadow border-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Approved List</span>
                                        <span class="h3 font-bold mb-0">{{$data['enrollmentCount']}}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape  text-success text-lg ">
                                            <i class="fa-solid fa-clipboard-check" style="font-size: 50px;"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 col-12 mx-auto">
                        <div class="card shadow border-0">
                            <!-- <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Submitted List</span>
                                        <span class="h3 font-bold mb-0">{{$data['submittedCount']}}</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape text-primary text-lg ">
                                            <i class="fa-solid fa-person-circle-check" style="font-size: 50px;"></i>
                                        </div>
                                    </div>
                                </div>

                            </div> -->
                        </div>
                    </div>
                </div>
               
@endsection

@section('js')
    @parent
    <script src="js/chart.min.js"></script>
    <script>
        var npw_data = [1500, 700, 2300]

        $('.office canvas').each(function() {
            var ctx = document.getElementById(this.id).getContext('2d');
            var office_name = $(this).attr("_data");

            ctx.height = 200;
            var myChart = new Chart(ctx, {
                type: 'bar', //'horizontalBar',
                data: {
                    labels: ['Pending', 'Complete', 'Total'],
                    datasets: [{
                        label: office_name,
                        data: npw_data,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(255, 159, 64, 0.2)',
                            'rgba(115, 207, 137, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(115, 207, 137, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    }
                }
            });
        });
    </script>
@endsection
