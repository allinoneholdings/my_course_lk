@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Reset Password')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="row page-content">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div class="inner-box">
                <div class="dashboard-box">
                    <h2 class="dashbord-title">Reset Password</h2>
                </div>
                <div class="dashboard-wrapper">
                    @if (session('success'))
                        <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                            <strong>Note:</strong> {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('reset-password.post', $user->account_id) }}" method="post">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="control-label" for="email">Email <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="email" placeholder="Email" type="text" autocomplete="off" value="">
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('email') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="control-label" for="old_password">Old Password <span class="text-danger">*</span></label>
                            <input type="password" name="old_password" id="old_password" class="form-control input-md" placeholder="Enter Your Old Password" value="">
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('old_password') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="control-label" for="password">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control input-md" placeholder="Enter New Password" value="">
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('password') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="control-label" for="retype_password">Retype Password <span class="text-danger">*</span></label>
                            <input type="password" name="retype_password" id="retype_password" class="form-control input-md" placeholder="Retype Password" value="">
                            <span class="text-danger form-text" style="font-size: 12px;font-weight: 600">{{ $errors->first('retype_password') }}</span>
                        </div>
                        <button class="btn btn-common" type="submit" name="update" value="Reset Password">Reset Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
