@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Edit Advertisement')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="row page-content">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div class="inner-box">
                <div class="dashboard-box">
                    <h2 class="dashbord-title">Edit Advertisement</h2>
                </div>
                <div class="dashboard-wrapper">
                    @if (session('success'))
                        <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                            <strong>Note:</strong> {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('advertisement.update', $advertisement->add_id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="institute_id" value="{{ $user->institute_id }}">
                        <div class="form-group mb-3 tg-inputwithicon">
                            <label class="control-label" for="create_type">Type <span class="text-danger">*</span></label>
                            <div class="tg-selectgroup">
                                <span class="tg-radio">
                                    <input id="tg-sameuser" type="radio" name="create_type" value="Only Description" @php
                                        if ($advertisement->create_type == "Only Description") {
                                            echo 'checked';
                                        }else{
                                            echo '';
                                        }
                                    @endphp>
                                    <label for="tg-sameuser">Only Description</label>
                                </span> &nbsp;
                                <span class="tg-radio">
                                    <input id="tg-someoneelse" type="radio" name="create_type" value="Already Created" @php
                                        if ($advertisement->create_type == "Already Created") {
                                            echo 'Checked';
                                        } else {
                                            echo '';
                                        }

                                    @endphp>
                                    <label for="tg-someoneelse">Already Created</label>
                                </span>
                            </div>
                            <span class="form-text text-danger" style="font-size: 12px; font-weight:600;">{{ $errors->first('create_type') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label" for="bublish_area">Publish Area <span class="text-danger">*</span></label>
                            <div class="tg-selectgroup">
                                @php
                                    define('HOME_SLOT', 10)
                                @endphp
                                @if ($received_slot_count != HOME_SLOT)
                                <span class="tg-radio">
                                    <input id="tg-someoneelse" type="radio" name="bublish_area" value="Home page" @php
                                        if ($advertisement->bublish_area == "Home page") {
                                            echo 'checked';
                                        } else {
                                            echo '';
                                        }

                                    @endphp>
                                    <label for="tg-someoneelse">Home page(LKR: 1,000.00)</label>
                                </span>&nbsp;
                                @else

                                @endif
                                <span class="tg-radio">
                                    <input id="tg-someoneelse" type="radio" name="bublish_area" value="Interior page" @php
                                        if ($advertisement->bublish_area == "Interior page") {
                                            echo 'checked';
                                        } else {
                                            echo '';
                                        }

                                    @endphp>
                                    <label for="tg-someoneelse">Interior page(LKR: 500.00)</label>
                                </span>
                            </div>
                            <span class="form-text text-danger" style="font-size: 12px; font-weight:600;">{{ $errors->first('bublish_area') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label">Upload Image</label>
                            <label class="tg-fileuploadlabel" for="tg-photogallery">
                                <span>Drop files anywhere to upload</span>
                                <span>Or</span>
                                <span class="btn btn-common">Select Files</span>
                                <span>Maximum upload file size: 1 MB</span>
                                <input id="tg-photogallery" class="tg-fileinput" type="file" name="image" value="">
                            </label>
                        </div>
                        <div class="form-group md-3">
                            <label class="control-label">Description</label>
                            <textarea name="description" id="description" cols="30" rows="5" class="form-control">{{ $advertisement->description }}</textarea>
                        </div>
                        <button class="btn btn-common" type="submit" name="postadd" value="Post Addvertisement">Post Advertisement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
