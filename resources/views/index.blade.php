@extends('layouts.main')

@section('content')



<section class="banner" id="banner">


    <div class="display-bann">
        <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1" class=""></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100 d_sm_none" src="{{asset('assets/images/banner1.jpg.jpeg')}}" alt="The Adriatico">

                </div>
                <div class="carousel-item">
                    <img class="w-100 d_sm_none" src="{{asset('assets/images/banner2.jpg.jpeg')}}"
                        alt="Aadvi The Adriatico">

                </div>

            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>


    <div class="banner-text">
        <h1>The Adriatico</h1>
        <p class="bann-loc">Jaypee Green Sports City, Yamuna Expressway<span></span></p>
        <h3 class="bann-type">2, 3 &amp; 4 BHK Apartments</h3>
        <div class="key-high">
            <ul>
                <li>No. of Towers - 6</li>
                <li>Total Floors - 20 Floors</li>
                <li>Total Units - 565</li>
                <li>IGBC-Approved Green Building</li>
                <li>100-meter-long Skywalk</li>
                <li>24/7 CCTV Survellience</li>
                <li>Rooftop Pool, World-Class Clubhouse</li>
            </ul>
        </div>

        <h1 class="banner-price">Start At: 86.77 Lacs*</h1>

    </div>


    <div class="from-banner">
        <div class="top_form mybtn">
            <p>Let's Connect!</p>
            <h2>Send Us a Message </h2>
        </div>
        <div class="form_content">
            <div>

                <div class="form_inner">
                    <form method="POST" action="{{ route('enquiry.store') }}" class="contact-form banner_form">
                        @csrf

                        <!-- Name -->
                        <div class="form-group">
                            <input type="text" name="name"
                                class="form-control name_input @error('name') is-invalid @enderror" placeholder="Name*"
                                value="{{ old('name') }}" required>

                            @error('name')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <input type="number" name="phone"
                                class="form-control number_input @error('phone') is-invalid @enderror"
                                placeholder="Mobile No*" value="{{ old('phone') }}" required>

                            @error('phone')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <input type="email" name="email"
                                class="form-control email_input @error('email') is-invalid @enderror"
                                placeholder="E-Mail Address*" value="{{ old('email') }}" required>

                            @error('email')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn dark_btn form-btn">
                            Submit
                        </button>

                        <!-- Consent -->
                        <div class="inp-box" style="display:flex;align-items:flex-start;padding-top:15px;">
                            <input type="checkbox" checked>
                            <label class="inp-txt" style="margin-left:7px;font-size:10px;">
                                I authorize company representatives to Call, SMS, Email or WhatsApp me about its
                                products and offers.
                                This consent overrides any registration for DNC/NDNC.
                            </label>
                        </div>

                    </form>
                </div>


            </div>
        </div>
    </div>
</section>

<section class="overview" id="overview">
    <div class="container">
        <div class="row">
            <div class="col-md-7 main-over">
                <div class="over-head">
                    <h2>The Adriatico Yamuna Expressway</h2>
                    <p>Overview <span></span></p>
                </div>

                <div class="over-txt">
                    <p align="justify">Welcome to The Adriatico – Where Elevated Living Meets Refined Luxury. Nestled in
                        the heart of Jaypee Greens Sports City, Yamuna Expressway, Aadvi The Adriatico presents 2, 3
                        &amp; 4 BHK luxury residences that redefine urban sophistication. Designed to offer breathtaking
                        panoramic views of the YEX corridor, each home is a masterpiece of comfort and elegance.</p>
                    <p align="justify">Step into a lifestyle enriched with world-class amenities, lush landscapes, and
                        seamless connectivity to Delhi-NCR’s key destinations. The iconic 100-meter Skywalk offers an
                        unmatched vantage point—ideal for leisure strolls or vibrant community moments. Escape to the
                        rooftop infinity pool and soak in spectacular skyline views, or simply unwind with a drink under
                        the stars.</p>
                    <p align="justify">Whether you're seeking peace in green surroundings or quick access to the city’s
                        buzz, The Adriatico Yamuna Expressway offers the perfect balance. Discover a place where luxury,
                        serenity, and urban convenience come together in perfect harmony.</p>
                </div>
                <!-- <div class="over-btn">
                  <button class="my-btn" data-toggle="modal" data-target="#exampleModal">Download Brochure</button>
               </div> -->
            </div>
            <div class="col-md-5">
                <div class="over-img">
                    <img src="{{asset('assets/images/overview.jpg.jpeg')}}" alt="3BHK Apartments Yamuna Expressway"
                        class="img-fluid">
                    <!-- <img src="{{asset('assets/images/overveiw-2.webp')}}" alt="2BHK Apartments Yamuna Expressway" class="img-fluid over-sce"> -->
                </div>
            </div>
        </div>
    </div>
