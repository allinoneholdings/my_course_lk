@extends('layouts.panel-header')

@section('panel-title', 'MyCourse.lk | '.$user->institute_name.' | Manage Courses')

@section('panel-content')
<div class="col-sm-12 col-md-8 col-lg-9">
    <div class="page-content">
        <div class="inner-box">
            <div class="dashboard-box">
                <h2 class="dashbord-title">Manage Courses</h2>
            </div>
            <div class="dashboard-wrapper">
                <nav class="nav-table">
                    <ul>
                        <li class="active">
                            <a href="{{ route('course.create') }}"><i class="lni lni-plus"></i>&nbsp;New Course</a>
                        </li>
                    </ul>
                </nav>
                <table class="table table-responsive dashboardtable tablemyads">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Study Level</th>
                            <th>Title</th>
                            <th>University</th>
                            <th>Cost(LKR)</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $x = 0;
                        @endphp
                        @foreach ($courses as $cou)
                            @php
                                $x++;
                            @endphp
                            <tr data-category="active">
                                <td class="">{{ $x }}</td>
                                <td data-title="Category"><span class="adcategories">{{ $cou->category }}</span></td>
                                <td data-title="Ad Status">{{ $cou->study_level }}</td>
                                <td data-title="Price">
                                    @php
                                        $title = str_replace(array('_', 'Hons'), array(' ', '(Hons)'), $cou->title);
                                    @endphp
                                    {{ $title }}
                                </td>
                                <td data-title="University">{{ $cou->university }}</td>
                                <td data-title="Cost" class="text-right">{{ number_format($cou->cost, 2) }}</td>
                                <td data-title="Status">
                                    @if ($cou->course_status == 1)
                                        <span class="badge bg-success text-white">Active</span>
                                    @else
                                        <span class="badge bg-danger text-white">Deactive</span>
                                    @endif
                                </td>
                                <td data-title="Action">
                                    <div class="btns-actions">
                                        <a class="btn-action btn-view" href="{{ route('course.read', $cou->course_id) }}" title="Read">
                                            <i class="lni-eye"></i>
                                        </a>
                                        <a class="btn-action btn-edit" href="{{ route('course.edit', $cou->course_id) }}" title="Edit">
                                            <i class="lni-pencil"></i>
                                        </a>
                                        <a class="btn-action btn-delete remove" href="javascript:void(0)" id="{{ $cou->course_id }}" title="Delete">
                                            <i class="lni-trash"></i>
                                        </a>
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

<!-- Confirm model -->
<div class="modal" id="confirmDialog" style="z-index: 999999999999;background: #000;opacity: 0.9">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-6" style="font-size: 16px;">Confirm Delete</h1>
                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
            </div>
            <div class="modal-body">
                <p>Are you sure to delete this record? This action can't be undone. After deleting the record it does not show website.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancel" >Close</button>
                <button type="button" class="btn btn-primary" id="confirm">Yes, Delete</button>
            </div>
        </div>
    </div>
</div>
<!-- End confirm model -->

<script type="text/javascript">
    $(document).ready(function() {
        // Click delete button
        $('.remove').click(function() {
            // Get entry id after click delete button
            var id = $(this).attr('id');

            // Open confirm dialog
            $('#confirmDialog').show();

            // Path
            var url = 'delete/'+id;

            // Ajax action
            $('#confirm').click(function() {
                $.ajax({
                    type: 'GET',
                    url: url,
                    data: 'course_id='+id,
                    success: function(data){
                        alert("Records delete successfully. Record ID:"+id);
                        location.reload();
                    },
                    error: function(data){
                        alert("Recods not delete. Try again");
                        location.reload();
                    }
                });
            });

            // Close model
            $('#cancel').click(function() {
                $('#confirmDialog').hide();
            });

        });
    });
</script>
@endsection
