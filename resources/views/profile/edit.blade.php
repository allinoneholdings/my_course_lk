@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Edit Profile')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="row page-content">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div class="inner-box">
                <div class="dashboard-box">
                    <h2 class="dashbord-title">Update Profile</h2>
                </div>
                <div class="dashboard-wrapper">
                    <form action="{{ route('account.update', $user->institute_id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="control-label" for="institute_name">Institute Name <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="institute_name" placeholder="Institute Name" type="text" autocomplete="off" value="{{ $institute->institute_name }}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label" for="address">Address <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="address" placeholder="Address" type="text" autocomplete="off" value="{{ $institute->address }}">
                        </div>
                        <div class="form-group mb-3">
                            <label for="register_number" class="control-label">Register Number <span class="text-danger">*</span></label>
                            <input type="text" name="register_number" id="register_number" class="form-control input-md" autocomplete="off" value="{{ $institute->register_number }}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label">Telephone <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="telephone" placeholder="Contact Number" type="text" value="{{ $institute->telephone }}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label">Email <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="email" placeholder="Your Email" type="text" value="{{ $institute->email }}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label">Website <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="website" placeholder="Your Website" type="text" value="{{ $institute->website }}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label">Institute Logo</label>
                            <label class="tg-fileuploadlabel" for="tg-photogallery">
                                <span>Drop files anywhere to upload</span>
                                <span>Or</span>
                                <span class="btn btn-common">Select Files</span>
                                <span>Maximum upload file size: 1 MB</span>
                                <input id="tg-photogallery" class="tg-fileinput" type="file" name="logo" value="">
                            </label>
                        </div>
                        <button class="btn btn-common" type="submit" name="update" value="Update Profile">Update Profile</button>
                        <a href="{{ route('reset-password', $user->account_id) }}" class="ml-3">Change Password</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
