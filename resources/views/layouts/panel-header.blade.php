<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('image/favicon.png') }}" type="image/png">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('font/line-icons.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/slicknav.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/color-switcher.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/owl.carousel.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <!-- Quilljs stylesheet -->
    <link href="//cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet" type="text/css">
    <!-- Jquery Library -->
    <script src="{{ asset('js/jquery-2.2.3.min.js') }}" type="text/javascript"></script>
    <!-- Quill js rich text editor -->
    <script src="//cdn.quilljs.com/1.3.6/quill.min.js" type="text/javascript"></script>
    <!-- Chart libraray -->
    <script src="{{ asset('js/Chart.min.js') }}" type="text/javascript"></script>
    <!-- Page title -->
    <title>@yield('panel-title')</title>
</head>
<body>
    <header id="header-wrap">
        <div class="top-bar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-md-5 col-xs-12">
                        <ul class="list-inline">
                            <li><i class="lni-envelope"></i> info@mycourse.lk</li>
                        </ul>
                    </div>
                    <div class="col-lg-5 col-md-7 col-xs-12">
                        <div class="roof-social float-right">
                            <a class="facebook" href="#"><i class="lni-facebook-filled"></i></a>
                            <a class="twitter" href="#"><i class="lni-twitter-filled"></i></a>
                            <a class="instagram" href="#"><i class="lni-instagram-filled"></i></a>
                            <a class="linkedin" href="#"><i class="lni-linkedin-fill"></i></a>
                            <a class="google" href="#"><i class="lni-google-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <nav class="navbar navbar-expand-lg bg-white fixed-top scrolling-navbar">
            <div class="container">
                <div class="navbar-header">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-navbar" aria-controls="main-navbar" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        <span class="lni-menu"></span>
                        <span class="lni-menu"></span>
                        <span class="lni-menu"></span>
                    </button>
                    <a href="{{ route('account.dashboard') }}" class="navbar-brand">
                        <img src="{{ asset('image/logo.png') }}" alt="MyCourse.lk">
                    </a>
                </div>
                <div class="collapse navbar-collapse" id="main-navbar">
                    <ul class="navbar-nav mr-auto w-100 justify-content-center">
                        <li class="nav-item active">
                            <a class="nav-link" href="{{ route('account.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('course.manage', $user->institute_id) }}">
                                Courses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('advertisement.show', $user->institute_id) }}">
                                Advertisement
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('message.show', $user->institute_id) }}">
                                Messages
                            </a>
                        </li>
                    </ul>
                    <div class="post-btn">
                        <a class="btn btn-common" href="{{ route('login') }}"><i class="lni-lock"></i> Log In | <i class="lni-pencil"></i> Register</a>
                    </div>
                </div>
            </div>
        </div>

        <ul class="mobile-menu">
            <li>
                <a href="{{ route('account.dashboard') }}">Dashboard</a>
            </li>
            <li>
                <a href="{{ route('course.manage', $user->institute_id) }}">Courses</a>
            </li>
            <li>
                <a href="{{ route('advertisement.show', $user->institute_id) }}">Advertisement</a>
            </li>
            <li>
                <a href="{{ route('message.show', $user->institute_id) }}">Messages</a>
            </li>
            <li>
                <div class="post-btn">
                    <a class="btn btn-common" href="{{ route('login') }}"><i class="lni-lock"></i> Log In | <i class="lni-pencil"></i> Register</a>
                </div>
            </li>
        </ul>
    </nav>
</header>

<!-- Panel content -->
<div class="page-header" style="background: url('{{ asset('image/banner1.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumb-wrapper">
                    <h2 class="product-title">Welcome Back! {{ $user->institute_name }}</h2>
                    <ol class="breadcrumb">
                        <li class="current">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>