</section>


<section class="highlight" id="highlight">
    <div class="container">
        <div class="over-head">
            <h1>Redefining residential living</h1>
            <!--<h3>MORE HIGHLIGHTS </h3>-->
            <p><span></span> &nbsp; Highlight <span></span></p>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-12">
                <img src="{{asset('assets/images/highlight-sec-img.jpg.jpeg')}}" alt="" class="left-image">
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <ul class="high-sec">
                    <li>Open Air Cafe &amp; BBQ Spots</li>
                    <li>Natural Lighting, Solar power, Green Building</li>
                    <li>All Equipped Business Center</li>
                    <li>Luxury Apartments, Brilliance in every corner.</li>
                    <li>24/7 Water/Electricity Supply</li>
                    <li>Concierge with Intercom</li>
                    <li>Gourmet Cafes and Lounges</li>
                    <li>Triple floor Departmental Store</li>
                    <li>High speed elevators, Basement parking</li>
                    <li>Banquet, Guest house, World Class Club</li>
                    <li>Smart Charging Stations, Solar Panels</li>
                    <li>With world-class amenities, Meticulously crafted landscapes.</li>
                </ul>
            </div>
            <!-- <div class="col-md-4">
            <div class="high-box">
               <img src="{{asset('assets/images/highlight-icon/rooftop-1.png')}}" alt="" class="img-fluid">
               <h2> Amenities</h2>
               <p> Project is having all the amenities. </p>
            </div>
         </div>

         <div class="col-md-4">
            <div class="high-box">
               <img src="{{asset('assets/images/highlight-icon/rooftop-1.png')}}" alt="" class="img-fluid">
               <h2> Location</h2>
               <p>It is located at very prime location of worli. </p>
            </div>
         </div>

         <div class="col-md-4">
            <div class="high-box">
               <img src="{{asset('assets/images/highlight-icon/rooftop-1.png')}}" alt="" class="img-fluid">
               <h2> Connection</h2>
               <p> Connection between buildings and surrounding environments. </p>
            </div>
         </div> -->
        </div>
    </div>
</section>


