@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Read More')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="page-content">
        <div class="inner-box">
            <div class="dashboard-wrapper">
                <table class="table table-responsive dashboardtable tablemyads addtb">
                    <tbody>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Title</h3>
                            </td>
                            <td>
                                <span class="adcategories">
                                    @php
                                        $title = str_replace(array('_', 'Hons'), array(' ', '(Hons)'), $courses->title);
                                    @endphp
                                    {{ $title }}
                                </span>
                            </td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Stream</h3>
                            </td>
                            <td class="">{{ $courses->category }}</td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Study Level</h3>
                            </td>
                            <td><span class="adcategories">{{ $courses->study_level }}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Requirements</h3>
                            </td>
                            <td><span class="adcategories tbdetails">{!! $courses->requirements !!}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Description</h3>
                            </td>
                            <td><span class="adcategories tbdetails">{!! $courses->description !!}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>University</h3>
                            </td>
                            <td><span class="adcategories tbdetails">{{ $courses->university }}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Course Fee</h3>
                            </td>
                            <td>
                                {{ 'LKR'.number_format($courses->cost, 2) }}
                            </td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Duration</h3>
                            </td>
                            <td>
                                {{ $courses->duration }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
