@extends('layouts.master')

@section('title', "MyCourse.lk | Sri Lanka's Largest Course Market Place")

@section('content')

<!-- start searching section -->
        <div id="hero-area" style="background-image: url('{{ asset('image/hero-area (1).jpg') }}')">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-9 col-xs-12 text-center">
                        <div class="contents">
                            <h1 class="head-title">Welcome to</h1>
                            <h3 class="text-light">Sri Lanka's Largest Course Market Place</h3>
                            <div class="search-bar">
                                <div class="search-inner">
                                <form class="search-form" method="POST">
                                    @csrf
                                    <div class="form-group inputwithicon">

                                        <div class="select" style="position: relative;">
                                            <select name="category_id" id="category_id" style="padding-right: 30px;">
                                                <option value="" selected>Select Your Stream</option>
                                                @foreach ($stream as $str)
                                                    <option value="" disabled>==== {{ $str->category_type }} ====</option>
                                                    @foreach ($category as $cat)
                                                        @if ($str->category_type == $cat->category_type)
                                                            <option value="{{ $cat->category_id }}" 
                                                                {{ request('category_id') == $cat->category_id ? 'selected' : '' }}>
                                                                {{ $cat->category }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            </select>
                                            <i class="lni-menu" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none;"></i>
                                        </div>
                                    </div>
                                    <div class="form-group inputwithicon">

                                        <div class="select" style="position: relative;">
                                            <select name="study_level_id" id="study_level_id" style="padding-right: 30px;">
                                                <option value="" selected>Select Your Level</option>
                                                @foreach ($study_level as $sty)
                                                    <option value="{{ $sty->study_level_id }}" 
                                                        {{ request('study_level_id') == $sty->study_level_id ? 'selected' : '' }}>
                                                        {!! $sty->study_level !!}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <i class="lni-menu" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none;"></i>
                                        </div>

                                    </div>
                                    <div class="form-group inputwithicon">

                                        <div class="select" style="position: relative;">
                                            <select name="institute_id" id="institute_id" style="padding-right: 30px;">
                                                <option value="" selected>Select Institute</option>
                                                @foreach ($institute as $ins)
                                                    <option value="{{ $ins->institute_id }}" 
                                                        {{ request('institute_id') == $ins->institute_id ? 'selected' : '' }}>
                                                        {{ $ins->institute_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <i class="lni-menu" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none;"></i>
                                        </div>
                                    </div>
                                    <button class="btn btn-common" type="submit"><i class="lni-search"></i> Search Now</button>
                                </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- end searching section -->

        <div class="main-container section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 col-md-12 col-xs-12 page-content">
                        <div class="adds-wrapper">
                            <div class="tab-content">
                                <div id="list-view" class="tab-pane fade active show">
                                <div id="courses-container">
                                    @include('partials.courses_list', ['courses' => $courses])
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <!-- Start Advertise section -->

                <div class="col-lg-3 col-md-12 col-xs-12 page-sidebar">
                    <aside>
                        <div class="widget">
                            <h4 class="widget-title">Advertisement</h4>
                            @if (count($advertisement) > 0)
                                @foreach ($advertisement as $ads)
                                    <div class="add-box">
                                        <img class="img-fluid" src="{{ asset(env('OTHER_URL').'/image/advertisement/'.$ads->image) }}" alt="{{ 'MCLK/A/'.$ads->add_id }}">
                                    </div>
                                @endforeach
                            @else
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/img2.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/add1.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/add2.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/add3.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/add4.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/add5.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/img2.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/img2.gif') }}" alt="Advertise Here">
                                </div>
                                <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/add2.gif') }}" alt="Advertise Here">
                                </div>
                                <!-- <div class="add-box">
                                    <img class="img-fluid" src="{{ asset('image/img2.gif') }}" alt="Advertise Here">
                                </div> -->
                            @endif
                        </div>
                    </aside>
                </div>

                <!-- End Advertise section -->


            </div>
        </div>
    </div>
    <!-- End Main container -->

            <script>
            document.addEventListener("DOMContentLoaded", function () {
                const form = document.querySelector(".search-form");
                const resultsDiv = document.getElementById("courses-container");
                let currentFilters = {};

                // Form submit
                form.addEventListener("submit", function(e) {
                    e.preventDefault();
                    const formData = new FormData(form);
                    currentFilters = {};
                    formData.forEach((value, key) => {
                        currentFilters[key] = value;
                    });
                    fetchFilteredCourses(currentFilters);
                });

                // Fetch filtered courses via AJAX
                function fetchFilteredCourses(filters, page = 1) {
                    filters.page = page;
                    const formData = new FormData();
                    Object.keys(filters).forEach(key => formData.append(key, filters[key]));

                    fetch("{{ route('ajax.search') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "X-Requested-With": "XMLHttpRequest"
                        },
                        body: formData
                    })
                    .then(res => res.text())
                    .then(data => {
                        resultsDiv.innerHTML = data;
                        attachPaginationLinks();
                    });
                }

                // Attach pagination links to use AJAX
                function attachPaginationLinks() {
                    const paginationLinks = resultsDiv.querySelectorAll(".pagination a");
                    paginationLinks.forEach(link => {
                        link.addEventListener("click", function(e) {
                            e.preventDefault();
                            const url = new URL(this.href);
                            const page = url.searchParams.get("page") || 1;
                            fetchFilteredCourses(currentFilters, page);
                        });
                    });
                }

                // Attach on first load
                attachPaginationLinks();
            });
            </script>

@endsection
