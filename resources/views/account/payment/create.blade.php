@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Payment')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="page-content">
        <div class="inner-box">
            <div class="dashboard-box">
                <h2 class="dashbord-title">Payments</h2>
            </div>
            <div class="dashboard-wrapper">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-sx-12">
                        <div class="dashboardboxtitle">
                            <h2>Add Payment</h2>
                        </div>
                        <form action="{{ route('payment.store')}}" method="post" enctype="multipart/form-data">
                            @if (session('success'))
                                <div class="alert alert-sm alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Note:</strong> {{ session('success') }}
                                </div>
                            @endif
                            @csrf
                            <div class="form-group mb-3">
                                <label>Name of the Institute <sup class="text-danger">*</sup></label>
                                <input type="hidden" name="add_id" value="{{ $advertisement->add_id }}">
                                <input class="form-control" type="text" value="{{ $advertisement->institute_name }}" readonly>
                            </div>
                            <div class="form-group mb-3">
                                 <label for="method" class="">Payment Method <span class="text-danger">*</span></label>
                                 <select name="method" id="method" class="form-control">
                                    <option value="" selected disabled>~~ Payment Method ~~</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Online Payment">Online Payment</option>
                                 </select>
                                 <span class="text-danger form-text" style="font-size: 12px;font-weight: 600;">{{ $errors->first('method') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label>Upload Slip <sup class="text-danger">*</sup></label>
                                <label class="tg-fileuploadlabel" for="tg-photogallery">
                                    <span>Drop files anywhere to upload</span>
                                    <span>Or</span>
                                    <span class="btn btn-common">Select Files</span>
                                    <span>Maximum upload file size: 1 MB</span>
                                    <input id="tg-photogallery" class="tg-fileinput" type="file" name="reciept" value="">
                                </label>
                                <span class="text-danger form-text" style="font-size: 12px; font-weight: 600;">{{ $errors->first('reciept') }}</span>
                            </div>
                            <div class="card card--padding fill-bg">
                                <table class="table-total-checkout">
                                    <tbody>
                                        <tr>
                                            <th>GRAND TOTAL:</th>
                                            <td>Rs.{{ number_format($advertisement->amount, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <input type="hidden" name="pay_amount" value="{{ $advertisement->amount }}">
                                <button type="submit" name="pay" value="Add Payment" class="btn btn-common btn-full">Add Payment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
