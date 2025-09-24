<div class="row">
    @php
        $hasCourses = false;
    @endphp

    @foreach($courses as $cou)
        @if ($cou->display == 0)
            @php $hasCourses = true; @endphp
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="box-shadow:0 6px 22px rgba(0,0,0,.1);margin-top: 30px;">
                <div class="feature-content py-3 px-3">
                    <div class="row">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <figure class="d-flex justify-content-center align-items-center" style="height:150px; border-radius:10px; overflow:hidden; margin:0;">
                                <img class="img-fluid" src="{{ asset("image/logo/$cou->logo") }}" alt="{{ $cou->institute_name }}" style="max-height:100%; max-width:100%;">
                            </figure>
                        </div>
                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                            <div class="product">
                                <a href="javascript:void()">{{ $cou->category_type }} > </a>
                                <a href="javascript:void()">{{ $cou->study_level }}</a>
                            </div>
                            <h5>
                                <a href="{{ route('read', $cou->course_id) }}">
                                    @php
                                        $title = str_replace(['_', 'Hons'], [' ', '(Hons)'], $cou->title);
                                    @endphp
                                    {{ $title }}
                                </a>
                            </h5>
                            <div class="meta-tag">
                                <p class="dsc text-justify"><i class="lni-apartment"></i> Awarding Body:
                                    {{ $cou->university != 'N/A' ? $cou->university : '-' }}
                                </p>
                                <p><i class="lni-graduation"></i> Institute: {{ $cou->institute_name }}</p>
                                <span>
                                    <a href="javascript:void()"><i class="lni-tag"></i>Duration: {{ $cou->duration }}</a>
                                </span>
                                <p><i class="lni-dollar"></i> Course Fee:
                                    {{ $cou->cost != '0.00' ? 'Rs. ' . number_format($cou->cost, 2) : '-' }}
                                </p>
                            </div>
                            <div class="listing-bottom">
                                <hr>
                                <a href="{{ route('read', $cou->course_id) }}" class="btn btn-common float-right">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    @unless($hasCourses)
        <div class="col-12 text-center mt-3">
            <p style="color: #555;">No courses found matching your filters.</p>
        </div>
    @endunless
</div>

<div class="pagination-bar">
    {{ $courses->links('pagination::bootstrap-5') }}
</div>