<div id="content" class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-4 col-lg-3 page-sidebar">
                <aside>
                    <div class="sidebar-box">
                        <div class="user">
                            <figure>
                            <a href="#">
                                <img src="{{ isset($user) && !empty($user->logo) ? asset('image/logo/'.$user->logo) : asset('image/logo.png') }}" alt="{{ isset($user) ? $user->institute_name : 'MyCourse.lk' }}" class="h-auto rounded-0 border-0" style="width: 50%;">
                            </a>
                            </figure>
                            <div class="usercontent">
                                <h3>Hello {{ isset($user) ? $user->institute_name : 'Guest' }}!</h3>
                                <h4>{{ isset($user) ? $user->email : '' }}</h4>
                            </div>
                        </div>
                        <nav class="navdashboard">
                            <ul>
                                <li>
                                    <a class="active" href="{{ route('account.dashboard') }}">
                                        <i class="lni-dashboard"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('course.manage', $user->institute_id) }}">
                                        <i class="lni-book"></i>
                                        <span>Courses</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('advertisement.show', $user->institute_id) }}">
                                        <i class="lni-layers"></i>
                                        <span>Advertisements</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('message.show', $user->institute_id) }}">
                                        <i class="lni-envelope"></i>
                                        <span>Messages</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('account.edit', $user->institute_id) }}">
                                        <i class="lni-cog"></i>
                                        <span>Profile Settings</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('logout') }}">
                                        <i class="lni-enter"></i>
                                        <span>Logout</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </aside>
            </div>
            @yield('panel-content')
        </div>
    </div>
</div>
<!-- End panel content -->

<footer>
    <section class="footer-Content">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4 col-xs-6 col-mb-12">
                    <div class="widget">
                        <div class="row">
                                <div class="col-lg-6 col-md-6 col-xs-6 col-mb-12">
                                    <div class="footer-logo py-4 flogo1"><img src="{{ asset('image/logo.png') }}" alt="MyCourse.lk Lolgo" style="width: 200px;"></div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-xs-6 col-mb-12">
                                    <div class="footer-logo">
                                      <br>
                                      <span class="text-white" style="font-size: 12px;">Powered by:</span>
                                      <img src="{{ asset('image/logo-white.png') }}" alt="MyCourse.lk Lolgo" style="width: 100px; height: auto">
                                  </div>
                                </div>
                            </div>
                            <div class="textwidget">
                                <p>MyCourse. lk is the first and largest course marketplace in Sri Lanka. It helps you make informed decisions about your future study....</p>
                            </div>
                            <ul class="mt-3 footer-social">
                                <li><a class="facebook" href="#"><i class="lni-facebook-filled"></i></a></li>
                                <li><a class="twitter" href="#"><i class="lni-twitter-filled"></i></a></li>
                                <li><a class="linkedin" href="#"><i class="lni-linkedin-fill"></i></a></li>
                                <li><a class="google-plus" href="#"><i class="lni-google-plus"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-xs-6 col-mb-12">
                        <div class="widget">
                            <h3 class="block-title">Quick Link</h3>
                            <ul class="menu">
                                <li><a href="#">- About Us</a></li>
                                <li><a href="#">- FAQ's</a></li>
                                <li><a href="#">- Terms & Conditions</a></li>
                                <li><a href="#">- Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-xs-6 col-mb-12">
                        <div class="widget">
                            <h3 class="block-title">Contact Info</h3>
                                <ul class="contact-footer">
                                    <li>
                                        <strong><i class="lni-phone"></i></strong>
                                        <span>+94 (0) 81 212 1051</span>
                                    </li>
                                    <li>
                                        <strong><i class="lni-envelope"></i></strong><span>info@mycourse.lk</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div id="copyright">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="site-info text-center">
                                <p>Copyright &copy; 2024 All rights reserved | This Designed by <a target="_blank" href="https://allinoneholdings.com/">All In One Holdings (PVT) LTD</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>


    <a href="#" class="back-to-top">
        <i class="lni-chevron-up"></i>
    </a>
    
    <div id="preloader">
        <div class="loader" id="loader-1"></div>
    </div>

    <!-- Footer script -->
    <script src="{{ asset('js/popper.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/jquery.counterup.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/waypoints.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/wow.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/jquery.slicknav.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/main.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/form-validator.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/contact-form-script.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/summernote.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/txtEditor.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/txtEditor2.js') }}" type="text/javascript"></script>
</body>
</html>
