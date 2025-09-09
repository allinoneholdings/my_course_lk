@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Read More')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="page-content">
        <div class="inner-box">
            <div class="dashboard-box">
                <h2 class="dashbord-title">Read This Advertisement</h2>
            </div>
            <div class="dashboard-wrapper">
                <nav class="nav-table">
                    <ul>
                        <li class="active"><a href="{{ route('payment.create', $advertisement->add_id) }}">Payment Details</a></li>
                    </ul>
                </nav>
                <table class="table table-responsive dashboardtable tablemyads addtb">
                    <tbody>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Type</h3>
                            </td>
                            <td><span class="adcategories">{{ $advertisement->create_type }}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Publish Area</h3>
                            </td>
                            <td><span class="adcategories">{{ $advertisement->bublish_area }}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Image</h3>
                            </td>
                            <td class="photo">
                                @if ($advertisement->image != NULL)
                                    <img class="img-fluid ad-img" src="{{ asset(env('OTHER_URL').'public/image/advertisement/'.$advertisement->image) }}" alt="{{ 'MCLK/A/'.$advertisement->add_id }}">
                                @else
                                   -
                                @endif
                            </td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Description</h3>
                            </td>
                            <td><span class="adcategories tbdetails">{{ $advertisement->description }}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Price</h3>
                            </td>
                            <td><span class="adcategories">{{ 'LKR'.number_format($advertisement->amount, 2) }}</span></td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Publish Status</h3>
                            </td>
                            <td>
                                @if ($advertisement->add_status == 1)
                                    <span class="badge bg-warning text-white p-1">Published</span>
                                @else
                                    <span class="badge bg-light text-dark p-1">Not Published</span>
                                @endif
                            </td>
                        </tr>
                        <tr data-category="active">
                            <td data-title="Title" class="Title">
                                <h3>Payment Status</h3>
                            </td>
                            <td>
                                @if ($advertisement->pay_status == 1)
                                    <span class="badge bg-warning text-white p-1">Paid</span>
                                @else
                                    <span class="badge bg-light text-dark p-1">Not Paid</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
