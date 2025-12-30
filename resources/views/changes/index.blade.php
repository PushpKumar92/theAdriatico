@extends('layouts.main')

@section('content')

<main>
    <!-- Banner Section -->
    <section class="page-banner">
        <div class="dez-bnr-inr overlay-black-middle"
            style="background-image: url(../assets/images/mainbanner-1.webp); user-select: auto;">
            <div class="container" style="user-select: auto;">
                <div class="dez-bnr-inr-entry" style="user-select: auto;">
                    <h1 class="text-white" style="user-select: auto;">NIRALA TRIO</h1>

                </div>
            </div>
        </div>
    </section>

    <!-- Breadcrumb -->
    <section class="bg-light py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="">Home</a></li>
                    <li class="breadcrumb-item"><a href="">Ongoing Projects</a></li>
                    <li class="breadcrumb-item"><a href="">NIRALA TRIO</a></li>
                    <li class="breadcrumb-item active" aria-current="page">NIRALA TRIO</li>
                </ol>
            </nav>
        </div>
    </section>

    <div class="video-container">
        <iframe
            src="https://www.youtube.com/embed/WOGx-pF54Fw?autoplay=1&mute=1&controls=0&modestbranding=1&showinfo=0&rel=0&iv_load_policy=3&disablekb=1&playsinline=1&loop=1&playlist=WOGx-pF54Fw"
            frameborder="0" allow="autoplay; encrypted-media" allowfullscreen>
        </iframe>
    </div>





    <!-- Overview Section -->
    <section class="py-5 hidden" id="aboutus">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title" data-aos="fade-right">Overview</h2>
                    <div class="dez-separator-outer aos-init aos-animate" data-aos="fade-right"
                        style="user-select: auto;">
                        <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
                    </div>
                    <div class="overview" data-aos="zoom-in">
                        <p><strong>Nirala Trio is the prime located project in the heart of Noida extension. It is the
                                great opportunity to make your dream come true for having a house in NCR with affordable
                                pricing. The project offers 3 bhk Condominium with lifestyle luxury at a very affordable
                                pricing creating great temptation among the buyers. Nirala Trio is truly splendorous
                                residential apartments situated at one of the best location of Noida Extension which
                                connects to Delhi, Noida, Noida expressway & FNG. The perfect blend of quality and
                                affordability, Nirala Trio is attracting home-seekers to it in droves.</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Map Section -->
    <section class="py-5 hidden" style="background: rgb(253, 247, 244);" id="location">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title" data-aos="fade-right">Location Map</h2>
                    <div class="dez-separator-outer aos-init aos-animate" data-aos="fade-right"
                        style="user-select: auto;">
                        <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-4 text-center mb-4 mb-md-0" data-aos="zoom-in">
                    <img src="https://www.niralaworld.com/storage/phases-location/65e2f6ec05ae3.png" alt="Location Map"
                        class="img-fluid">
                </div>
                <div class="col-md-8" data-aos="fade-left">
                    <div class="location_advantange">
                        <ul>
                            <li><strong>Walking Distance near St. John's School.</strong></li>
                            <li><strong>2 Minutes drive to near hospital yatharth.</strong></li>
                            <li><strong>4 Minutes drive to City Centre Mall ( Kisan Chowk ).</strong></li>
                            <li><strong>10 Minutes drive to near Metro Station in 78.</strong></li>
                            <li><strong>10 Minutes drive to NH-24 Ghaziabad.</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Layout Section -->
    <section class="py-5 hidden" id="profile">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title" data-aos="fade-right">Profile Layout</h2>
                    <div class="dez-separator-outer aos-init aos-animate" data-aos="fade-right"
                        style="user-select: auto;">
                        <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center" data-aos="zoom-in">
                    <a href="" data-lightbox="profile_images">
                        <img src="assets/images/677b7592abf24.webp" class="img-fluid" alt="Profile Layout">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section class="py-5 bg-light hidden" style="user-select: auto;" id="amenities">
        <div class="container" style="user-select: auto;">
            <h2 class="text-center fw-bold mb-4" style="user-select: auto;">Luxury Amenities</h2>
            <div class="row g-4" style="user-select: auto;">
                <!-- Commercial Plaza -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/building.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Commercial Plaza</h6>
                    </div>
                </div>
                <!-- Jacuzzi -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/jacuzzi.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Jacuzzi</h6>
                    </div>
                </div>
                <!-- SPA -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/massage.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">SPA</h6>
                    </div>
                </div>
                <!-- Gym -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/weightlifter.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Gym</h6>
                    </div>
                </div>
                <!-- Kids Play Area -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/playground.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Kids Play Area</h6>
                    </div>
                </div>
                <!-- Yoga Meditation Pavilion -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">

                        <img src="{{asset('assets/images/meditation.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Yoga Meditation Pavilion</h6>
                    </div>
                </div>
                <!-- Badminton Court -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/badminton-court.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Badminton Court</h6>
                    </div>
                </div>
                <!-- Banquet Hall -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/hall.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Banquet Hall</h6>
                    </div>
                </div>
                <!-- Party Lawn -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/garlands.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Party Lawn</h6>
                    </div>
                </div>
                <!-- Swimming Pool -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">
                        <img src="{{asset('assets/images/swimming.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Swimming Pool</h6>
                    </div>
                </div>
                <!-- Kids Pool -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">

                        <img src="{{asset('assets/images/swimming-pool.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Kids Pool</h6>
                    </div>
                </div>
                <!-- Open Theatre -->
                <div class="col-md-3 col-sm-6" style="user-select: auto;">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm" style="user-select: auto;">

                        <img src="{{asset('assets/images/theater.png')}}"
                            style="height: 50px; object-fit: contain; user-select: auto;">
                        <h6 class="fw-bold" style="user-select: auto;">Open Theatre</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Price Plan Section -->
    <section class="py-5 hidden" style="background: rgb(242, 249, 255);" id="price">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">NIRALA TRIO Price Plan</h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="price-card m-2">
                        <h3 class="price-title">3 BHK + 2T</h3>
                        <p class="price-details">Super Area<br>1325 Sq. ft.</p>
                        <p class="price-amount">1.44 Cr Onwards*</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="price-card m-2">
                        <h3 class="price-title">3 BHK + 3T + STUDY</h3>
                        <p class="price-details">Super Area<br>1600 Sq.ft.</p>
                        <p class="price-amount">1.74 Cr Onwards*</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="price-card m-2">
                        <h3 class="price-title">3 BHK + 3T + STUDY</h3>
                        <p class="price-details">Super Area<br>1675 Sq.ft.</p>
                        <p class="price-amount">1.82 Cr Onwards*</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Unit Plans Section -->
    <section class="py-5 hidden" style="background: rgb(242, 249, 255);" id="plan">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title" data-aos="fade-right">Unit Plans</h2>
                    <div class="dez-separator-outer aos-init aos-animate" data-aos="fade-right"
                        style="user-select: auto;">
                        <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="flip-left">
                    <div class="image-container">
                        <a href="{{ asset('assets/images/65e2f6ec0da40.webp') }}" data-lightbox="unit_plans">
                            <img src="{{ asset('assets/images/65e2f6ec0da40.webp') }}" class="img-fluid"
                                alt="Unit Plan">
                            <div class="overlay">
                                <p>Unit Plan Details</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="flip-left">
                    <div class="image-container">
                        <a href="{{asset('assets/images/65e2f6ec10349.webp')}}" data-lightbox="unit_plans">
                            <img src="{{asset('assets/images/65e2f6ec10349.webp')}}" class="img-fluid" alt="Unit Plan">
                            <div class="overlay">
                                <p>Unit Plan Details</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="flip-left">
                    <div class="image-container">
                        <a href="{{asset('assets/images/65e2f6ec10e37.webp')}}" data-lightbox="unit_plans">
                            <img src="{{asset('assets/images/65e2f6ec10e37.webp')}}" class="img-fluid" alt="Unit Plan">
                            <div class="overlay">
                                <p>Unit Plan Details</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specifications Section -->
    <section class="py-5 hidden" id="specifications">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4 mb-md-0" data-aos="fade-right">
                    <img src="{{asset('assets/images/specification.png')}}" alt="Specifications" class="img-fluid">
                </div>
                <div class="col-md-7" data-aos="fade-left">
                    <h2 class="section-title">Specifications</h2>
                    <div class="dez-separator-outer aos-init aos-animate" data-aos="fade-right"
                        style="user-select: auto;">
                        <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
                    </div>
                    <h3>Modern & premium apartments</h3>
                    <p>Nirala World residences in Noida have a stunning and exceptionally designed master plan. The
                        project features:</p>
                    <div class="location_advantange">
                        <ul>
                            <li><strong>FLOORING</strong>: Vitrified tiles 600x600/800x1200 mm in Drawing .Room,
                                Kitchen, Study Room, and all Bedrooms.Ceramic tiles in Bathrooms and Balconies.</li>
                            <li><strong>WALL & CEILING FINISH</strong> : Finished walls & ceiling with putty and Plastic
                                Paint in pleasing shades.</li>
                            <li><strong>KITCHEN </strong>:Granite working top & stainless steel sink single .bowl with
                                drain board. 2'-0' dado above the working top by ceramic tiles.</li>
                            <li><strong>TOILETS </strong>:Ceramic tiles on walls upto door level.White sanitary ware of
                                reputed brand or imported.CP fitting of reputed brand or imported.</li>
                            <li><strong>DOORS & WINDOWS</strong> :External doors & windows – Composite Metal/UPVC/
                                aluminium powder coated. Internal door-frames – Composite Metal frames /Marandi or
                                equivalent wood frames. Internal door – Skin moulded door.</li>
                            <li><strong>ELECTRICAL's : </strong>Copper wire in PVC conduits with MCB ,supported
                                circuits.</li>
                            <li><strong>POWER BACKUP :</strong>100% DG power back-up for all common areas. Upto 100% DG
                                power back-up available to individual flat buyer on paid basis as agreed at the time of
                                booking.</li>
                            <li><strong>SECURITY SYSTEM & LIFT : </strong>Secured gated community & high speed passenger
                                elevators.</li>
                            <li><strong>LIFT, LOBBY & STAIRCASES :</strong>Lift lobby floor and staircase combination of
                                one or more of marble / granite / vitrified tiles.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-5 bg-white hidden" id="gallery">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title" data-aos="fade-right">Gallery</h2>
                    <div class="dez-separator-outer aos-init aos-animate" data-aos="fade-right"
                        style="user-select: auto;">
                        <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="view_container" data-aos="zoom-in-down">
                        <img src="{{ asset('assets/images/gallery1.webp') }}" alt="Luxury Living">
                        <div class="view_overlay">
                            <a href="{{ asset('assets/images/gallery1.webp') }}" data-lightbox="views"
                                data-title="Luxury Living">
                                <h4 class="text-white">Luxury Living</h4>
                                <p>THE BUILDING</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="view_container" data-aos="zoom-in-down">
                        <img src="{{ asset('assets/images/65e2f6ec139ac.webp') }}" alt="Luxury Living">
                        <div class="view_overlay">
                            <a href="{{ asset('assets/images/65e2f6ec139ac.webp') }}" data-lightbox="views"
                                data-title="Luxury Living">
                                <h4 class="text-white">Luxury Living</h4>
                                <p>THE BUILDING</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="view_container" data-aos="zoom-in-down">
                        <img src="{{ asset('assets/images/65e2f6ec1491e.webp') }}" alt="Luxury Living">
                        <div class="view_overlay">
                            <a href="{{ asset('assets/images/65e2f6ec1491e.webp') }}" data-lightbox="views"
                                data-title="Luxury Living">
                                <h4 class="text-white">Luxury Living</h4>
                                <p>THE BUILDING</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Downloads Section -->
    <section class="py-5 hidden" style="user-select: auto;">
        <div class="container" style="user-select: auto;">
            <h2 style="user-select: auto;">Downloads</h2>
            <div class="dez-separator-outer " style="user-select: auto;">
                <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
            </div>
            <div class="download-file" style="user-select: auto;">
                <ul style="user-select: auto;">
                    <li style="user-select: auto;">
                        <a href="https://www.niralaworld.com/storage/downloads/yO9dJwWlScNBzHEpiplAeeXCvvg5nZOeRFCPTJRl.pdf"
                            target="_blank" style="width: 250px; user-select: auto;">
                            <span class="pull-left" style="user-select: auto;"><i class="fa fa-file"
                                    style="user-select: auto;"></i></span>
                            <span class="file-name" style="user-select: auto;">Nirala Trio Brochure</span>
                            <i class="fa fa-download" style="user-select: auto;"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section-full content-inner bg-white contact-style-1 hidden" id="contact">
        <div class="container-fluid" style="user-select: auto;">
            <div class="row no-gutters" style="user-select: auto;">
                <div class="col-md-7" style="user-select: auto;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.722543808531!2d77.3722512!3d28.6080993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce50069738d83%3A0xcd0b1f4fef051e45!2sNirala%20World!5e0!3m2!1sen!2sin!4v1714802919612!5m2!1sen!2sin"
                        style="border: 0px; width: 100%; min-height: 350px; height: 100%; user-select: auto;"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-md-5" style="user-select: auto;">
                    <div class="p-a30 bg-gray clearfix m-b30 rounded border" style="user-select: auto;">
                        <h2 data-aos="fade-left" class="aos-init aos-animate" style="user-select: auto;">Contact Us</h2>
                        <div class="dez-separator-outer aos-init aos-animate" data-aos="fade-left"
                            style="user-select: auto;">
                            <div class="dez-separator bg-danger  style-skew" style="user-select: auto;"></div>
                        </div>
                        <form action="{{ route('enquiry.store') }}" method="POST">
                            @csrf

                            <div class="row">

                                <!-- Name -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input name="name" type="text" value="{{ old('name') }}" class="form-control"
                                            placeholder="Your Name" required>
                                        @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input name="email" type="email" value="{{ old('email') }}" class="form-control"
                                            placeholder="Your Email Id" required>
                                        @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input name="phone" type="text" value="{{ old('phone') }}" class="form-control"
                                            placeholder="Phone" required>
                                        @error('phone')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Subject -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input name="subject" type="text" value="{{ old('subject') }}"
                                            class="form-control" placeholder="Subject" required>
                                        @error('subject')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Message -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <textarea name="message" class="form-control" rows="10"
                                            placeholder="Your Message..." required>{{ old('message') }}</textarea>
                                        @error('message')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-md-12">
                                    <button type="submit" class="site-button">
                                        <span>Submit</span>
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@endsection