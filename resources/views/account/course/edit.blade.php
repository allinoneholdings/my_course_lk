@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk |'.$user->institute_name.' | Edit Courses')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="row page-content">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div class="inner-box">
                <div class="dashboard-box">
                    <h2 class="dashbord-title">Edit Course</h2>
                </div>
                <div class="dashboard-wrapper">
                    @if (session('success'))
                        <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                            <strong>Note:</strong> {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('course.update', $courses->course_id) }}" method="post">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="control-label" for="title">Title <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="title" id="title" placeholder="Title" type="text" autocomplete="off" value="{{ $courses->title }}">
                            <input type="hidden" name="institute_id" value="{{ $user->institute_id }}">
                            <span class="form-text text-danger" style="font-size: 12px;font-wight: 600">{{ $errors->first('title') }}</span>
                        </div>
                        <div class="form-group mb-3 tg-inputwithicon">
                            <label class="control-label" for="category_id">Select Stream <span class="text-danger">*</span></label>
                            <div class="tg-select form-control">
                                <select name="category_id" id="category_id">
                                    <option value="" selected disabled>Select Categories</option>
                                    @foreach ($stream as $str)
                                        <option value="" disabled>=================== {{ $str->category_type }} =======================</option>
                                        @foreach ($category as $cat)
                                            @if ($str->category_type == $cat->category_type)
                                                <option value="{{ $cat->category_id }}" @php
                                                    if($cat->category_id == $courses->category_id){
                                                        echo 'selected';
                                                    }else{
                                                        echo '';
                                                    }
                                                @endphp>{{ $cat->category }}</option>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                            <span class="form-text text-danger" style="font-size: 12px;font-wight: 600">{{ $errors->first('category_id') }}</span>
                        </div>
                        <div class="form-group mb-3 tg-inputwithicon">
                            <label class="control-label" for="study_level_id">Study Level<span class="text-danger">*</span></label>
                            <div class="tg-select form-control">
                                <select name="study_level_id" id="study_level_id">
                                    <option value="" selected disabled>Select Study Level</option>
                                    @foreach ($study_level as $sty)
                                        <option value="{{ $sty->study_level_id }}" @php
                                            if ($sty->study_level_id == $courses->study_level_id) {
                                                echo 'selected';
                                            }else{
                                                echo '';
                                            }
                                        @endphp>{{ $sty->study_level }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="form-text text-danger" style="font-size: 12px;font-wight: 600">{{ $errors->first('study_level_id') }}</span>
                        </div>
                        <div class="form-group md-3">
                            <label class="control-label" for="requirements">Requirements <span class="text-danger">*</span></label>
                            <textarea class="form-control input-md text-editor" name="requirements" id="requirements" style="display: none">{{ $courses->requirements }}</textarea>
                            <span class="form-text text-danger" style="font-size: 12px;font-wight: 600">{{ $errors->first('requirements') }}</span>
                        </div>
                        <div class="form-group md-3">
                            <label class="control-label">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="txt-editor" style="display: none">{{ $courses->description }}</textarea>
                            <span class="form-text text-danger" style="font-size: 12px;font-wight: 600">{{ $errors->first('description') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label" for="university">University <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="university" id="university" placeholder="University" type="text" autocomplete="off" value="{{ $courses->university }}">
                            <span class="form-text text-danger" style="font-size: 12px;font-wight: 600">{{ $errors->first('university') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label" for="cost">Cost</label>
                            <input class="form-control input-md" name="cost" id="cost" placeholder="Cost" type="text" autocomplete="off" value="{{ $courses->cost }}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label" for="duration">Duration <span class="text-danger">*</span></label>
                            <input class="form-control input-md" name="duration" id="duration" placeholder="Duration" type="text" autocomplete="off" value="{{ $courses->duration }}">
                            <span class="form-text text-danger" style="font-size: 12px;font-wight: 600">{{ $errors->first('duration') }}</span>
                        </div>
                        <button class="btn btn-common" type="submit" name="sbmit" value="Update Course">Update Course</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
