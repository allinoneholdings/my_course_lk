@extends('layouts.master')

@section('title', 'MyCourse.lk | Forgot Password')

@section('content')
<section class="section-padding mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-12 col-xs-12">
                <div class="forgot login-area">
                    <h3>Forgot Password</h3>
                    <form role="form" class="login-form" action="{{ route('change') }}" method="POST">
                        @if (session('success'))
                            <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                                <strong>Note:</strong> {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-sm alert-danger alert-dismissible fade show" role="alert">
                                <strong>Note:</strong> {{ session('error') }}
                            </div>
                        @endif
                        @csrf
                        <div class="form-group">
                            <div class="input-icon">
                                <i class="icon lni-user"></i>
                                <input type="text" id="email" class="form-control" name="email" placeholder="Email" value="">
                            </div>
                            <span class="form-text text-danger" style="font-size: 12px;font-weight: 600;">{{ $errors->first('email') }}</span>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="forgotPassword" value="Send me my password" class="btn btn-common log-btn">Send me my Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
