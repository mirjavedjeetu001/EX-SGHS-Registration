@extends('Home.app')
@section('title')
    EX-SGHS Registration System
@endsection

@section('content')
    <!-- Professional Hero Section -->
    <div class="hero-section position-relative overflow-hidden mb-5">
        <div class="hero-background position-absolute w-100 h-100" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #4a90e2 100%);"></div>
        <div class="hero-overlay position-absolute w-100 h-100" style="background: rgba(0,0,0,0.05);"></div>
        
        <div class="container position-relative">
            <div class="row align-items-center py-5">
                <div class="col-lg-8 col-md-12">
                    <div class="hero-content text-white py-4 text-center text-lg-left">
                        <div class="badge badge-light-custom mb-3 px-4 py-2 rounded-pill">
                            <i class="feather-16" data-feather="graduation-cap"></i>
                            <span class="ml-2 font-weight-bold text-primary">Registration Portal</span>
                        </div>
                        <h1 class="display-4 font-weight-bold mb-3 hero-title">
                            EX-SGHS Registration System
                        </h1>
                        <p class="lead mb-4 hero-subtitle">
                            Join our prestigious alumni network and be part of the legacy. 
                            <strong class="text-warning">Membership Registration</strong> is now open for all batches.
                        </p>
                        <div class="hero-buttons d-flex flex-column flex-lg-row gap-3 justify-content-center justify-content-lg-start">
                            <a class="btn btn-white btn-lg px-4 py-3 rounded-lg shadow-sm btn-hover-lift text-primary font-weight-bold" href="{{ route('data_entry') }}">
                                <i class="feather-16 mr-2" data-feather="user-plus"></i>
                                <span class="font-weight-bold">Member Registration</span>
                            </a>
                            <a class="btn btn-outline-white btn-lg px-4 py-3 rounded-lg btn-hover-lift" href="{{ route('events') }}">
                                <i class="feather-16 mr-2" data-feather="calendar"></i>
                                <span>View Events</span>
                            </a>
                            <a class="btn btn-success btn-lg px-4 py-3 rounded-lg shadow-sm btn-hover-lift" href="{{ route('donation_form') }}">
                                <i class="feather-16 mr-2" data-feather="heart"></i>
                                <span class="font-weight-bold">Donate Now</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 text-center">
                    <div class="hero-stats bg-white rounded-xl shadow-lg p-4 mt-4 mt-lg-0 border">
                        <div class="stats-header mb-3">
                            <h6 class="font-weight-bold text-primary mb-0">Live Statistics</h6>
                            <small class="text-muted">Updated in real-time</small>
                        </div>
                        <div class="stats-grid">
                            <div class="stat-item mb-3 p-2 p-md-3 bg-light rounded-lg">
                                <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                                    <div class="stat-icon bg-primary-light rounded-circle p-2 mr-3">
                                        <i class="feather-16 text-primary" data-feather="users"></i>
                                    </div>
                                    <div class="text-center text-md-left">
                                        <div class="stat-number h4 font-weight-bold text-primary mb-0">{{ $totalMembers ?? '0' }}</div>
                                        <div class="stat-label text-muted small">Total Members</div>
                                    </div>
                                </div>
                            </div>
                            <div class="stat-item mb-3 p-2 p-md-3 bg-light rounded-lg">
                                <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                                    <div class="stat-icon bg-success-light rounded-circle p-2 mr-3">
                                        <i class="feather-16 text-success" data-feather="calendar"></i>
                                    </div>
                                    <div class="text-center text-md-left">
                                        <div class="stat-number h4 font-weight-bold text-success mb-0">{{ $totalEvents ?? '0' }}</div>
                                        <div class="stat-label text-muted small">Total Events</div>
                                    </div>
                                </div>
                            </div>
                            <div class="stat-item p-2 p-md-3 bg-light rounded-lg">
                                <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                                    <div class="stat-icon bg-warning-light rounded-circle p-2 mr-3">
                                        <i class="feather-16 text-warning" data-feather="heart"></i>
                                    </div>
                                    <div class="text-center text-md-left">
                                        <div class="stat-number h4 font-weight-bold text-warning mb-0">{{ $totalDonations ?? '0' }}</div>
                                        <div class="stat-label text-muted small">Donations</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">

            <style>
                /* (A) FIXED WRAPPER */
                .hwrap {
                    overflow: hidden;
                    /* HIDE SCROLL BAR */
                    background: #eee;
                }

                /* (B) MOVING TICKER WRAPPER */
                .hmove {
                    display: flex;
                }

                /* (C) ITEMS - INTO A LONG HORIZONTAL ROW */
                .hitem {
                    flex-shrink: 0;
                    width: 100%;
                    box-sizing: border-box;
                    padding: 10px;
                    text-align: center;
                }

                /* (D) ANIMATION - MOVE ITEMS FROM RIGHT TO LEFT */
                /* 4 ITEMS -400%, CHANGE THIS IF YOU ADD/REMOVE ITEMS */
                @keyframes tickerh {
                    0% {
                        transform: translate3d(100%, 0, 0);
                    }

                    100% {
                        transform: translate3d(-400%, 0, 0);
                    }
                }

                .hmove {
                    animation: tickerh linear 40s infinite;
                }

                .hmove:hover {
                    animation-play-state: paused;
                }
            </style>
            <div class="hwrap d-block d-md-none">
                <!-- Mobile Announcement -->
                <div class="mobile-announcements bg-gradient-primary text-white p-3 rounded-lg mb-4">
                    <div class="announcement-slider">
                        <div class="announcement-slide text-center py-2">
                            <i class="feather-16 mr-2" data-feather="users"></i>
                            <strong>Membership Registration Open</strong> - Join our alumni network today!
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 offers-list">

                <p class="h4 mg-t-25 mg-b-0 text-theme text-center">Advertisement:</p>
                <div class="w-100 d-block p-1 m-1">


                    <div class="slider banner-slider d-none d-md-block">
                        <div><a class="p-0 m-0" href=""><img width="1040px" height="250px" src="https://ex-students-sghs.org/Uploads/Banner/1677060792.png" class="w-100 m-0 d-none" /></a></div>
                       <!-- <div><a class="p-0 m-0" href=""><img width="1040px" height="250px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/4c5480da-1d7e-4118-980a-c773de39a0681666870110.jpg" class="w-100 m-0 d-none" /></a></div>
                        <div><a class="p-0 m-0" href=""><img width="1040px" height="250px" src="http://ex-students-sghs.org/old_website/assets/uploads/media-uploader/01-web-page1669688186.jpg" class="w-100 m-0" /></a></div>
                        <div><a class="p-0 m-0" href=""><img width="1040px" height="250px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/screenshot-5-1074x2501672162594.png" class="w-100 m-0" /></a></div>
                        <div><a class="p-0 m-0" href="https://www.facebook.com/amdc.satkhira/"><img width="1040px" height="250px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/21668948477.png" class="w-100 m-0" /></a></div>
                        <div><a class="p-0 m-0" href="https://www.facebook.com/amcd.satkhira/"><img width="1040px" height="250px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/11668948477.png" class="w-100 m-0" /></a></div>-->

                    </div>

                    <div class="slider banner-slider d-block d-md-none">
                        <div><a class="p-0 m-0" href=""><img width="437px" height="101px" src="https://ex-students-sghs.org/Uploads/Banner/1677060792.png" class="w-100 m-0 d-none" /></a></div>
                        <!--<div><a class="p-0 m-0" href=""><img width="437px" height="101px" src="http://ex-students-sghs.org/old_website/assets/uploads/media-uploader/01-web-page1669688186.jpg" class="w-100 m-0" /></a></div>
                        <div><a class="p-0 m-0" href=""><img width="437px" height="101px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/screenshot-5-1-437x1011672162735.png" class="w-100 m-0" /></a></div>
                        <div><a class="p-0 m-0" href="https://www.facebook.com/amdc.satkhira/"><img width="437px" height="101px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/21668948477.png" class="w-100 m-0" /></a></div>
                        <div><a class="p-0 m-0" href="https://www.facebook.com/amcd.satkhira/"><img width="437px" height="101px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/11668948477.png" class="w-100 m-0" /></a></div>-->

                    </div>

                </div>
        <!-- Enhanced Statistics Dashboard -->
        <div class="statistics-section mb-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-lg rounded-xl overflow-hidden">
                        <div class="card-header bg-gradient-primary text-white py-4">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="stats-icon bg-white-light rounded-circle p-2 mr-3">
                                            <i class="feather-24 text-white" data-feather="bar-chart-2"></i>
                                        </div>
                                        <div>
                                            <h4 class="mb-1 font-weight-bold">Membership Statistics</h4>
                                            <p class="mb-0 text-white-75">Registration count across all batches</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="statistics-summary d-flex justify-content-md-end justify-content-center mt-3 mt-md-0">
                                        <div class="stat-item text-center mx-3">
                                            <div class="stat-number h5 font-weight-bold text-white mb-0">{{ $totalMembers ?? '0' }}</div>
                                            <small class="text-white-75">Total Members</small>
                                        </div>
                                        <div class="stat-item text-center mx-3">
                                            <div class="stat-number h5 font-weight-bold text-white mb-0">{{ $totalEvents ?? '0' }}</div>
                                            <small class="text-white-75">Events</small>
                                        </div>
                                        <div class="stat-item text-center mx-3">
                                            <div class="stat-number h5 font-weight-bold text-white mb-0">{{ $totalDonations ?? '0' }}</div>
                                            <small class="text-white-75">Donations</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <!-- Chart Filters -->
                            <div class="chart-filters p-3 p-md-4 bg-light border-bottom">
                                <div class="row align-items-center">
                                    <div class="col-md-6 col-12 mb-3 mb-md-0">
                                        <div class="filter-group text-center text-md-left">
                                            <label class="small font-weight-bold text-muted mb-2 d-block">View Options:</label>
                                            <div class="btn-group btn-group-sm w-100 w-md-auto d-flex d-md-inline-flex" role="group">
                                                <button type="button" class="btn btn-outline-primary active flex-fill flex-md-auto" data-chart-type="column">
                                                    <i class="feather-14 mr-1" data-feather="bar-chart"></i><span class="d-none d-sm-inline">Columns</span>
                                                </button>
                                                <button type="button" class="btn btn-outline-primary flex-fill flex-md-auto" data-chart-type="line">
                                                    <i class="feather-14 mr-1" data-feather="trending-up"></i><span class="d-none d-sm-inline">Line</span>
                                                </button>
                                                <button type="button" class="btn btn-outline-primary flex-fill flex-md-auto" data-chart-type="pie">
                                                    <i class="feather-14 mr-1" data-feather="pie-chart"></i><span class="d-none d-sm-inline">Pie</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="filter-group text-center text-md-left">
                                            <label class="small font-weight-bold text-muted mb-2 d-block">Batch Range:</label>
                                            <select class="form-control form-control-sm" id="batchFilter">
                                                <option value="all">All Batches</option>
                                                <option value="recent">Recent (2010-2024)</option>
                                                <option value="classic">Classic (1990-2009)</option>
                                                <option value="vintage">Vintage (1962-1989)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Enhanced Chart Container -->
                            <div class="chart-container position-relative">
                                <div class="chart-wrapper p-4">
                                    <div id="chartContainer" style="height: 400px; width: 100%;"></div>
                                </div>
                                <div class="chart-overlay position-absolute w-100 h-100 d-none" style="top: 0; left: 0; background: rgba(255,255,255,0.8); z-index: 10;">
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <div class="text-center">
                                            <div class="spinner-border text-primary mb-2" role="status"></div>
                                            <div class="text-muted">Updating chart...</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Batch Details -->
                            <div class="batch-details p-4 bg-light">
                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="font-weight-bold mb-3">Batch Breakdown:</h6>
                                        <div class="batch-grid row">
                                            @php
                                                $maxTotal = collect($result)->max('Total') ?: 1;
                                            @endphp
                                            @foreach ($result as $res)
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
                                                <div class="batch-card bg-white rounded-lg p-3 text-center border">
                                                    <div class="batch-year font-weight-bold text-primary">{{ $res->Batch }}</div>
                                                    <div class="batch-count text-muted small">{{ $res->Total }} members</div>
                                                    <div class="progress mt-2" style="height: 4px;">
                                                        <div class="progress-bar bg-primary" style="width: {{ min(100, ($res->Total / max($maxTotal, 1)) * 100) }}%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                        <!--@if ($event && $event->id > 0)
                            <div class="col-12" style="clear: both">
                                <div class="w-100 mg-b-20 mg-t-10 text-center d-block card rounded-10">

                                    <p class="h4 mg-t-25 mg-b-0 text-theme" style="text-transform: uppercase">{{ $event->title }} COUNTS</p>
                                    <p class="mg-t-0 mg-b-15">All Batch</p>
                                    <hr class="mg-0" />
                                    <div class="row p-0 m-0">
                                        <div class="ht-350 ht-lg-300 w-100 position-relative">
                                            <div id="chartContainerEvent" style="height: 300px; width: 100%;"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endif-->



        <!-- Premium Registration Fee Section -->
        <div class="registration-fee-section mb-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-lg rounded-xl overflow-hidden">
                        <div class="card-header bg-gradient-success text-white py-4">
                            <div class="d-flex align-items-center">
                                <div class="fee-icon bg-white-light rounded-circle p-2 mr-3">
                                    <i class="feather-20 text-white" data-feather="credit-card"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1 font-weight-bold">Membership Registration Fee</h4>
                                    <p class="mb-0 text-white-75">Transparent pricing for all batches</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0 py-3 px-4 font-weight-bold">Batch Range</th>
                                            <th class="border-0 py-3 px-4 text-center font-weight-bold">Registration Fee</th>
                                            <th class="border-0 py-3 px-4 text-center font-weight-bold">Benefits</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-bottom">
                                            <td class="py-3 px-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="batch-icon bg-primary-light rounded-circle p-2 mr-3">
                                                        <i class="feather-16 text-primary" data-feather="graduation-cap"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">1962 to 2024</div>
                                                        <small class="text-muted">ID Card Included</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="badge badge-success-light px-3 py-2 rounded-pill">
                                                    <strong>৳100</strong>
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <div class="benefits-list">
                                                    <span class="badge badge-primary mr-1 mb-1">ID Card</span>
                                                    <span class="badge badge-info mr-1 mb-1">Digital Profile</span>
                                                    <span class="badge badge-warning mr-1 mb-1">Event Access</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="bg-light">
                                            <td class="py-3 px-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="fee-icon bg-warning-light rounded-circle p-2 mr-3">
                                                        <i class="feather-16 text-warning" data-feather="percent"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">Payment Gateway Charge</div>
                                                        <small class="text-muted">Processing fee</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="badge badge-warning-light px-3 py-2 rounded-pill">
                                                    <strong>2.5%</strong>
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <small class="text-muted">Secure payment processing</small>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-light border-0 py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center">
                                            <i class="feather-16 text-success mr-2" data-feather="shield-check"></i>
                                            <small class="text-muted">All fees are non-refundable and non-transferable</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <a href="{{ route('data_entry') }}" class="btn btn-success btn-sm rounded-pill px-3">
                                            <i class="feather-14 mr-1" data-feather="arrow-right"></i>
                                            Register Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



                                             <!--<div class="col-12 d-block d-md-none">

                                                <div class="w-100 mg-b-20 mg-t-0 text-center d-block card rounded-10">

                                                    <h4 class="mg-t-15 mg-b-15 text-success">Polo/T-shirt Size Measurement:</h4>
                                                    <h6 class="w-100 mg-b-0 mg-t-0">*All Measurements In Inches</h6>
                                                    <hr class="mg-0" />
                                                    <div class="row pd-20 mg-l-0 mg-r-0 text-left">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                     <th class="align-middle">Size</th>
                                                                    <th class="align-middle">Chest</th>
                                                                    <th class="align-middle text-center">Length</th>
                                                                    <th class="align-middle text-center">Sleeve Length</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td class="align-middle">S</td>
                                                                    <td class="align-middle text-center">38"</td>
                                                                     <td class="align-middle text-center">26"</td>
                                                                      <td class="align-middle text-center">7.5"</td>

                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">M</td>
                                                                    <td class="align-middle text-center">40"</td>
                                                                     <td class="align-middle text-center">27"</td>
                                                                      <td class="align-middle text-center">8"</td>
                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">L</td>
                                                                    <td class="align-middle text-center">42"</td>
                                                                     <td class="align-middle text-center">28"</td>
                                                                      <td class="align-middle text-center">8"</td>
                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">XL</td>
                                                                    <td class="align-middle text-center">44"</td>
                                                                     <td class="align-middle text-center">29"</td>
                                                                      <td class="align-middle text-center">8.5"</td>
                                                                </tr>
                                                                 <tr>
                                                                 <td class="align-middle">2XL</td>
                                                                    <td class="align-middle text-center">46"</td>
                                                                     <td class="align-middle text-center">30"</td>
                                                                      <td class="align-middle text-center">9"</td>
                                                                </tr>
                                                                 <tr>
                                                                 <td class="align-middle">3XL</td>
                                                                    <td class="align-middle text-center">48"</td>
                                                                     <td class="align-middle text-center">31"</td>
                                                                      <td class="align-middle text-center">9.5"</td>
                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">4XL</td>
                                                                    <td class="align-middle text-center">52"</td>
                                                                     <td class="align-middle text-center">32"</td>
                                                                      <td class="align-middle text-center">10"</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>

                                            </div>



                                            <div class="col-12 d-none d-md-block">

                                                <div class="w-100 mg-b-20 mg-t-0 text-center d-block card rounded-10">

                                                    <h4 class="mg-t-15 mg-b-15 text-success">Polo/T-shirt Size Measurement:</h4>
                                                    <h6 class="w-100 mg-b-0 mg-t-0">*All Measurements In Inches</h6>
                                                    <hr class="mg-0" />
                                                    <div class="row pd-20 mg-l-0 mg-r-0 text-left">
                                                       <table class="table">
                                                            <thead>
                                                                <tr>
                                                                     <th class="align-middle">Size</th>
                                                                    <th class="align-middle text-center">Chest</th>
                                                                    <th class="align-middle text-center">Length</th>
                                                                    <th class="align-middle text-center">Sleeve Length</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td class="align-middle">S</td>
                                                                    <td class="align-middle text-center">38"</td>
                                                                     <td class="align-middle text-center">26"</td>
                                                                      <td class="align-middle text-center">7.5"</td>

                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">M</td>
                                                                    <td class="align-middle text-center">40"</td>
                                                                     <td class="align-middle text-center">27"</td>
                                                                      <td class="align-middle text-center">8"</td>
                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">L</td>
                                                                    <td class="align-middle text-center">42"</td>
                                                                     <td class="align-middle text-center">28"</td>
                                                                      <td class="align-middle text-center">8"</td>
                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">XL</td>
                                                                    <td class="align-middle text-center">44"</td>
                                                                     <td class="align-middle text-center">29"</td>
                                                                      <td class="align-middle text-center">8.5"</td>
                                                                </tr>
                                                                 <tr>
                                                                 <td class="align-middle">2XL</td>
                                                                    <td class="align-middle text-center">46"</td>
                                                                     <td class="align-middle text-center">30"</td>
                                                                      <td class="align-middle text-center">9"</td>
                                                                </tr>
                                                                 <tr>
                                                                 <td class="align-middle">3XL</td>
                                                                    <td class="align-middle text-center">48"</td>
                                                                     <td class="align-middle text-center">31"</td>
                                                                      <td class="align-middle text-center">9.5"</td>
                                                                </tr>
                                                                <tr>
                                                                 <td class="align-middle">4XL</td>
                                                                    <td class="align-middle text-center">52"</td>
                                                                     <td class="align-middle text-center">32"</td>
                                                                      <td class="align-middle text-center">10"</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>

                                            </div>
