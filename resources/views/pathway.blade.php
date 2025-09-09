@extends('layouts.master')

@section('title', "MyCourse.lk | Sri Lanka's Largest Course Market Place")

@section('content')

<style>
@media (max-width: 1200px) {
    .diagram-content { zoom: 0.9; }
}
@media (max-width: 992px) {
    .diagram-content { zoom: 0.8; }
}
@media (max-width: 768px) {
    .diagram-content { zoom: 0.7; }
}
@media (max-width: 668px) {
    .diagram-content { zoom: 0.6; }
}
@media (max-width: 568px) {
    .diagram-content { zoom: 0.5; }
}
@media (max-width: 468px) {
    .diagram-content { zoom: 0.4; }
}
@media (max-width: 368px) {
    .diagram-content { zoom: 0.3; }
}
@media (max-width: 268px) {
    .diagram-content { zoom: 0.2; }
}
@media (max-width: 168px) {
    .diagram-content { zoom: 0.1; }
}
</style>

<div class="container">
    <div class="row">
        <div  class="col-12"><br><br><br>
            <p class="intro-desc py-2">It is very important to understand different higher education pathways and options before you make a
                decisions. The diagram we provide below shows higher education options and pathways. Carefully look
                at where are you right now at you education journey and select the best option and see what you can
                take.
            </p>
        </div>   
    </div>
</div>

<div class="diagram-wrapper">
    <div class="diagram-content">
    <div style="width: 100%; display: flex; flex-direction: column; align-items: center; margin: 40px 0; position: relative;">
    
    {{-- Primary School --}}
    <a id="primary-school" href="{{ route('pathway.primary') }}" 
       style="display:block; text-align:center; padding:12px 24px; margin:10px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:920px;">
        Primary School
    </a>

    {{-- SVG Arrow from Primary → Junior --}}
	<svg width="60" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- vertical line touching both boxes -->
		<line x1="30" y1="0" x2="30" y2="35" stroke="#1f2937" stroke-width="4"/>
		<!-- arrow head -->
		<polygon points="15,35 45,35 30,50" fill="#1f2937"/>
	</svg>

    {{-- Junior Secondary --}}
    <a id="junior-secondary" href="{{ route('pathway.juniorSecondary') }}" 
       style="display:block; text-align:center; padding:12px 24px; margin:10px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:920px;">
        Junior Secondary School
    </a>

	{{-- Two arrows from Junior Secondary → Senior & Technical (shorter) --}}
	<svg width="820" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- Left arrow (Junior → Senior Secondary) -->
		<line x1="270" y1="0" x2="270" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="255,25 285,25 270,40" fill="#1f2937"/>

		<!-- Right arrow (Junior → Technical/Vocational) -->
		<line x1="550" y1="0" x2="550" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="535,25 565,25 550,40" fill="#1f2937"/>
	</svg>


    {{-- Senior + Technical/Vocational Row --}}
    <div style="display:flex; gap:20px; margin:10px;">
        <a href="{{ route('pathway.seniorSecondary') }}" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:450px;">
            Senior Secondary School
        </a>
        <a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:450px;">
            Technical OR Vocational Education Institutions
        </a>
    </div>
	
	{{-- Three arrows: Senior Secondary → A/L + O/L, Technical → NVQ --}}
	<svg width="980" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- Senior Secondary → GCE A-Level -->
        <line x1="130" y1="0" x2="130" y2="25" stroke="#1f2937" stroke-width="4"/>
        <polygon points="115,25 145,25 130,40" fill="#1f2937"/>

		<!-- Senior Secondary → GCE O-Level -->
		<line x1="380" y1="0" x2="380" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="365,25 395,25 380,40" fill="#1f2937"/>

		<!-- Technical → NVQ Certificate -->
		<line x1="740" y1="0" x2="740" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="725,25 755,25 740,40" fill="#1f2937"/>
	</svg>

    {{-- GCE A-Level, O-Level & NVQ --}}