<section class="price-list" id="price-list">
    <div class="container">
        <div class="over-head text-center">
            <h3>QUALITY THAT FITS YOUR BUDGET</h3>
            <p>Price List</p>
        </div>

        <div class="row justify-content-center">

            <div class="col-md-3 mt-1">
                <div class="price-box">
                    <h1>Price: On Request</h1>
                    <div class="price-box-in">
                        <h2>Type : 2 BHK</h2>
                        <p><b>Size:</b> 1335 Sq. Ft.</p>
                    </div>
                    <div class="over-btn">
                        <button class="my-btn" data-bs-toggle="modal" data-bs-target="#exampleModal" data-type="2 BHK">
                            View More
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mt-1">
                <div class="price-box">
                    <h1>Price: On Request</h1>
                    <div class="price-box-in">
                        <h2>Type : 3 BHK</h2>
                        <p><b>Size:</b> 1550 Sq. Ft.</p>
                    </div>
                    <div class="over-btn">
                        <button class="my-btn" data-bs-toggle="modal" data-bs-target="#exampleModal" data-type="3 BHK">
                            View More
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mt-1">
                <div class="price-box">
                    <h1>Price: On Request</h1>
                    <div class="price-box-in">
                        <h2>Type : 3 BHK</h2>
                        <p><b>Size:</b> 1850 Sq. Ft.</p>
                    </div>
                    <div class="over-btn">
                        <button class="my-btn" data-bs-toggle="modal" data-bs-target="#exampleModal" data-type="3 BHK">
                            View More
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mt-1">
                <div class="price-box">
                    <h1>Price: On Request</h1>
                    <div class="price-box-in">
                        <h2>Type : 4 BHK</h2>
                        <p><b>Size:</b> 2675 Sq. Ft.</p>
                    </div>
                    <div class="over-btn">
                        <button class="my-btn" data-bs-toggle="modal" data-bs-target="#exampleModal" data-type="4 BHK">
                            View More
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content position-relative">

            <button type="button" class="btn-close position-absolute end-0 m-3 close-modal-btn"
                aria-label="Close"></button>

            <div class="modal-body p-4 text-center">
                <h3>Aadvi The Adriatico</h3>
                <p>Jaypee Green Sports City, Yamuna Expressway</p>


                <form method="POST" action="{{ route('enquiry.store') }}" class="contact-form banner_form"
                    id="priceForm">
                    @csrf
                    <input type="hidden" id="bhkType" name="bhk_type">

                    <input type="text" class="form-control mb-3" name="name" placeholder="Name*" required>
                    <input type="tel" class="form-control mb-3" name="phone" placeholder="Mobile No*" required>
                    <input type="email" class="form-control mb-3" name="email" placeholder="E-Mail Address*" required>


                    <button type="submit" class="btn w-100" style="background:#caa36a;color:#fff;">
                        Submit
                    </button>

                    <div class="form-check mt-3 text-start">
                        <input class="form-check-input" type="checkbox" checked>
                        <label class="form-check-label small">
                            I authorize company representatives to Call, SMS, Email or WhatsApp me.
                        </label>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<section class="amenities" id="amenities">
    <div class="container">
        <div class="ami-main">
            <div class="over-head">
                <h3 style="color: rgb(255, 255, 255); user-select: auto;">BRINGING LIFE, LIGHT AND LUXURY INDOORS</h3>
                <p><span></span> &nbsp; Amenities <span></span></p>
            </div>

            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/parked-car.png')}}" alt="Car Parking" class="img-fluid">
                        <h3>Car Parking</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/swimming-pool.png')}}" alt="Swimming Pool" class="img-fluid">
                        <h3>Swimming Pool</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/chess.png')}}" alt="Indoor Games" class="img-fluid">
                        <h3>Indoor Games</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/parked-car.png')}}" alt="Parking" class="img-fluid">
                        <h3>Basement Parking</h3>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/yoga.png')}}" alt="Meditation Zone" class="img-fluid">
                        <h3>Yoga Area</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/landscape.png')}}" alt="Open Garden" class="img-fluid">
                        <h3>Open Garden</h3>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/spa.png')}}" alt="Spa" class="img-fluid">
                        <h3>Spa</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/sauna.png')}}" alt="Spa" class="img-fluid">
                        <h3>Sauna</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/centric-lawn.png')}}" alt="centric lawn" class="img-fluid">
                        <h3>Lush Green Surroundings</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/jogging-track.png')}}" alt="Jogging/ Walking Track"
                            class="img-fluid">
                        <h3>Jogging Track</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/water-cascades.png')}}" alt="Water Features" class="img-fluid">
                        <h3>Water Features</h3>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="ami-box">
                        <img src="{{asset('assets/images/basketball.png')}}" alt="basketball" class="img-fluid">
                        <h3>Basketball</h3>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="floor-plan" id="floor-plan">
    <div class="floor-bg"> <img src="{{asset('assets/images/floor-plan-bg.jpg.jpeg')}}" alt=""></div>
    <div class="container">
        <div class="over-head">
            <h1>Everything else you may ever need</h1>
            <p><span></span> &nbsp; Floor Plan &amp; Master Plan<span></span></p>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="master-img">
                    <h3>Master Plan</h3>
                    <a href="{{asset('assets/images/master-plan.jpeg')}}" class="with-caption image-link"
                        title="Aadvi The Adriatico Master Plan">
                        <img src="{{asset('assets/images/master-plan.jpeg')}}" alt="Aadvi The Adriatico Site Plan"
                            class="img-fluid">

                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="master-img">
                    <h3>2 BHK</h3>
                    <a href="{{asset('assets/images/1550.jpg.jpeg')}}" class="with-caption image-link"
                        title="Aadvi The Adriatico Floor Plan">
                        <img src="{{asset('assets/images/1550.jpg.jpeg')}}" alt="Aadvi The Adriatico Floor Plan"
                            class="img-fluid">

                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="master-img">
                    <h3>3 BHK</h3>
                    <a href="{{asset('assets/images/1550.jpg.jpeg')}}" class="with-caption image-link"
                        title="Aadvi The Adriatico Floor Plan">
                        <img src="{{asset('assets/images/1550.jpg.jpeg')}}" alt="Aadvi The Adriatico Floor Plan"
                            class="img-fluid">

                    </a>
                </div>
            </div>

        </div><br>

        <div class="row">
            <div class="col-md-4">
                <div class="master-img">
                    <h3>3 BHK</h3>
                    <a href="{{ asset('assets/images/1850.jpg.jpeg') }}" class="with-caption image-link"
                        title="Aadvi The Adriatico 2 BHK Floor Size">
                        <img src="{{asset('assets/images/1850.jpg.jpeg')}}" alt="Aadvi The Adriatico Floor Size"
                            class="img-fluid">

                    </a>
                </div>
            </div>


            <div class="col-md-4">
                <div class="master-img">
                    <h3>4 BHK</h3>
                    <a href="{{asset('assets/images/2675.jpeg')}}" class="with-caption image-link"
                        title="Aadvi The Adriatico 2 BHK Floor">
                        <img src="{{asset('assets/images/2675.jpeg')}}" alt="Aadvi The Adriatico 2 BHK Floor Size"
                            class="img-fluid">

                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

