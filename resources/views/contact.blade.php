@extends('layouts.master')

@section('title', 'MyCourse.lk | Contact Us')

@section('content')

<div class="page-header" style="background: url(' {{ asset('image/banner1.jpg') }} ');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <h2 class="product-title">Contact Us</h2>
                        <ol class="breadcrumb">
                            <li><a href="{{ route('welcome') }}">Home /</a></li>
                            <li class="current">Contact Us</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

<section id="google-map-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <object style="border:0; height: 450px; width: 100%;" data="https://maps.google.com/maps?width=520&amp;height=400&amp;hl=en&amp;q=Office%20one%20Kandy%20Kandy+()&amp;t=&amp;z=12&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></object>
            </div>
        </div>
    </div>
</section>


<section id="content" class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-xs-12">
                <form id="contactForm" class="contact-form" data-toggle="validator">
                    <h2 class="contact-title">Send Message Us</h2>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Name" required data-error="Please enter your name">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="email" class="form-control" id="email" placeholder="Email" required data-error="Please enter your email">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <textarea class="form-control" placeholder="Massage" rows="7" data-error="Write your message" required></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" id="submit" class="btn btn-common">Submit Now</button>
                            <div id="msgSubmit" class="h3 text-center hidden"></div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 col-md-4 col-xs-12">
                <div class="information">
                    <h3>Contact Info</h3>
                    <div class="contact-datails">
                        <ul class="list-unstyled info">
                            <li><span>Address : </span><p>3rd Floor No 349, 2/1 Katugastota Rd, Kandy 20000</p></li>
                            <li><span>Email : </span><p>info@mycourse.lk</p></li>
                            <li><span>Phone : </span><p>+94 76 857 2709</p></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
