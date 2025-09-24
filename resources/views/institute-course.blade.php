@extends('layouts.master')

@section('title', 'MyCourse.lk | '.$institute->institute_name)

@section('content')
<div class="page-header" style="background: url(' {{ asset('image/banner1.jpg') }} ');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <ol class="breadcrumb">
                        <li><a href="#"></a></li>
                        <li class="current"></li>
                    </ol>
                    <h1 class="product-title">{{ $institute->institute_name }}</h1>
                    <h5>

                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="main-container section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-12 col-xs-12 page-content">
                <div class="adds-wrapper">
                    <div class="tab-content">
                        <div id="list-view" class="tab-pane fade active show">
                            <div class="row">
                                @foreach ($courses as $cou)
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"  style="box-shadow:0 6px 22px rgba(0,0,0,.1);margin-top: 30px;">
                                        <!-- <div class="featured-box"> -->

                                            <div class="feature-content py-3 px-3">
                                                <div class="row">
                                                    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                                    <figure class="d-flex justify-content-center align-items-center" style="height:150px; border-radius:10px; overflow:hidden; margin:0;">
                                                        <img class="img-fluid" src="{{ asset("image/logo/$cou->logo") }}" alt="{{ $cou->institute_name }}" style="max-height:100%; max-width:100%;">
                                                    </figure>
                                                    </div>
                                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                                        <div class="product">
                                                            <a href="#">{{ $cou->category_type}} > </a>
                                                            <a href="#">{{ $cou->study_level }}</a>
                                                        </div>
                                                        <h5>
                                                            <a href="ads-details.html">
                                                                @php
                                                                    $title = str_replace(array('_', 'Hons'), array(' ', '(Hons)'), $cou->title);
                                                                @endphp
                                                                {{ $title }}
                                                            </a>
                                                        </h5>
                                                        <div class="meta-tag">
                                                            <p class="dsc text-justify"><i class="lni-apartment"></i> Awarding Body: @php if($cou->university != 'N/A'){ echo $cou->university;}else{echo '-';} @endphp</p>
                                                            <p class=""><i class="lni-graduation"></i> Institute: {{ $cou->institute_name }}</p>
                                                            <span>
                                                                <a href="#"><i class="lni-tag"></i>Duration: {{ $cou->duration }}</a>
                                                            </span>
                                                            <p><i class="lni-dollar"></i> Course Fee: Rs. @php if($cou->cost != '0.00'){echo number_format($cou->cost, 2); }else{echo '-';} @endphp</p>
                                                        </div>
                                                        <div class="listing-bottom">
                                                            <hr>
                                                            <h6 class="price float-left"></h6>
                                                            <a href="{{ route('read', $cou->course_id) }}" class="btn btn-common float-right">View Details</a>
                                                        </div>
                                                    </div>
                                                </div>

                                            <!--  </div> -->
                                        </div>
                                    </div>
                                @endforeach

                                {{ $courses->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
