<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-5WN20J9M54"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-5WN20J9M54');
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8049141017670999"></script>

  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="You can find here certificate courses, diplomas, HND's, bachelor's and top-up degrees, master's degrees, postgraduate degrees, and PhD courses in Sri Lanka.">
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
    <script src="{{ asset('js/jquery-min.js') }}" type="text/javascript"></script>
    <style>
        /* This ensures the quick links in the footer display as a vertical list */
        .footer-Content .widget ul.menu li {
            width: 100%;
            display: block;
            padding-bottom: 8px; /* Adds a little space between links */
        }

       
        /* --- NEW CODE (Add this) --- */
        /* For desktop screens and wider, add padding to the quick link column */
        @media (min-width: 992px) {
        .quick-link-column {
            padding-left: 125px; 
        }
        }
        /* --- END NEW CODE --- */
     </style>
    <!-- Page title -->
    <title>@yield('title')</title>
</head>
<body>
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
                <a href="{{ route('welcome') }}" class="navbar-brand">
                    <img src="{{ asset('image/logo.png') }}" alt="MyCourse.lk">
                </a>
            </div>
            <div class="collapse navbar-collapse" id="main-navbar">
                <ul class="navbar-nav mr-auto w-100 justify-content-center">
                    <li class="nav-item {{ request()->routeIs('welcome') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('welcome') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('about') }}">
                            About Us
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('pathway') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('pathway') }}">
                            Path way
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('institute') ? 'active' : '' }}">
                        <a href="{{ route('institute') }}" class="nav-link">
                            Institutes
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('faq') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('faq') }}">
                        FAQ
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('contact') }}">
                            Contact Us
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
                <a href="{{ route('welcome') }}">Home</a>
            </li>
            <li>
                <a href="{{ route('pathway') }}">Path way</a>
            </li>
            <li>
                <a href="{{ route('about') }}">About Us</a>
            </li>
            <li>
                <a href="{{ route('contact') }}">Contact Us</a>
            </li>
            <li>
                <a href="{{ route('faq') }}">FAQ</a>
            </li>
            <li>
                <div class="post-btn">
                    <a class="btn btn-common" href="{{ route('login') }}"><i class="lni-lock"></i> Log In | <i class="lni-pencil"></i> Register</a>
                </div>
            </li>
        </ul>
    </nav>

    <!--Page content -->
    @yield('content')
    <!-- End page content -->
    <!-- Footer section -->
    <footer>
    <section class="footer-Content">
        <div class="container">
            <div class="row">
                <!-- Column 1: About & Logo (No Change) -->
                <div class="col-lg-5 col-md-5 col-xs-12 col-mb-12">
                    <div class="widget">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-xs-6 col-mb-12">
                                <div class="footer-logo py-4 flogo1"><img src="{{ asset('image/logo.png') }}" alt="MyCourse.lk Logo" style="width: 200px;"></div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-xs-6 col-mb-12">
                                <div class="footer-logo">
                                  <br>
                                  <!-- <span class="text-white" style="font-size: 12px;">Powered by:</span> -->
                                  <img src="{{ asset('image/logo-white.png') }}" alt="All In One Holdings Logo" style="width: 250px;">
                              </div>
                            </div>
                        </div>

                        <div class="textwidget">
                            <p> MyCourse.lk is the first and largest course marketplace in Sri Lanka. It helps you make informed decisions about your future study....</p>
                        </div>
                    </div>
                </div>

                 <!-- Column 2: Quick Link (Moved to the end) -->
                 <div class="col-lg-4 col-md-4 col-xs-12 col-mb-12 quick-link-column">
                    <div class="widget">
                        <h3 class="block-title">Quick Link</h3>
                        <ul class="menu">
                            <li><a href="{{ route('about') }}">- About Us</a></li>
                            <li><a href="{{ route('faq') }}">- FAQ's</a></li>
                            <li><a href="{{ route('terms') }}">- Terms & Conditions</a></li>
                            <li><a href="{{ route('privacy') }}">- Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Column 3: Contact Info (Moved Here) -->
                <div class="col-lg-3 col-md-3 col-xs-12 col-mb-12>
                    <div class="widget">
                        <h3 class="block-title">Contact Info</h3>
                            <ul class="contact-footer">
                                <li>
                                    <strong><i class="lni-phone"></i></strong>
                                    <span>+94 81 212 1051</span>
                                </li>
                                <li>
                                    <strong><i class="lni-phone"></i></strong>
                                    <span>+94 77 672 2709</span>
                                </li>
                                <li>
                                    <strong><i class="lni-envelope"></i></strong><span>info@mycourse.lk</span>
                                </li>
                            </ul>

                        <ul class="mt-3 footer-social">
                            <li><a class="facebook" href="#"><i class="lni-facebook-filled"></i></a></li>
                            <li><a class="twitter" href="#"><i class="lni-twitter-filled"></i></a></li>
                            <li><a class="linkedin" href="#"><i class="lni-linkedin-fill"></i></a></li>
                            <li><a class="google-plus" href="#"><i class="lni-google-plus"></i></a></li>
                        </ul>
                    </div>
                </div>

               
                <!-- <div class="col-lg-4 col-md-4 col-xs-12 col-mb-12">
                    <div class="widget">
                        <h3 class="block-title">Quick Link</h3>
                        <ul class="menu">
                            <li><a href="{{ route('about') }}">- About Us</a></li>
                            <li><a href="{{ route('faq') }}">- FAQ's</a></li>
                            <li><a href="{{ route('terms') }}">- Terms & Conditions</a></li>
                            <li><a href="{{ route('privacy') }}">- Privacy Policy</a></li>
                        </ul>
                    </div>
                </div> -->

            </div>
        </div>
    </section>
    <div id="copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="site-info text-center">
                        <p>Copyright &copy; 2024 All rights reserved | Powered by <a target="_blank" href="https://allinoneholdings.com/">All In One Holdings (PVT) LTD</a></p>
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
    <!-- End section -->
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
</body>
</html>
