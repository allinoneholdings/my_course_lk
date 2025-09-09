@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Message')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="page-content">
        <div class="inner-box">
            <div class="dashboard-box">
                <h2 class="dashbord-title">Manage Message</h2>
            </div>
            <div class="dashboard-wrapper">
                <table class="table table-responsive dashboardtable tablemyads">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Course</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Study Level</th>
                            <th>Telephone</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Mark As Read</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $x = 0;
                        @endphp
                        @foreach ($message as $mes)
                            @php
                                $x++;
                            @endphp
                            <tr data-category="active">
                                <td class="">{{ $x }}</td>
                                <td data-title="Category"><span class="adcategories">{{ $mes->title }}</span></td>
                                <td data-title="Ad Status">{{ $mes->student_name }}</td>
                                <td data-title="Price">{{ $mes->student_address }}</td>
                                <td data-title="University">{{ $mes->student_level }}</td>
                                <td data-title="Cost">{{ $mes->student_phone }}</td>
                                <td data-title="email">{{ $mes->student_email }}</td>
                                <td data-title="message">{{ $mes->message }}</td>
                                <td data-title="Action">
                                    @if ($mes->message_status == 0)
                                        <span class="badge p-1 bg-warning text-white">Read</span>
                                    @else
                                        <form action="{{ route('message.mark-as-read', $mes->message_id) }}" method="post" id="markAsRead">
                                            @csrf
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault" onchange="document.forms.markAsRead.submit();">
                                                <label class="form-check-label" for="flexSwitchCheckDefault">Mark As Read</label>
                                            </div>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