-->

                                            


                        <div class="col-12">

                            <div class="w-100 mg-b-20 mg-t-0 text-center d-block card rounded-10">

                                <h4 class="mg-t-15 mg-b-15 text-success">Important Notes</h4>
                                <hr class="mg-0" />
                                <div class="row pd-20 text-left mg-l-0 mg-r-0 text-left">
                                    <ul class="w-100 pd-l-20 general-list">
                                        <li>Registration fees are non-refundable and non-transferable</li>
                                    </ul>


                                    </p>
                                </div>

                            </div>

                        </div>


                    </div>

        <!-- Premium Information Grid -->
        <div class="info-grid-section mb-5">
            <div class="row">
                <!-- Payment Methods -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm rounded-xl h-100">
                        <div class="card-body p-4">
                            <div class="info-header mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="info-icon bg-primary-light rounded-circle p-2 mr-3">
                                        <i class="feather-20 text-primary" data-feather="credit-card"></i>
                                    </div>
                                    <h5 class="font-weight-bold mb-0">Payment Methods</h5>
                                </div>
                            </div>
                            <div class="info-content">
                                <div class="feature-item d-flex align-items-start mb-3">
                                    <i class="feather-16 text-success mr-2 mt-1" data-feather="check-circle"></i>
                                    <span>Membership registration and donation purpose</span>
                                </div>
                                <div class="feature-item d-flex align-items-start mb-3">
                                    <i class="feather-16 text-success mr-2 mt-1" data-feather="check-circle"></i>
                                    <span>Secure online payment gateway</span>
                                </div>
                                <div class="payment-logos mt-3">
                                    <div class="d-flex flex-wrap">
                                        <span class="badge badge-primary mr-1 mb-1">bKash</span>
                                        <span class="badge badge-success mr-1 mb-1">Nagad</span>
                                        <span class="badge badge-warning mr-1 mb-1">Rocket</span>
                                        <span class="badge badge-info mr-1 mb-1">VISA</span>
                                        <span class="badge badge-secondary mr-1 mb-1">MasterCard</span>
                                        <span class="badge badge-dark mr-1 mb-1">AMEX</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registration Process -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm rounded-xl h-100">
                        <div class="card-body p-4">
                            <div class="info-header mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="info-icon bg-success-light rounded-circle p-2 mr-3">
                                        <i class="feather-20 text-success" data-feather="user-plus"></i>
                                    </div>
                                    <h5 class="font-weight-bold mb-0">Registration Process</h5>
                                </div>
                            </div>
                            <div class="info-content">
                                <div class="process-step d-flex align-items-start mb-3">
                                    <div class="step-number bg-primary text-white rounded-circle text-center mr-3" style="width: 24px; height: 24px; line-height: 20px; font-size: 12px;">1</div>
                                    <div>
                                        <div class="font-weight-bold">Online Registration</div>
                                        <small class="text-muted">Click 'REGISTER' for instant registration</small>
                                    </div>
                                </div>
                                <div class="process-step d-flex align-items-start mb-3">
                                    <div class="step-number bg-secondary text-white rounded-circle text-center mr-3" style="width: 24px; height: 24px; line-height: 20px; font-size: 12px;">2</div>
                                    <div>
                                        <div class="font-weight-bold">Offline Option</div>
                                        <small class="text-muted">Contact EX-SGHS office directly</small>
                                    </div>
                                </div>
                                <div class="process-step d-flex align-items-start">
                                    <div class="step-number bg-info text-white rounded-circle text-center mr-3" style="width: 24px; height: 24px; line-height: 20px; font-size: 12px;">3</div>
                                    <div>
                                        <div class="font-weight-bold">Support</div>
                                        <small class="text-muted">Contact your batch representative for queries</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="card border-0 shadow-sm rounded-xl h-100">
                        <div class="card-body p-4">
                            <div class="info-header mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="info-icon bg-warning-light rounded-circle p-2 mr-3">
                                        <i class="feather-20 text-warning" data-feather="alert-circle"></i>
                                    </div>
                                    <h5 class="font-weight-bold mb-0">Important Notes</h5>
                                </div>
                            </div>
                            <div class="info-content">
                                <div class="alert alert-warning-light border-warning rounded-lg">
                                    <div class="d-flex align-items-start">
                                        <i class="feather-16 text-warning mr-2 mt-1" data-feather="shield"></i>
                                        <div>
                                            <div class="font-weight-bold mb-1">Non-Refundable Policy</div>
                                            <small>Registration fees are non-refundable and non-transferable</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="support-info p-3 bg-light rounded-lg">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="feather-16 text-primary mr-2" data-feather="help-circle"></i>
                                        <strong>Need Support?</strong>
                                    </div>
                                    <small class="text-muted">For any issues, contact your Batch Representative first, then EX-SGHS office</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


                </div>

            </div>
        </div>
        <!--<div class="container d-none d-md-block">
            <h4 style="text-align:center;border-bottom:solid 1px #eee">System Sponsors</h4>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div id="Carousel" class="carousel slide">

                        <ol class="carousel-indicators">
                            <li data-target="#Carousel" data-slide-to="0" class="active"></li>
                            <li data-target="#Carousel" data-slide-to="1"></li>
                            <li data-target="#Carousel" data-slide-to="2"></li>
                        </ol>


                        <div class="carousel-inner">

                            <div class="item active">
                                <div class="row">
                                    <div class="col-md-2 col-xs-4"><a href="#" class="thumbnail"><img width="70px" height="70px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-lake-view-01667065257.png" alt="Image"></a></div>
                                    <div class="col-md-2 col-xs-4"><a href="#" class="thumbnail"><img width="70px" height="70px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/7ba1435a-fc91-4e48-b36c-66d2f88e6e761667065410.jpg" alt="Image"></a></div>
                                    <div class="col-md-2 col-xs-4"><a href="#" class="thumbnail"><img width="70px" height="70px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/screenshot-61672163356.png" alt="Image"></a></div>
                                    <div class="col-md-2 col-xs-4"><a href="#" class="thumbnail"><img width="70px" height="70px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/2-20221120-184526-00011669005484.png" alt="Image"></a></div>
                                    <div class="col-md-2 col-xs-4"><a href="#" class="thumbnail"><img width="70px" height="70px" src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/1-20221120-184526-00001669005486.png" alt="Image"></a></div>
                                    <div class="col-md-2 col-xs-4"><a href="#" class="thumbnail"><img width="70px" height="70px"src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/308615398-850229229314696-8143350439015083360-n1665238236.jpg" alt="Image"></a></div>
                                </div>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
