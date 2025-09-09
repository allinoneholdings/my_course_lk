@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name .' | Welcome to MyCourse.lk Controlpanel')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="page-content">
        <div class="inner-box">
            <div class="dashboard-box">
                <h2 class="dashbord-title">Dashboard</h2>
            </div>
            <div class="dashboard-wrapper">
                <div class="dashboard-sections">
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-4">
                            <div class="dashboardbox">
                                <div class="icon"><i class="lni-write"></i></div>
                                <div class="contentbox">
                                    <h2><a href="#">Total Courses</a></h2>
                                    <h3>
                                        @if ($total_courses > 0)
                                            {{ $total_courses }}
                                        @else
                                            0
                                        @endif
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-4">
                            <div class="dashboardbox">
                                <div class="icon"><i class="lni-add-files"></i></div>
                                <div class="contentbox">
                                    <h2><a href="#">Advertisement</a></h2>
                                    <h3>
                                        @if ($total_advertisement > 0)
                                            {{ $total_advertisement }}
                                        @else
                                            0
                                        @endif
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-4">
                            <div class="dashboardbox">
                                <div class="icon"><i class="lni-support"></i></div>
                                <div class="contentbox">
                                    <h2><a href="#">New Messages</a></h2>
                                    <h3>
                                        @if ($total_message > 0)
                                            {{ $total_message }}
                                        @else
                                            0
                                        @endif
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="dashboard-sections">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 p-0">
                            <div class="p-2 border-bottom">
                                <h5 class="h6 text-dark" style="font-weight: 800">Monthy Courses Click</h5>
                            </div>
                            <div class="w-full p-3">
                                <div class="shadow p-1">
                                    <canvas id="lineChart"></canvas>
                                    <script>
                                        const ctx = document.getElementById('lineChart');

                                        new Chart(ctx, {
                                            type: 'line',
                                            data: {
                                                labels: {!! json_encode($monthName) !!},
                                                datasets: [{
                                                    label: 'Total Clicks',
                                                    data: {!! json_encode($total_clicks) !!},
                                                    borderWidth: 2,
                                                    borderColor: 'rgba(0, 0, 0, 0.2)',
                                                    backgroundColor: 'rgba(246, 199, 9, 0.8)',
                                                    fill: false
                                                }]
                                            },
                                            options: {
                                                scales: {
                                                    y: {
                                                        beginAtZero: true
                                                    }
                                                }
                                            }
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Start chrat 2 -->
                <div class="dashboard-sections">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 p-0">
                            <div class="p-2 border-bottom">
                                <h5 class="h6 text-dark" style="font-weight: 800">Total Course View</h5>
                            </div>
                            <div class="w-full p-3">
                                <div class="shadow p-1">
                                    <canvas id="line-chart"></canvas>
                                    <script>
                                        const ctx_1 = document.getElementById('line-chart');

                                        new Chart(ctx_1, {
                                            type: 'bar',
                                            data: {
                                                labels: {!! json_encode($course) !!},
                                                datasets: [{
                                                    label: '',
                                                    data: {!! json_encode($total_view) !!},
                                                    borderWidth: 1,
                                                    borderColor: 'rgba(0, 0, 0, 0.2)',
                                                    backgroundColor: 'rgba(246, 199, 9, 0.8)',
                                                }]
                                            },
                                            options: {
                                                scales: {
                                                    y: {
                                                        beginAtZero: true
                                                    }
                                                }
                                            }
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
