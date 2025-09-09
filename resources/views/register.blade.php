@extends('layouts.master')

@section('title', 'MyCourse.lk | Oauth | Register')

@section('content')
<div class="page-header" style="background: url('{{ asset('image/banner1.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <h2 class="product-title">Join Us</h2>
                        <ol class="breadcrumb">
                            <li><a href="{{ route('welcome') }}">Home /</a></li>
                            <li class="current">Register</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="register section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-12 col-xs-12">
                    <div class="register-form login-area">
                        <h3>Register</h3>
                        <form class="login-form" action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-user"></i>
                                    <input type="text" id="institute_name" class="form-control" name="institute_name" placeholder="Institute Name" autocomplete="off" value="">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $errors->first('institute_name') }}</span>
                            </div>
                            <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-map-marker"></i>
                                    <input type="text" id="address" class="form-control" name="address" autocomplete="off" placeholder="Address" value="">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $errors->first('address') }}</span>
                            </div>
                            <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-files"></i>
                                    <input type="text" id="register_number" class="form-control" name="register_number" autocomplete="off" placeholder="Register Number" value="">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $errors->first('register_number') }}</span>
                            </div>
                            <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-phone"></i>
                                    <input type="tel" id="telephone" class="form-control" name="telephone" autocomplete="off" placeholder="Telephone" value="">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $errors->first('telephone') }}</span>
                            </div>
                            <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-envelope"></i>
                                    <input type="email" id="email" class="form-control" name="email" autocomplete="off" placeholder="Email" value="">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $errors->first('email') }}</span>
                            </div>
                            <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-world"></i>
                                    <input type="url" id="website" class="form-control" name="website" autocomplete="off" placeholder="Website" value="">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $errors->first('website') }}</span>
                            </div>
                            {{-- <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-lock"></i>
                                    <input type="password" class="form-control" placeholder="Password">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $err}}</span>
                            </div>
                            <div class="form-group">
                                <div class="input-icon">
                                    <i class="lni-lock"></i>
                                    <input type="password" class="form-control" placeholder="Retype Password">
                                </div>
                                <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">Error message</span>
                            </div> --}}
                            <label class="tg-fileuploadlabel" for="tg-photogallery">
                                <span>Drop files anywhere to upload</span>
                                <span>Or</span>
                                <span class="btn btn-common">Select Files</span>
                                <span>Maximum upload file size: 1 MB</span>
                                <input id="tg-photogallery" class="tg-fileinput d-block" type="file" name="logo" id="logo" value="">
                            </label>
                            <span class="text-danger form-text" style="font-size: 12px; font-weight: 600;">{{ $errors->first('logo') }}</span>
                            <div class="form-group mb-3">
                                {{-- <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkedall">
                                    <label class="custom-control-label" for="checkedall">By registering, you accept our Terms & Conditions</label>
                                </div> --}}
                            </div>
                            <div class="text-center">
                                <button type="submit" name="submit" value="Register" class="btn btn-common log-btn">Register</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