<section class="location" id="location-advantage">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="left-box">
                    <a href="{{asset('assets/images/location.jpg.jpeg')}}" class="with-caption image-link"
                        title="Aadvi The Adriatico Location Map">
                        <img src="{{asset('assets/images/location.jpg.jpeg')}}" alt="Aadvi The Adriatico Location Map"
                            class="img-fluid" width="100%">
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="right-box">
                    <div class="over-head">
                        <h3>THE ONLY PLACE YOU’LL FIND OUTSIDE THE HOME</h3>
                        <p>Location Advantage <span></span></p>
                    </div>

                    <div class="box-out-loc" style="display: block; user-select: auto;">
                        <div class="loc-box">
                            <!-- <div class="loc-num">
                           <h3>01</h3>
                        </div> -->
                            <div class="loc-txt">
                                <h1>1</h1>
                                <p>4 Mins - Buddh International Circuit</p>
                            </div>
                        </div>

                        <div class="loc-box">
                            <!-- <div class="loc-num">
                           <h3>02</h3>
                        </div> -->
                            <div class="loc-txt">
                                <h1>2</h1>
                                <p>5 Mins - Jaypee Cricket Stadium</p>
                            </div>
                        </div>

                        <div class="loc-box">
                            <!-- <div class="loc-num">
                           <h3>03</h3>
                        </div> -->
                            <div class="loc-txt">
                                <h1>3</h1>
                                <p>20 Mins - Bhutani Film City</p>
                            </div>
                        </div>

                        <div class="loc-box">
                            <!-- <div class="loc-num">
                           <h3>03</h3>
                        </div> -->
                            <div class="loc-txt">
                                <h1>4</h1>
                                <p>30 Mins - Jewar International Airport</p>
                            </div>
                        </div>

                        <div class="loc-box">
                            <!-- <div class="loc-num">
                           <h3>03</h3>
                        </div> -->
                            <div class="loc-txt">
                                <h1>5</h1>
                                <p>8 Mins - Galgotias University</p>
                            </div>
                        </div>

                        <div class="loc-box">
                            <!-- <div class="loc-num">
                           <h3>03</h3>
                        </div> -->
                            <div class="loc-txt">
                                <h1>6</h1>
                                <p>11 Mins - Noida International University</p>
                            </div>
                        </div>

                        <div class="loc-box">
                            <!-- <div class="loc-num">
                           <h3>03</h3>
                        </div> -->
                            <div class="loc-txt">
                                <h1>7</h1>
                                <p>15 Mins - Gautam Buddha University</p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="gallery" id="gallery">
    <div class="container">
        <div class="over-head">
            <h3>AN UNFORGETTABLE ONCE-IN-A-LIFETIME EXPERIENCE</h3>
            <p><span></span> &nbsp; Gallery <span></span></p>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="gallery-box-main">
                    <div class="left-box">
                        <a href="{{asset('assets/images/ad1.jpeg')}}" class="with-caption image-link"
                            title="Aadvi The Adriatico">
                            <img src="{{asset('assets/images/ad1.jpeg')}}" alt="Aadvi The Adriatico"
                                class="img-fluid d_sm_none">

                        </a>
                    </div>
                    <div class="right-box">
                        <a href="{{asset('assets/images/ad2.jpeg')}}" class="with-caption image-link"
                            title="Aadvi The Adriatico Yamuna Expressway">
                            <img src="{{asset('assets/images/ad2.jpeg')}}" alt="Aadvi The Adriatico Yamuna Expressway"
                                class="img-fluid d_sm_none">

                        </a>
                    </div>
                    <div class="right-box">
                        <a href="{{asset('assets/images/ad3.jpeg')}}" class="with-caption image-link"
                            title="Aadvi The Adriatico NH 24">
                            <img src="{{asset('assets/images/ad3.jpeg')}}" alt="Aadvi The Adriatico NH 24"
                                class="img-fluid d_sm_none">

                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt_1">
                <div class="gallery-box-main">
                    <div class="right-box">
                        <a href="{{asset('assets/images/ad4.jpeg')}}" class="with-caption image-link"
                            title="Aadvi The Adriatico reviews">
                            <img src="{{asset('assets/images/ad4.jpeg')}}" alt="Aadvi The Adriatico reviews"
                                class="img-fluid d_sm_none">

                        </a>
                    </div>
                    <div class="right-box">
                        <a href="{{asset('assets/images/ad5.jpeg')}}" class="with-caption image-link"
                            title="Aadvi The Adriatico Yamuna Expressway">
                            <img src="{{asset('assets/images/ad5.jpeg')}}" alt="Aadvi The Adriatico Yamuna Expressway"
                                class="img-fluid d_sm_none">

                        </a>
                    </div>
                    <div class="left-box">
                        <a href="{{asset('assets/images/ad6.jpeg')}}" class="with-caption image-link"
                            title="Aadvi The Adriatico Phase 1">
                            <img src="{{asset('assets/images/ad6.jpeg')}}" alt="3 BHK Flats in Greater Noida"
                                class="img-fluid d_sm_none">

                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<section class="about-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="footer-text">
                    <div class="footer-head">
                        <h2>ABOUT DEVELOPER</h2>
                    </div>
                    <p>Aadvi Group is a forefront real estate firm specializing in precision engineering and sustainable
                        development. Combining cutting-edge technology with eco-friendly practices, we redefine urban
                        living with a commitment to quality and environmental stewardship. Join us in building a
                        sustainable future with luxurious, responsibly crafted communities.</p>
                </div>

            </div>
        </div>
    </div>

</section>



@endsection