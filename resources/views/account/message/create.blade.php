@extends('layouts.master')

@section('title', 'MyCourse.lk |'.$courses->institute_name.' | '.$courses->title.' | Write Message')

@section('content')
<section class="register section-padding">
    <div class="container">
        <div class="row justify-content-center py-5">
            <div class="col-lg-5 col-md-12 col-xs-12">
                <div class="register-form login-area">
                    @php
                        $title = str_replace(array('_', 'Hons'), array(' ', '(Hons)'), $courses->title);
                    @endphp
                    <h3>{{ $title }}</h3>
                    <h3 class="text-center">
                        Course Provider: {{ $courses->institute_name }} <br>
                    </h3>
                    <form class="login-form" action="{{ route('message.store') }}" method="POST">
                        @if (session('success'))
                            <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                                <strong>Note:</strong> {{ session('success') }}
                            </div>
                        @endif
                        @csrf
                        <input type="hidden" name="institute_id" value="{{ $courses->institute_id }}">
                        <input type="hidden" name="course_id" value="{{ $courses->course_id }}">
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni-user"></i>
                                <input type="text" id="student_name" class="form-control" name="student_name" placeholder="Your Name" autocomplete="off" value="">
                            </div>
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('student_name') }}</span>
                        </div>
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni-map-marker"></i>
                                <input type="text" id="student_address" class="form-control" name="student_address" placeholder="Address" autocomplete="off" value="">
                            </div>
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('student_address') }}</span>
                        </div>
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni lni-graduation"></i>
                                <input type="text" id="student_level" class="form-control" name="student_level" placeholder="Study Level" value="">
                            </div>
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('student_level') }}</span>
                        </div>
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni lni-phone"></i>
                                <input type="tel" id="student_phone" class="form-control" name="student_phone" placeholder="Your phone" autocomplete="off" value="">
                            </div>
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('student_phone') }}</span>
                        </div>
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni-envelope"></i>
                                <input type="email" id="student_email" class="form-control" name="student_email" placeholder="Your Email" autocomplete="off" value="">
                            </div>
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('student_email') }}</span>
                        </div>
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni-bubble"></i>
                                <textarea name="message" id="message" cols="30" rows="5" class="form-control"></textarea>
                            </div>
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('message') }}</span>
                        </div>
                    <div class="text-center">
                        <button type="submit" name="send" value="Send Message" class="btn btn-common">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