<div style="display:flex; gap:20px; margin:10px;">
    <a href="{{ route('pathway.gceAlevel') }}" 
       style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:230px;">
        GCE A- Level / Foundation Programme
    </a>
    <a href="{{ route('pathway.gceAlevel') }}" 
       style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:230px;">
        GCE O - Level / Foundation Programme
    </a>
    <a href="#" 
       style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:450px;">
        NVQ Certificate
    </a>
</div>

{{-- Arrows from A/L, O/L, NVQ → Higher Education --}}
<svg width="920" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
    <!-- A-Level -->
    <!-- <line x1="115" y1="0" x2="115" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="100,25 130,25 115,40" fill="#1f2937"/> -->

    <!-- O-Level -->
    <line x1="345" y1="0" x2="345" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="330,25 360,25 345,40" fill="#1f2937"/>

    <!-- NVQ -->
    <line x1="720" y1="0" x2="720" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="705,25 735,25 720,40" fill="#1f2937"/>
</svg>

{{-- Higher Education (NEW position) --}}
<div style="display:flex; gap:20px; margin:10px;">
        <a href="{{ route('pathway.seniorSecondary') }}" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:white; color:white; font-weight:bold; text-decoration:none; width:250px;">
            Senior Secondary School
        </a>
        <a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:700px;">
           Higher Education OR Technical OR Vocational Education Institutions
        </a>
    </div>

    <svg width="920" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
    <!-- A-Level -->
    <line x1="375" y1="0" x2="375" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="360,25 390,25 375,40" fill="#1f2937"/>

    <!-- O-Level -->
    <line x1="595" y1="0" x2="595" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="580,25 610,25 595,40" fill="#1f2937"/>

    <!-- NVQ -->
    <line x1="820" y1="0" x2="820" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="805,25 835,25 820,40" fill="#1f2937"/>
    </svg>


    {{-- Diploma + Professional --}}
    <div style="display:flex; gap:20px; margin:10px;">
        <a href="{{ route('pathway.diploma') }}" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width: 200px;;  margin-right:auto; margin-left:300px;">
            Diploma / HNC
        </a>

         {{-- Arrow from Diploma → HND --}}
         <svg width="60" height="20" xmlns="http://www.w3.org/2000/svg">
            <line  x1="0" y1="15" x2="40" y2="15" stroke="#1f2937" stroke-width="4"/>
            <polygon points="40,5 60,15 40,25" fill="#1f2937"/>
        </svg>


		<a href="{{ route('pathway.diploma') }}" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width: 200px;;">
            Higher Diploma / HND
        </a>
        <a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width: 200px;; ">
            Professional Certifications
        </a>
    </div>
    <svg width="920" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
    <!-- A-Level -->
    <!-- <line x1="375" y1="0" x2="375" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="360,25 390,25 375,40" fill="#1f2937"/> -->

    <!-- O-Level -->
    <line x1="595" y1="0" x2="595" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="580,25 610,25 595,40" fill="#1f2937"/>

    <!-- NVQ -->
    <line x1="820" y1="0" x2="820" y2="25" stroke="#1f2937" stroke-width="4"/>
    <polygon points="805,25 835,25 820,40" fill="#1f2937"/>
    </svg>

	{{-- Higher Education Institute --}}
    <a href="{{ route('pathway.juniorSecondary') }}" 
       style="display:block; text-align:center; padding:12px 24px; margin:10px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:920px;">
        Higher Education Institute
    </a>

	{{-- Three arrows: Senior Secondary → A/L + O/L, Technical → NVQ --}}
	<svg width="820" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- Senior Secondary → GCE A-Level -->
		<line x1="100" y1="0" x2="100" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="85,25 115,25 100,40" fill="#1f2937"/>

		<!-- Senior Secondary → GCE O-Level -->
		<line x1="400" y1="0" x2="400" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="385,25 415,25 400,40" fill="#1f2937"/>

		<!-- Technical → NVQ Certificate -->
		<line x1="700" y1="0" x2="700" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="685,25 715,25 700,40" fill="#1f2937"/>
	</svg>

    {{-- Bachelor Degrees --}}
    <div style="display:flex; gap:20px; margin:10px;">
        <a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:300px;">
            Honours Bachelor Degree
        </a>
		<a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:300px;">
           Top-up Degree 
        </a>
        <a href="{{ route('pathway.bachelor') }}" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:300px;">
            Bachelor Degree
        </a>
    </div>

    <svg width="820" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- Senior Secondary → GCE A-Level -->
		<line x1="100" y1="0" x2="100" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="85,25 115,25 100,40" fill="#1f2937"/>

		<!-- Senior Secondary → GCE O-Level -->
		<line x1="400" y1="0" x2="400" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="385,25 415,25 400,40" fill="#1f2937"/>

		<!-- Technical → NVQ Certificate -->
		<line x1="700" y1="0" x2="700" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="685,25 715,25 700,40" fill="#1f2937"/>
	</svg>

	{{-- Higher Education Institute --}}
    <a href="{{ route('pathway.juniorSecondary') }}" 
       style="display:block; text-align:center; padding:12px 24px; margin:10px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:920px;">
        Higher Education Institute
    </a>


	{{-- Three arrows: Senior Secondary → A/L + O/L, Technical → NVQ --}}
	<svg width="820" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- Senior Secondary → GCE A-Level -->
		<line x1="100" y1="0" x2="100" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="85,25 115,25 100,40" fill="#1f2937"/>

		<!-- Senior Secondary → GCE O-Level -->
		<line x1="400" y1="0" x2="400" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="385,25 415,25 400,40" fill="#1f2937"/>

		<!-- Technical → NVQ Certificate -->
		<line x1="700" y1="0" x2="700" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="685,25 715,25 700,40" fill="#1f2937"/>
	</svg>

    {{-- Postgraduate --}}
    <div style="display:flex; gap:20px; margin:10px;">
        <a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:300px;">
            Postgraduate Diploma
        </a>
        <a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:300px;">
            Postgraduate Certificate
        </a>
		<a href="#" 
           style="display:block; text-align:center; padding:12px 24px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:300px;">
		   Masters Degree
        </a>
    </div>


	{{-- Three arrows: Senior Secondary → A/L + O/L, Technical → NVQ --}}
	<svg width="820" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- Senior Secondary → GCE A-Level -->
		<line x1="100" y1="0" x2="100" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="85,25 115,25 100,40" fill="#1f2937"/>

		<!-- Senior Secondary → GCE O-Level -->
		<line x1="400" y1="0" x2="400" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="385,25 415,25 400,40" fill="#1f2937"/>

		<!-- Technical → NVQ Certificate -->
		<line x1="700" y1="0" x2="700" y2="25" stroke="#1f2937" stroke-width="4"/>
		<polygon points="685,25 715,25 700,40" fill="#1f2937"/>
	</svg>

	{{-- Higher Education Institute --}}
    <a href="{{ route('pathway.juniorSecondary') }}" 
       style="display:block; text-align:center; padding:12px 24px; margin:10px; border-radius:8px; background:#1f2937; color:white; font-weight:bold; text-decoration:none; width:920px;">
        Higher Education Institute
    </a>

	{{-- SVG Arrow from Primary → Junior --}}
	<svg width="60" height="50" style="margin:0; display:block;" xmlns="http://www.w3.org/2000/svg">
		<!-- vertical line touching both boxes -->
		<line x1="30" y1="0" x2="30" y2="35" stroke="#1f2937" stroke-width="4"/>
		<!-- arrow head -->
		<polygon points="15,35 45,35 30,50" fill="#1f2937"/>
	</svg>

    {{-- Doctorate --}}
    <a href="{{ route('pathway.doctorate') }}" 
       style="display:block; text-align:center; padding:12px 24px; margin:10px; border-radius:8px; background:#fbbf24; color:black; font-weight:bold; text-decoration:none; width:920px;">
        Doctoral Degree
    </a>
    </div>
</div>
</div>
@endsection
