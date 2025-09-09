@extends('layouts.master')

@section('title', 'MyCourse.lk | About Us')

@section('content')
<div class="page-header" style="background: url(' {{ asset('image/banner1.jpg') }} ');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <h2 class="product-title">About Us</h2>
                    <ol class="breadcrumb">
                        <li><a href="{{ route('welcome') }}">Home /</a></li>
                        <li class="current">About Us</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
<section id="about" class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-6 col-xs-12">
                <div class="about-wrapper">
                    <h2 class="intro-title">About Us</h2>
                    <p class="intro-desc">MyCourse. lk is the first and largest course marketplace in Sri Lanka. It helps you make informed decisions about your future study. MyCourse. lk provides clear, meaningful and transparent course informations, entry requirements, admission processes and informations about higher education providers across Sri Lanka.                        </p>
                    <p class="intro-desc">MyCourse.lk's aim is to improve transparency across the higher education sector. It achieves this by providing information sourced from higher education providers across Sri Lanka.</p>
                    <p class="intro-desc">With easy to compare information, MyCourse.lk empowers you to make the right decisions for your future. </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xs-12">
                <img class="img-fluid" src="{{ asset('image/about.jpg') }}" alt="">
            </div>
        </div>
    </div>
</section>

<section class="services section-padding">
    <div class="container">
        <div class="row">
        <div  class="col-12">
            <h2 class="intro-title">How do I get started? </h2>
            <p class="intro-desc py-2">Making the move into higher education can be quite daunting. With so many choices these days it's hard to know where to begin, but we are here to make it a little easier for you. </p>
         </div>   
            <div class="col-md-6 col-lg-4 col-xs-12">
                <br>
                <div class="services-item wow fadeInRight" data-wow-delay="0.2s">
                    <div class="icon">
                        <i class="lni-search"></i>
                    </div>
                    <div class="services-content">
                        <h3><a href="">Discover</a></h3>
                        <p>With thousands of undergraduate courses from institutions across Sri Lanka, there is sure to be a course just for you.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 col-xs-12">
            <br>
                <div class="services-item wow fadeInRight" data-wow-delay="0.4s">
                    <div class="icon">
                        <i class="lni-pencil-alt"></i>
                    </div>
                    <div class="services-content">
                        <h3><a href="#">Compare & Find</a></h3>
                        <p>You can make the right choice by comparing thousands of courses from different institutions.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 col-xs-12">
                <br>
                <div class="services-item wow fadeInRight" data-wow-delay="0.6s">
                    <div class="icon">
                        <i class="lni-pointer"></i>
                    </div>
                    <div class="services-content">
                        <h3><a href="#">Apply</a></h3>
                        <p>Contact your institute and begin the application process directly from our website. </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 col-xs-12">
                <div class="services-item wow fadeInRight" data-wow-delay="0.8s">
                    <div class="icon">
                        <i class="lni-mobile"></i>
                    </div>
                    <div class="services-content">
                        <h3><a href="#">Course Alert</a></h3>
                        <p>Once you registered with our course alert service, you will get latest updates of new courses.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 col-xs-12">
                <div class="services-item wow fadeInRight" data-wow-delay="1s">
                    <div class="icon">
                        <i class="lni-strikethrough"></i>
                    </div>
                    <div class="services-content">
                        <h3><a href="#">Pathway</a></h3>
                        <p>No matter what is your education level, once you reach MyCourse.lk, you can easily find which path will suit your future.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 col-xs-12">
                <div class="services-item wow fadeInRight" data-wow-delay="1.2s">
                    <div class="icon">
                        <i class="lni-exit-up"></i>
                    </div>
                    <div class="services-content">
                        <h3><a href="#">Regular Updates</a></h3>
                        <p>Each of these institute profiles manages by the institute. therefore, all courses details will regularly update.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
