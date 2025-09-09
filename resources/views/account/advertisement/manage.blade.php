@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Manage Advertisement')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="page-content">
        <div class="inner-box">
            <div class="dashboard-box">
                <h2 class="dashbord-title">Manage Advertisement</h2>
            </div>
            <div class="dashboard-wrapper">
                <nav class="nav-table">
                    <ul>
                        <li class="active">
                            <a href="{{ route('advertisement.create') }}"><i class="lni lni-plus"></i>&nbsp;New Advertisement</a>
                        </li>
                    </ul>
                </nav>
                <table class="table table-responsive dashboardtable tablemyads">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Create Method</th>
                            <th>Image</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Publish Status</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $x = 0;
                        @endphp
                        @foreach ($advertisement as $ads)
                            @php
                                $x++;
                            @endphp
                            <tr data-category="active">
                                <td>{{ $x }}</td>
                                <td>{{ $ads->create_type }}</td>
                                <td class="photo">
                                    <img class="img-fluid" src="{{ asset(env('OTHER_URL').'/image/advertisement/'.$ads->image) }}" alt="{{ 'MCLK/A/'.$ads->add_id }}">
                                </td>
                                <td data-title="Title">{{ $ads->description }}</td>
                                <td data-title="Category">{{ number_format($ads->amount, 2) }}</td>
                                <td data-title="Ad Status">
                                    @if ($ads->add_status == 1)
                                        <span class="adstatus adstatusactive">Publish</span>
                                    @else
                                        <span class="badge bg-info text-white p-1">Not Publish</span>
                                    @endif
                                </td>
                                <td data-title="Price">
                                    @if ($ads->pay_status == 1)
                                        <span class="adstatus adstatusactive">Paid</span>
                                    @else
                                        <span class="badge bg-light text-dark p-1">Not Paid</span>
                                    @endif
                                </td>
                                <td data-title="Action">
                                    <div class="btns-actions">
                                        <a class="btn-action btn-view" href="{{ route('advertisement.read', $ads->add_id) }}" title="Read"><i class="lni-eye"></i></a>
                                        <a class="btn-action btn-edit" href="{{ route('advertisement.edit', $ads->add_id) }}" title="Edit"><i class="lni-pencil"></i></a>
                                        <a class="btn-action btn-delete" href="#" title="Delete"><i class="lni-trash"></i></a>
                                    </div>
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
