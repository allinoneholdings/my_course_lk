@extends('layouts.master')

@section('title', 'MyCourse.lk | '.$courses->institute_name.' | '.$courses->title.'')

@section('content')
@php
    use Carbon\Carbon;
@endphp
<div class="page-header" style="background: url(' {{ asset('image/banner1.jpg') }} ');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <ol class="breadcrumb">
                        <li><a href="#"></a></li>
                        <li class="current"></li>
                    </ol>
                    <h1 class="product-title">{!! $courses->category !!} Courses In Sri Lanka</h1>
                    <h5>
                        @php
                            $title = str_replace(array('_', 'Hons'), array(' ', '(Hons)'), $courses->title)
                        @endphp
                        {!! $title !!}
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="section-padding">
    <div class="container">
        <div class="product-info row">
            <div class="col-lg-9 col-md-12 col-xs-12">
                <div class="ads-details-wrapper">
                    <div id="owl-demo" class="owl-carousel owl-theme">
                        <div class="item">
                            <div class="product-img">
                                <img class="img-fluid" src="{{ asset("image/logo/$courses->logo") }}" alt="{{ $courses->title }}" style="width: 30%;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="details-box">
                    <div class="ads-details-info">
                        <h2>
                            @php
                                $title = str_replace(array('_', 'Hons'), array(' ', '(Hons)'), $courses->title)
                            @endphp
                            {!! $title !!}
                        </h2>
                        <div class="details-meta">
                            {{-- <span><a href="#"><i class="lni-alarm-clock"></i> 7 Jan, 10:10 pm</a></span> --}}
                            <span>
                                <a href="javascript:void(0)">
                                    <i class="lni-alarm-clock"></i>
                                    @php
                                        echo Carbon::parse($courses->posted_date)->format('d M H:i a');
                                    @endphp
                                </a>
                            </span>
                            <span>{{ $courses->institute_name }}</span>
                        </div>
                        <h4 class="title-small mb-3">Requirements:</h4>
                        <p class="mb-4">{!! $courses->requirements !!} <br></p> 
                        <h4 class="title-small mb-3">Description:</h4>
                        <p class="mb-4">{!! $courses->description !!}</p>
                        <p class="mb-4">Address : <span> {{ $courses->address }}</span></p>
                        <p class="mb-4">Phone : <span> {{ $courses->telephone }}</span></p>
                        <p class="mb-4">Email : <span> {{ $courses->email }}</span></p>
                        <p class="mb-4">Website : <span> <a href="{{ $courses->website }}" target="_blank">{{ $courses->website }}</a></span></p>
                        <h4 class="title-small mb-3">Available:</h4>
                        <p class="mb-4">{{ $courses->institute_name }}</p>
                    </div>
                    <div class="tag-bottom">
                        <div class="float-left">
                            <ul class="advertisement">
                                <li>
                                    <p><strong><i class="lni-folder"></i> Stream:</strong> <a href="#">{{ $courses->category_type }}</a></p>
                                </li>
                                <li>
                                    <p><strong><i class="lni-package"></i> Level:</strong> <a href="#">{{ $courses->study_level }}</a></p>
                                </li>
                            </ul>
                        </div>
                        <div class="float-right">
                            <div class="share">
                                <div class="social-link">
                                    <a class="facebook" data-toggle="tooltip" data-placement="top" title="facebook" href="#"><i class="lni-facebook-filled"></i></a>
                                    <a class="twitter" data-toggle="tooltip" data-placement="top" title="twitter" href="#"><i class="lni-twitter-filled"></i></a>
                                    <a class="linkedin" data-toggle="tooltip" data-placement="top" title="linkedin" href="#"><i class="lni-linkedin-fill"></i></a>
                                    <a class="google" data-toggle="tooltip" data-placement="top" title="google plus" href="#"><i class="lni-google-plus"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-xs-12 page-sidebar">
                <aside class="details-sidebar">
                    <div class="widget">
                        <h4 class="widget-title">Course Providing By</h4>
                        <div class="agent-inner">
                            <div class="agent-title">
                                <h5>{{ $courses->institute_name }}</h5>
                                <p>I'm interested in this course and I'd like to know more details.</p>
                                <a href="{{ route('message.create', [$courses->institute_id, $courses->course_id]) }}" class="btn btn-common fullwidth mt-4">Send Message</a>
                            </div>
                        </div>
                    </div>
                    <div class="widget">
                        <h4 class="widget-title">Advertisement</h4>
                        @foreach ($advertisement as $ads)
                            <div class="add-box">
                                <img class="img-fluid" src="{{ asset(env('OTHER_URL').'/image/advertisement/'.$ads->image) }}" alt="{{ 'MCLK/A/'.$ads->add_id }}">
                            </div>
                        @endforeach
                    </div>
                </aside>
            </div>
        </div>

    </div>
</div>
@endsection
