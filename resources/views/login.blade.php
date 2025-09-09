@extends('layouts.master')

@section('title', 'MyCourse.lk | Oauth | Sign in')

@section('content')
<div class="page-header" style="background: url('{{ asset('image/banner1.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <h2 class="product-title">Login</h2>
                    <ol class="breadcrumb">
                        <li><a href="{{ route('welcome') }}">Home /</a></li>
                        <li class="current">Login</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>


<section class="login section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-12 col-xs-12">
                <div class="login-form login-area">
                    <h3>Login Now</h3>
                    <form role="form" class="login-form" method="post" action="{{ route('login.post') }}">
                        @csrf
                        @if (session('success'))
                            <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                                <strong>Note:</strong> {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                                <strong>Note:</strong> {{ session('error') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni-user"></i>
                                <input type="text" id="email" class="form-control" name="email" placeholder="sample@gmail.com" autocomplete="off" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="lni-lock"></i>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-lg-8">
                                    Don't have an account?<a class="Createacc" href="{{ route('register') }}">Create Account</a>
                                </div>
                                <div class="col-lg-4">
                                    <a class="forgetpassword" href="{{ route('forgot-password') }}">Forgot Password?</a>
                                </div>
                            </div>


                        </div>
                        <div class="text-center">
                            <button type="submit" name="login" value="Sign in" class="btn btn-common log-btn">Sign in</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
