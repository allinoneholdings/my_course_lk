@extends('layouts.master')

@section('title', 'MyCourse.lk | Institutes')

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
                    <h1 class="product-title">All Institutes</h1>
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
            <div class="col-lg-12 col-md-12 col-xs-12 page-content">
                <div class="adds-wrapper">
                    <div class="tab-content">
                        <div id="list-view" class="tab-pane fade active show">
                            <div class="row">
                                @foreach ($institute as $ins)
                                    <a href="{{ route('institute-courses', $ins->institute_id) }}" class="nav-link col-xs-12 col-sm-12 col-md-3 col-lg-3 text-warning" style="box-shadow:0 6px 22px rgba(0,0,0,.1);margin-top: 30px;">
                                       <div class="w-full p-3 d-flex justify-content-center align-items-center" style="height: 150px; width:250px;">
                                            <img src="{{ asset("image/logo/$ins->logo") }}" 
                                                alt="{{ $ins->institute_name }}" 
                                                class="img-fluid" 
                                                style="max-height: 100%; max-width: 100%;">

                                        </div>
                                        <h6 class="text-center mt-3">{{ $ins->institute_name }}</h6>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
