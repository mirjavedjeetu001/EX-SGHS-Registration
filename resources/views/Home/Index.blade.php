@extends('Home.app')
@section('title')
    EX-SGHS Registration System
@endsection
@section('content')
    <div class="container">

        <div class="row row-xs mg-b-25">

            <div class="package-buttons w-100 pd-l-10 pd-r-10 pd-b-15 pd-t-15 bg-light border-bottom">
                <div class="d-flex w-100 align-items-center">

                    <div class="flex-grow-1">
                        <div class="w-100 tx-11 font-weight-bold mg-b- mg-t-0 text-primary">Registration System of SGHS</div>
                        <div><strong>Sign up Now</strong></div>
                    </div>
                     <a class="btn btn-md btn-danger mg-l-20" href="{{ route('events') }}">Events</a>
                    <a class="btn btn-md btn-primary mg-l-20" href="{{ route('data_entry') }}">Member Registration</a>
                     <a class="btn btn-lg btn-success mg-l-20" href="{{ route('donation_form') }}">EX-SGHS Donation</a>
                </div>
            </div>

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
                <div class="hmove">
                    <div class="hitem">Ex SGHS ৬০ বছর পূর্তি "হীরক জয়ন্তী" এর উদযাপনে নিবন্ধন প্রক্রিয়া চলছে...।। </div>
                    <div class="hitem">রেজিস্ট্রেশন এর শেষ সময় ৩১ ডিসেম্বর, ২০২২</div>
                    <div class="hitem">Facing any issues for Registration Please Contact : 01811480222 or 01713462826</div>
                    <div class="hitem">আপনি https://ex-students-sghs.org ওয়েবসাইট এর Login অপশন দিয়ে আপনার প্যানেল এ লগইন করে আপনি আপনার তথ্য দেখতে এবং পরিবর্তন করতে পারবেন।</div>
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
                <div class="row row-xs mg-b-25 mg-t-0">

                    <div class="w-100 d-block">
                        <div class="d-flex col-12 justify-content-center align-items-center mg-b-30 pd-15">
                            <div class="flex-grow-1 text-center">
                                <h3 class="w-100 mg-b-0 mg-t-10 text-primary">EX-SGHS Registration System</h3>
                                <h6 class="w-100 mg-b-0 mg-t-0"><strong>Membership Registration Open Now</strong></h6><br>
                                <!--  <h4 class="w-100 mg-b-0 mg-t-0"><strong class="text-danger font-weight-bold">Diamond Jubilee Countdown: </strong><p id="demo" style="font-size:30px"></p></h4>-->
                                <!--<h4 class="w-100 mg-b-0 mg-t-0"><strong class="text-danger font-weight-bold">REGISTRATION CLOSED AFTER: </strong><p id="demo" style="font-size:30px"></p></h4>-->
                            </div>
                        </div>
                    </div>

                    <script>
                        // Set the date we're counting down to
                        var countDownDate = new Date("Feb 17, 2023 8:00:00").getTime();

                        // Update the count down every 1 second
                        var countdownfunction = setInterval(function() {

                            // Get todays date and time
                            var now = new Date().getTime();

                            // Find the distance between now an the count down date
                            var distance = countDownDate - now;

                            // Time calculations for days, hours, minutes and seconds
                            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                            // Output the result in an element with id="demo"
                            document.getElementById("demo").innerHTML = days + "d " + hours + "h " +
                                minutes + "m " + seconds + "s ";

                            // If the count down is over, write some text
                            if (distance < 0) {
                                clearInterval(countdownfunction);
                                document.getElementById("demo").innerHTML = "REGISTRATION CLOSED";
                            }
                        }, 1000);
                    </script>

                    <div class="w-100 d-block">




                        <div class="col-12">
                            <div class="w-100 mg-b-20 mg-t-10 text-center d-block card rounded-10">

                                <p class="h4 mg-t-25 mg-b-0 text-theme">MEMBERSHIP REGISTRATION COUNT</p>
                                <p class="mg-t-0 mg-b-15">All Batch</p>
                                <hr class="mg-0" />
                                <div class="row p-0 m-0">
                                    <div class="ht-350 ht-lg-300 w-100 position-relative">

                                        <div id="chartContainer" style="height: 300px; width: 100%;"></div>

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



                        <div class="col-12 d-block d-md-none">

                                                <div class="w-100 mg-b-20 mg-t-0 text-center d-block card rounded-10">

                                                    <h4 class="mg-t-15 mg-b-15 text-success">Membership Registration Fee</h4>
                                                    <hr class="mg-0" />
                                                    <div class="row pd-20 mg-l-0 mg-r-0 text-left">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th class="align-middle">Batch No</th>
                                                                    <th class="align-middle text-center">Fees</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td class="align-middle">1962 to 2024(ID CARD)</td>
                                                                    <td class="align-middle text-center">100 Tk.</td>
                                                                </tr>
                                                                <!--<tr>
                                                                  <td class="align-middle">2014 to 2022</td>
                                                                  <td class="align-middle text-center">500 Tk.</td>
                                                                </tr>
                                                                <tr>
                                                                  <td class="align-middle">Running Students</td>
                                                                  <td class="align-middle text-center">Free </td>
                                                                </tr>-->
                                                                <tr>
                                                                  <td class="align-middle">Payment Gateway Charge</td>
                                                                  <td class="align-middle text-center">2.5%</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-12 d-none d-md-block">

                                                <div class="w-100 mg-b-20 mg-t-0 text-center d-block card rounded-10">

                                                    <h4 class="mg-t-15 mg-b-15 text-success">Membership Registration Fee</h4>
                                                    <hr class="mg-0" />
                                                    <div class="row pd-20 mg-l-0 mg-r-0 text-left">
                                                      <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th class="align-middle">Batch No</th>
                                                                <th class="align-middle text-center">Fees</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="align-middle">1962 to 2024(ID Card)</td>
                                                                <td class="align-middle text-center">100 Tk.</td>
                                                            </tr>
                                                           <!-- <tr>
                                                              <td class="align-middle">2014 to 2024</td>
                                                              <td class="align-middle text-center">100 Tk.</td>
                                                            </tr>-->
                                                            <!--<tr>
                                                              <td class="align-middle">Running Students</td>
                                                              <td class="align-middle text-center">Free </td>
                                                            </tr>-->
                                                            <tr>
                                                              <td class="align-middle">Payment Gateway Charge</td>
                                                              <td class="align-middle text-center">2.5%</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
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

                    <div class="col-md-6 col-12 pd-t-20">

                        <h5>Payment Methods</h5>
                        <ul class="pd-l-20">
                            <li>This Method for Membership registration and Donation Purpose</li>
                            <li>Online Payment (using register option on website).</li>
                            <li>Bkash, Nagad,Rocket,Mastercard, VISA, IBBL,Nexus & OK wallet,AMEX Available Right Now.</li>
                        </ul>

                    </div>

                    <div class="col-md-6 col-12 pd-t-20">

                        <h5>How to register</h5>
                        <ul class="pd-l-20">
                            <li>Click on the 'REGISTER' button to do it instantly.</li>
                            <li>Contact EX-SGHS office to register offline.</li>
                            <li>For any queries, please contact your batch representative first.</li>
                        </ul>

                    </div>

                    <div class="col-12 pd-t-20">

                        <h5>Terms & Conditions</h5>
                        <ul class="pd-l-20">
                            <!--<li>Registration amount is non-refundable and non-transferable.</li>-->
                            <li>For any issues, contact BR first then EX-SGHS office.</li>
                        </ul>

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
            window.onload = function() {
                var chart = new CanvasJS.Chart("chartContainer", {
                    title: {
                        text: ""
                    },
                    data: [{
                        // Change type to "doughnut", "line", "splineArea", etc.
                        type: "column",
                        dataPoints: [
                            @foreach ($result as $res)
                                {
                                    label: {{ $res->Batch }},
                                    y: {{ $res->Total }}
                                },
                            @endforeach
                        ]
                    }]
                });
                chart.render();

                var charts = new CanvasJS.Chart("chartContainerEvent", {
                    title: {
                        text: ""
                    },
                    data: [{
                        // Change type to "doughnut", "line", "splineArea", etc.
                        type: "column",
                        dataPoints: [
                            @foreach ($events as $item)
                                {
                                    label: {{ $item->Batch }},
                                    y: {{ $item->total_registration }}
                                },
                            @endforeach
                        ]
                    }]
                });
                charts.render();
            }
        </script>
        <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
    @endsection
