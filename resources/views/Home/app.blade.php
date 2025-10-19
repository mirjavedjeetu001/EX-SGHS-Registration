<!DOCTYPE html>
<html lang="en">
  <head>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=0">

    <!-- Google tag (gtag.js) -->
    <!--<script async src="https://www.googletagmanager.com/gtag/js?id=G-PZ1NLQ3E6K"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-PZ1NLQ3E6K');
    </script>-->

    <!-- Meta -->
    <meta name="description" content="">
    <meta name="robots" content="index,follow">
    <meta name="keywords" content="">
    <meta name="generator" content="">
    <meta name="generator" content="">
    <meta name="subject" content="">
    <meta name="copyright" content="SGHS">
    <meta name="language" content="EN">
    <meta name="Classification" content="Business">
    <meta name="author" content="#">
    <meta name="reply-to" content="#">
    <meta name="owner" content="#">
    <meta name="url" content="https://ex-students-sghs.org/">
    <meta name="identifier-URL" content="https://ex-students-sghs.org/">
    <meta name="category" content="Association">
    <meta name="coverage" content="Worldwide">
    <meta name="distribution" content="Global">

    <!-- Twitter -->
    <meta name="twitter:site" content="">
    <meta name="twitter:creator" content="">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="">
    <meta name="twitter:description" content="">
    <meta name="twitter:image" content="">

    <!-- Facebook -->
    <meta property="og:url" content="https://www.facebook.com/exstudentsghs">
    <meta property="og:title" content="EX-SGHS">
    <meta property="og:type" content="website">
    <meta property="og:description" content="">

    <meta property="og:image" content="">
    <meta property="og:image:secure_url" content="">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="fb:app_id" content="">

    <meta name="og:site_name" content="">

    <meta name="og:email" content="">
    <meta name="og:phone_number" content="">

    <meta name="og:country-name" content="BD">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="https://ex-students-sghs.org/Uploads/Banner/1704208549.png">

    <title>
        @yield('title')
    </title>

    <!-- vendor css -->
    <link href="/lib/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/lib/ionicons/css/ionicons.min.css" rel="stylesheet">
    <link href="/assets/css/skin.light.css" rel="stylesheet">

    <link href="/assets/css/endlessRiver.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="/assets/css/slick.css">
    <link rel="stylesheet" type="text/css" href="/assets/css/slick-theme.css">
    <link rel="stylesheet" type="text/css" href="/assets/css/intlTelInput.css">
    <link rel="stylesheet" type="text/css" href="/lib/select2/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="/assets/css/odometer.css" rel="stylesheet">

    <!--Datatables css-->
    <link href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" rel="stylesheet"/>
    <link href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="/assets/css/lightbox.css">
    <link rel="stylesheet" href="/assets/css/featherlight.css">
    <!-- <link rel="stylesheet" href="/assets/css/dropzone.css"> -->
    <link rel="stylesheet" href="/assets/css/cropper.css">

    <!-- DashForge CSS -->
    <link rel="stylesheet" href="/assets/css/dashforge.css?<?php echo strtotime(date('Y-m-d H:i:s')) . '' . rand(1000,9999); ?>">
    <link rel="stylesheet" href="/assets/css/dashforge.dashboard.css">

    <!-- SGHS CSS -->
    <link rel="stylesheet" href="/assets/css/apec.css?<?php echo strtotime(date('Y-m-d H:i:s')) . '' . rand(1000,9999); ?>">
    <style>
      #preloader{
        background: rgb(255, 255, 255) url(preloader.gif) no-repeat center center;
        background-size: 15%;
        height: 100vh;
        width: 100%;
        position: fixed;
        z-index: 100;
      }
    </style>
    @stack('header')
  </head>
  <body>
        <div id="preloader"></div>
    <aside class="aside aside-fixed">
        <div class="aside-header">
          <a href="https://reg.ex-students-sghs.org" title="Ex-SGHS" class="aside-logo"><img alt="SGHS Logo" style="background-color:black;" src="https://ex-students-sghs.org/Uploads/Banner/1704208367.jpg" /></a>
          <a href="" class="aside-menu-link">
            <i data-feather="menu"></i>
            <i data-feather="x"></i>
          </a>
        </div>
        <div class="aside-body">

          <ul class="nav nav-aside">

              <li class="nav-item active"><a href="https://reg.ex-students-sghs.org" class="nav-link"><span class="lang_en">Home</span></a></li>
               <li class="nav-item active"><a href="https://ex-students-sghs.org/" class="nav-link"><span class="lang_en">EX-SGHS Website</span></a></li>
              <li class="nav-item active >"><a href="https://ex-students-sghs.org/news-announcement" class="nav-link"><span class="lang_en">News/Announcements *</span></a></li>
              <!-- <li class="nav-item active"><a href="#" class="nav-link text-theme"><span class="lang_en">Membership & Subscription</span></a></li> -->
              <li class="nav-item active"><a href="#" class="nav-link"><span class="lang_en">Gallery</span></a></li>
              <li class="nav-item active"><a href="{{route('batchwise_chart')}}" class="nav-link"><span class="lang_en">Batchwise Chart</span></a></li>


              <li class="nav-label mg-t-20"></li>

              <li>
                <a href="{{route('donation_form')}}" class="btn btn-theme pd-t-5 pd-b-5 pd-l-12 pd-r-12">
                  Donation Form
                </a>
              </li>
             
              <br>
              <li>
                <a href="{{route('events')}}" class="btn btn-theme pd-t-5 pd-b-5 pd-l-12 pd-r-12">
                  EX-SGHS Events
                </a>
              </li>
               <br>
              <li>
                <a href="{{ route('data_entry')}}" class="btn btn-theme pd-t-5 pd-b-5 pd-l-12 pd-r-12">
                  Membership Form
                </a>
              </li>

              <li class="nav-label mg-t-20"></li>

              <li class="nav-item  active"><a href="https://ex-students-sghs.org/about_us" class="nav-link"><img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png" class="category-images" /> <span class="lang_en">About US</span></a></li>
              <li class="nav-item  active"><a href="https://sghss.edu.bd/" class="nav-link"><img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png" class="category-images" /> <span class="lang_en">SGHS Website</span></a></li>
              <li class="nav-item  active"><a href="{{ route('public_teacher') }}" class="nav-link"><img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png" class="category-images" /> <span class="lang_en">SGHS Teachers</span></a></li>
              <li class="nav-item  active"><a href="{{ route('public_admin') }}" class="nav-link"><img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png" class="category-images" /> <span class="lang_en">Admin List</span></a></li>
              <li class="nav-item active"><a href="{{ route('public_br') }}" class="nav-link font-weight-bold"><img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png" class="category-images" /> <span class="lang_en">BR List</span></a></li>


              <li class="nav-label mg-t-20"></li>

              <li class="nav-item  active"><a href="{{ route('member_login') }}" class="nav-link"><span class="lang_en">[ Update Your Directory Info]</span></a></li>
              <li class="nav-item  active"><a href="https://www.facebook.com/exstudentsghs" class="nav-link"><span class="lang_en">Facebook Page</span></a></li>
              <li class="nav-item active"><a href="https://ex-students-sghs.org/terms-and-condition" class="nav-link"><span class="lang_en">Terms & Conditions</span></a></li>
              <li class="nav-item  active"><a href="https://ex-students-sghs.org/contact_us" class="nav-link"><span class="lang_en">Contact Us</span></a></li>

              <li class="nav-label mg-t-20"></li>

             <!-- <li class="nav-item active"><a href="{{ route('member_login') }}" id="layout_login" class="nav-link font-weight-bold"><span class="lang_en">[ LOGIN ]</span></a></li>-->
                <!--<li class="nav-item active"><a href="https://ex-students-sghs.org/old_reg/" class="nav-link font-weight-bold"><span class="lang_en">[ OLD BR LOGIN ]</span></a></li>
                 -->

              <li class="nav-label mg-t-20"></li>


            </ul>

        </div>
      </aside>

      <div class="content ht-100v pd-0">

        <div class="content-header">
          <div class="content-middle w-auto flex-grow-1 pd-l-0 mg-r-0">
            <p class="d-none d-md-block pd-l-10"><span class="line-1 d-block mg-b-1 p-0">EX-SGHS</span><span class="line-2 d-block mg-b-1 p-0">A non-profit organisation dedicated to members, families, and SGHS</span><span class="line-3 d-block mg-0 p-0">United forever</span></p>
            <a href="https://reg.ex-students-sghs.org"><img style="background-color:black"; class="d-block d-md-none ht-30 w-auto" src="https://ex-students-sghs.org/Uploads/Banner/1704208367.jpg" /></a>
          </div>
          <nav class="nav align-items-center">
            <a href="#offCanvasHelp" class="nav-link off-canvas-menu is-overlay is-dark mg-r-10" data-toggle="tooltip" title="Quick help"><i data-feather="help-circle"></i></a>
            <a href="https://ex-students-sghs.org" class="btn btn-highlight is-overlay font-weight-bold d-flex align-items-center mg-r-10 pd-5" style="line-height:8px;" data-toggle="tooltip" title="SGHS Website">Main <br/><br/>Website</a>
            <a href="{{ route('teacher_form') }}" class="btn btn-highlight is-overlay font-weight-bold d-flex align-items-center mg-r-10 pd-5" style="line-height:8px;" data-toggle="tooltip" title="Teacher's Data Collection">Teacher's<br/><br/>Database</a>


              <!--<a href="#" class="btn btn-theme d-none is-overlay font-weight-bold d-md-flex align-items-center mg-r-10 pd-l-5 pd-r-5 pd-t-6 pd-b-6" data-toggle="tooltip" title="My Account"><i class="mg-r-5" data-feather="user-check"></i>Account</a>-->
              <!--<a href="#offMyAccount" class="btn btn-theme off-canvas-menu is-overlay font-weight-bold d-flex align-items-center mg-r-10 pd-l-5 pd-r-5 pd-t-6 pd-b-6" data-toggle="tooltip" title="Account Menu"><i data-feather="menu"></i></a>-->
            @if(session()->has('Userlog'))
              <a href="{{ route('user_dashboard') }}" id="layout_login2" class="btn btn-theme is-overlay font-weight-bold d-flex align-items-center mg-r-10 pd-l-5 pd-r-5 pd-t-6 pd-b-6" data-toggle="tooltip" title=""><i class="mg-r-5" data-feather="user"></i>Profile</a>
              <a href="{{ route('user_logout') }}" id="layout_login2" class="btn btn-theme is-overlay font-weight-bold d-flex align-items-center mg-r-10 pd-l-5 pd-r-5 pd-t-6 pd-b-6" data-toggle="tooltip" title=""><i class="mg-r-5" data-feather="user"></i>Logout</a>
            @else
              <a href="{{ route('member_login') }}" id="layout_login2" class="btn btn-theme is-overlay font-weight-bold d-flex align-items-center mg-r-10 pd-l-5 pd-r-5 pd-t-6 pd-b-6" data-toggle="tooltip" title=""><i class="mg-r-5" data-feather="user"></i>Login</a>
              @endif
          </nav>
        </div><!-- content-header -->

        <div class="content-body pd-0" style="background-color: #f7f7f7 !important">


          <div class="m-0 p-0 w-100 m-menu-root">

              <div class="nav__menu" id="nav-menu">
                  <ul class="nav__list m-0 pd-l-10 pd-r-10">
                      <li class="nav__item">
                          <a href="https://reg.ex-students-sghs.org" class="nav__link active-link">
                              <i class="nav__icon" data-feather="home"></i>
                              <span class="nav__name">Home</span>
                          </a>
                      </li>

                      <li class="nav__item">
                          <a href="{{ route('public_br') }}" class="nav__link active-link">
                              <i class="nav__icon" data-feather="percent"></i>
                              <span class="nav__name">BR List</span>
                          </a>
                      </li>


                      <li class="nav__item">
                          <a href="https://ex-students-sghs.org/" class="nav__link active-link">
                              <i class="nav__icon" data-feather="home"></i>
                              <span class="nav__name">Website</span>
                          </a>
                      </li>




                      <li class="nav__item">
                        <a href="{{ route('member_login') }}" class="nav__link active-link">
                            <i class="nav__icon" data-feather="user"></i>
                            <span class="nav__name">Login</span>
                        </a>
                      </li>


                      <li class="nav__item">
                          <a href="{{route('data_entry')}}" onclick="javascript: open_chat();" class="nav__link chat__button">
                              <img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png" class="ht-15" />
                              <span class="nav__name">Member Registration</span>
                          </a>
                      </li>
                  </ul>
              </div>

          </div>
          <div class="container">

          @yield('content')


          {{-- Footer Start --}}
          <div class="row row-xs">

            <hr class="w-100 border-secondary mg-b-25 mg-t-25">

              <div class="col-12 col-12">

                  <h4 class="mg-b-2">EX-SGHS - Ex-Students' Association of Satkhira Govt. High School</h4>
                  <p>A non-profit organisation dedicated to members, families, and SGHS.</p>

              </div>

              <hr class="w-100 border-secondary mg-b-25">

              <div class="col-md-8 col-12">

                <div class="row">

                  <div class="col-6 col-6">

                    <h5>Support</h5>
                    <ul class="ul-footer">
                      <li><a href="https://ex-students-sghs.org/contact">Contact Us</a></li>
                      <li><a href="https://ex-students-sghs.org/faq">FAQ</a></li>
                    </ul>

                  </div>
                  <div class="col-6 col-6">

                    <h5>About EX-SGHS</h5>
                    <ul class="ul-footer">
                      <li><a href="https://ex-students-sghs.org/terms--conditions">Terms & Policy</a></li>
                      <li><a href="https://ex-students-sghs.org/about_us">About Us</a></li>
                    </ul>

                  </div>

                </div>

              </div>

              <div class="col-md-4 col-12">

                <div class="w-100 d-flex justify-content-start">
                  <img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png" class="mg-r-5 wd-15 ht-15" />
                  <h3 class="tx-12 mg-b-0"><a href="tel: +8801811480222">01811480222</a></h3>
                </div>
                <h5 class="m-0 p-0 tx-12">or email <a href="mailto: exstudents.sghs@gmail.com">exstudents.sghs@gmail.com</a></h5>

              </div>

              <div class="col-12 text-center mg-t-20 mg-b-35">
                  ©&nbsp;2022-2023&nbsp;|&nbsp;SGHS&nbsp;|&nbsp;Developed by <a href="https://metasoftinfo.com/" target="_blank">Metasoft Info</a>
              </div>

            </div><!-- row -->



          <img src="https://ex-students-sghs.org/Uploads/Banner/1704208867.png" class="col-12 col-md-8 offset-md-2" />
            <!-- Footer end -->



          <!--<img src="#" class="col-12 col-md-8 offset-md-2" />-->
          <div class="ht-100 w-100 d-block d-md-none"></div>

        </div><!-- container -->
      </div>

    </div>

    <div id="offCanvasHelp" class="off-canvas off-canvas-overlay off-canvas-right right-side-overlay-div">
      <a href="#" class="close"><i data-feather="x"></i></a>

      <div class="pd-25 ht-100p tx-13">
        <h3>Need help?</h3>
        <div class="aside-right-common w-100">

          <ul class="list-group w-100">

            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Batch Representatives</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Frequently Asked Questions</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Terms & Policy</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Need Blood Donor?</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Gallery</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">About us</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Any Other Query?</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Share a problem</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <div class="d-flex align-items-center">
                <div class="flex-grow-1 tx-12 mg-b-0">
                    <p class="w-100">For Any Query</p>
                    <div class="w-100">
                        <div class="w-100 d-flex justify-content-start">
                          <img src="#" class="mg-r-10 contact-img-footer" />
                          <h5 class="mg-b-0"><a href="tel: +8801811480222">01811480222</a></h5>
                        </div>
                        <h5 class="m-0 p-0">or email <a href="mailto: reunion@ex-students-sghs.org">reunion@ex-students-sghs.org</a></h5>
                    </div>
                </div>
              </div>
            </li>
          </ul>

        </div>
      </div>
    </div><!-- off-canvas -->


    <!-- My Account Modal -->
    <div id="offMyAccount" class="off-canvas off-canvas-overlay off-canvas-right right-side-overlay-div bg-light">
      <a href="javascript: " class="close"><i data-feather="x"></i></a>

      <div class="pd-25 ht-100p tx-13">
        <h3>My Account</h3>
        <div class="aside-right-common w-100 bg-light">

          <div class="d-flex align-content-center bg-light border border-secondary border-1 rounded-10 pd-10 mg-t-10 mg-b-10">
              <div class="d-flex flex-grow-1 align-items-center">
                  <div class="w-100">
                    <h6 id="user-name" class="mb-0">
                      User name
                  </div>
              </div>
              <div class="d-flex align-items-center justify-content-center wd-50 ht-50 border border-light rounded-circle"><i data-feather="user-check"></i></div>
          </div>

          <ul class="list-group w-100">

            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Dashboard</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Directory</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">My Batch Mates</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Doctors</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Search by Blood Group</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="{{ route('public_br') }}" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">BR List</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Payment & Invoices</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Registrations</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Profile</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Change Password</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Help</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
            <li class="list-group-item">
              <a href="#" class="d-flex align-items-center">
                <i class="fas fa-plus tx-9 mr-2 text-secondary"></i>
                <p class="flex-grow-1 tx-12 mg-b-0">Sign Out</p>
                <i class="fas fa-arrow-right ml-2"></i>
              </a>
            </li>
          </ul>


          <ul class="list-group w-100 mg-t-10">
            <li class="list-group-item bg-light">
              <div class="d-flex align-items-center">
                <div class="flex-grow-1 tx-9 mg-b-0">
                    <p class="w-100">For Any Query</p>
                    <div class="w-100">
                        <div class="w-100 d-flex justify-content-start">
                          <img src="#" style="height:15px!important;" class="mg-r-10 contact-img-footer" />
                          <p class="mg-b-0"><a href="tel: +123456789">123456789</a></p>
                        </div>
                        <p class="m-0 p-0">or email <a href="mailto: sghs@gmail.com">sghs@gmail.com</a></p>
                    </div>
                </div>
              </div>
            </li>
          </ul>

        </div>
      </div>
    </div><!-- off-canvas -->


    <script src="/lib/jquery/jquery.min.js"></script>
    <script src="/lib/jqueryui/jquery-ui.min.js"></script>
    <script src="/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/lib/feather-icons/feather.min.js"></script>
    <script src="/lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/lib/select2/js/select2.min.js"></script>
    <!-- <script src="/lib/chart.js/Chart.bundle.min.js"></script>
    <script src="/lib/jquery.flot/jquery.flot.js"></script>
    <script src="/lib/jquery.flot/jquery.flot.stack.js"></script>
    <script src="/lib/jquery.flot/jquery.flot.resize.js"></script> -->

    <script src="/assets/js/slick.min.js" type="text/javascript" charset="utf-8"></script>
    <script src="/assets/js/odometer.js"></script>
    <script src="/assets/js/intlTelInput.min.js"></script>

    <script src="/assets/js/endlessRiver.js"></script>

    <!--<script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script src="/assets/js/lightbox.js"></script>

    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.plugins.min.js"></script>

    <script src="/assets/js/featherlight.js"></script>
    <!-- <script src="/assets/js/dropzone.js"></script> -->
    <script src="/assets/js/cropper.js"></script>

    <script src="/assets/js/dashforge.js"></script>
    <script src="/assets/js/dashforge.aside.js"></script>
    <script src="/assets/js/dashforge.sampledata.js"></script>

    <script src="/lib/chart.js/Chart.bundle.min.js"></script>


    <!-- append theme customizer -->
    <script src="/lib/js-cookie/js.cookie.js"></script>
    <!-- append main js file -->
    <script src="/assets/js/apec.js?<?php echo strtotime(date('Y-m-d H:i:s')) . '' . rand(1000,9999); ?>"></script>

    <script type="text/javascript">
        var loader = document.getElementById("preloader");
              window.addEventListener("load", function(){
                loader.style.display = "none";
              })

    </script>
@stack('footer')
  </body>
</html>
