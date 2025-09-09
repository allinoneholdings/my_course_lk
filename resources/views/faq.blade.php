@extends('layouts.master')

@section('title', 'MyCourse.lk | FAQ')

@section('content')
<div class="page-header" style="background: url(' {{ asset('image/banner1.jpg') }} ');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <h2 class="product-title">FAQ</h2>
                    <ol class="breadcrumb">
                        <li><a href="{{ route('welcome') }}">Home /</a></li>
                        <li class="current">FAQ</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="faq section-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="head-faq text-center">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                </div>

                <div class="panel-group" id="accordion">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">What is the purpose of this MyCourse.lk?</a>
                            </h4>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse show">
                            <div class="panel-body">
                                <p>MyCourse.lk was created to improve the transparency of higher education admissions. MyCourse.lk aims to provide information in a consistent and comparable manner so that users can make informed decisions about future studies.</p>
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">How can I use the website to help me find the courses I am looking for?</a>
                            </h4>
                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse">
                            <div class="panel-body">
                                <p>MyCourse.lk helps you to find information on thousands of undergraduate courses offered by world top rated universities and higher education providers in Sri Lanka. You can filter your course search by using filters such as subject stream, study level and preferred institution.</p>
                                <p>Moreover, the users who have no idea how to choose a suitable course can connect through our PATHWAY page and choose a suitable course of their choice according to his / her level of education.</p>
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Why doesn’t the website include some courses?</a>
                            </h4>
                        </div>
                        <div id="collapseThree" class="panel-collapse collapse">
                            <div class="panel-body">
                                <p>Only the institutions that are registered with MyCourse.lk and the courses offered by those institutions are listed here.</p>
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseFour">Why doesn’t the website include all Sri Lankan higher education institutions?</a>
                            </h4>
                        </div>
                        <div id="collapseFour" class="panel-collapse collapse">
                            <div class="panel-body">
                                <p>Any higher education institution can register on MyCourse.lk of their choice and post course information here.</p>
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseFive">How are the search results calculated?</a>
                            </h4>
                        </div>
                        <div id="collapseFive" class="panel-collapse collapse">
                            <div class="panel-body">
                                <p>The algorithm used to determine the search results is based on the relevance of the entered search term and then randomized. It is impartial and not based on payment.</p>
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapsesix">Who is responsible for the information on the website?</a>
                            </h4>
                        </div>
                        <div id="collapsesix" class="panel-collapse collapse">
                            <div class="panel-body">
                                <p>Course information is published directly by the higher education institutions themselves OR collected from the higher education institutional websites OR collected during the institutional registration process and published.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