-->





        <script type="text/javascript">
            let currentChart = null;
            let chartData = [
                @foreach ($result as $res)
                    {
                        label: "{{ $res->Batch }}",
                        y: {{ $res->Total }},
                        batch: {{ $res->Batch }}
                    },
                @endforeach
            ];

            window.onload = function() {
                // Initialize Chart
                renderChart('column', chartData);

                // Initialize Feather Icons
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }

                // Initialize batch card animations
                initializeBatchCards();

                // Chart Type Buttons
                document.querySelectorAll('[data-chart-type]').forEach(button => {
                    button.addEventListener('click', function() {
                        const chartType = this.getAttribute('data-chart-type');
                        
                        // Update active button
                        document.querySelectorAll('[data-chart-type]').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        
                        // Show loading
                        showChartLoading();
                        
                        // Update chart after delay for smooth transition
                        setTimeout(() => {
                            renderChart(chartType, getFilteredData());
                            hideChartLoading();
                        }, 300);
                    });
                });

                // Batch Filter
                const batchFilterElement = document.getElementById('batchFilter');
                if (batchFilterElement) {
                    batchFilterElement.addEventListener('change', function() {
                        const filterValue = this.value;
                        const activeChartType = document.querySelector('[data-chart-type].active').getAttribute('data-chart-type');
                        
                        showChartLoading();
                        
                        setTimeout(() => {
                            renderChart(activeChartType, getFilteredData());
                            hideChartLoading();
                        }, 300);
                    });
                } else {
                    console.error('Batch filter element not found');
                }

                // Add smooth scrolling for anchor links
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function (e) {
                        e.preventDefault();
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    });
                });

                // Enhance announcement ticker
                const tickerItems = document.querySelectorAll('.ticker-item');
                if (tickerItems.length > 1) {
                    let currentIndex = 0;
                    setInterval(() => {
                        tickerItems[currentIndex].classList.remove('active');
                        currentIndex = (currentIndex + 1) % tickerItems.length;
                        tickerItems[currentIndex].classList.add('active');
                    }, 5000);
                }
            }

            function renderChart(type, data) {
                if (currentChart) {
                    currentChart.destroy();
                }

                const chartConfig = {
                    theme: "light2",
                    backgroundColor: "transparent",
                    title: { text: "" },
                    animationEnabled: true,
                    animationDuration: 1000,
                    axisX: {
                        labelFontFamily: "Inter, sans-serif",
                        labelFontSize: 11,
                        gridThickness: 0,
                        labelAngle: type === 'column' ? -45 : 0
                    },
                    axisY: {
                        labelFontFamily: "Inter, sans-serif",
                        labelFontSize: 11,
                        gridThickness: 1,
                        gridColor: "#f1f3f4"
                    },
                    toolTip: {
                        fontFamily: "Inter, sans-serif",
                        fontSize: 12,
                        cornerRadius: 4
                    },
                    data: [{
                        type: type,
                        color: type === 'pie' ? null : "#4a90e2",
                        dataPoints: data
                    }]
                };

                // Pie chart specific configuration
                if (type === 'pie') {
                    chartConfig.data[0].showInLegend = true;
                    chartConfig.data[0].legendText = "{label}";
                    chartConfig.data[0].indexLabel = "{y}";
                    chartConfig.legend = {
                        fontSize: 11,
                        fontFamily: "Inter, sans-serif"
                    };
                }

                currentChart = new CanvasJS.Chart("chartContainer", chartConfig);
                currentChart.render();
            }

            function getFilteredData() {
                const filter = document.getElementById('batchFilter').value;
                let filteredData = [...chartData];

                switch(filter) {
                    case 'recent':
                        filteredData = chartData.filter(item => parseInt(item.batch) >= 2010);
                        break;
                    case 'classic':
                        filteredData = chartData.filter(item => parseInt(item.batch) >= 1990 && parseInt(item.batch) < 2010);
                        break;
                    case 'vintage':
                        filteredData = chartData.filter(item => parseInt(item.batch) < 1990);
                        break;
                    default:
                        filteredData = chartData;
                }

                // Also update batch breakdown visibility
                updateBatchBreakdown(filter);
                
                return filteredData;
            }

            function updateBatchBreakdown(filter) {
                const batchCards = document.querySelectorAll('.batch-card');
                batchCards.forEach(card => {
                    const batchYear = parseInt(card.querySelector('.batch-year').textContent);
                    let shouldShow = true;
                    
                    switch(filter) {
                        case 'recent':
                            shouldShow = batchYear >= 2010;
                            break;
                        case 'classic':
                            shouldShow = batchYear >= 1990 && batchYear < 2010;
                            break;
                        case 'vintage':
                            shouldShow = batchYear < 1990;
                            break;
                        default:
                            shouldShow = true;
                    }
                    
                    const parentCol = card.closest('.col-lg-2, .col-md-3, .col-sm-4, .col-6');
                    if (parentCol) {
                        if (shouldShow) {
                            parentCol.style.display = 'block';
                            setTimeout(() => {
                                parentCol.style.opacity = '1';
                                parentCol.style.transform = 'translateY(0)';
                            }, 50);
                        } else {
                            parentCol.style.opacity = '0';
                            parentCol.style.transform = 'translateY(-10px)';
                            setTimeout(() => {
                                parentCol.style.display = 'none';
                            }, 300);
                        }
                    }
                });
            }

            function showChartLoading() {
                document.querySelector('.chart-overlay').classList.remove('d-none');
            }

            function hideChartLoading() {
                document.querySelector('.chart-overlay').classList.add('d-none');
            }

            function initializeBatchCards() {
                const batchCards = document.querySelectorAll('.batch-card');
                batchCards.forEach((card, index) => {
                    const parentCol = card.closest('.col-lg-2, .col-md-3, .col-sm-4, .col-6');
                    if (parentCol) {
                        parentCol.style.transition = 'all 0.3s ease';
                        parentCol.style.opacity = '1';
                        parentCol.style.transform = 'translateY(0)';
                        
                        // Add staggered animation on load
                        setTimeout(() => {
                            card.style.animation = `fadeInUp 0.6s ease forwards ${index * 0.1}s`;
                        }, 100);
                    }
                });
            }
        </script>
        
        <style>
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>
        
        <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
    @endsection
