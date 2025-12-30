<div id="scrollTopBtn" class="scroll-top-btn">
    ↑
</div>

<section class="footer" style="background-color:#787878;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="contact">
                    <div class="over-head">
                        <h3>CONTACT US</h3>
                        <h3>HAVE QUESTIONS? GET IN TOUCH!</h3>
                        <p>If you have any questions or need further information, please
                            don't hesitate to get in touch
                            with us. We're here to help and provide you with the answers you need.</p>
                    </div>

                    <ul class="contact-us-ul">
                        <li>
                            <div class="contact-details-icon rit-mr"><img src="{{asset('assets/images/call.png')}}"
                                    alt="" class="img-fluid"></div>
                            <p> <span>PHONE NUMBER</span> <a href="tel:+91-9311012791"> 9311012791</a></p>
                        </li>
                        <li>
                            <div class="contact-details-icon"><img src="{{asset('assets/images/location.png')}}" alt=""
                                    class="img-fluid">
                            </div>
                            <p><span>LOCATION</span><a href="mailto:example@demo.com">Jaypee Green Sports City,
                                    Yamuna Expressway</a></p>
                        </li>


                    </ul>

                </div>
            </div>
            <div class="col-md-6">

                <div class="from-banner">
                    <div class="top_form mybtn">
                        <h2>Schedule a visit</h2>
                        <p>Please schedule a visit at your earliest convenience. We look forward to your visit and are excited to show you around. </p>
                    </div>
                    <div class="form_content">
                        <div>

                            <div class="form_inner">
                                <form method="POST" action="{{ route('enquiry.store') }}"
                                    class="contact-form banner_form">
                                    @csrf

                                    <!-- Name -->
                                    <div class="form-group">
                                        <input type="text" name="name"
                                            class="form-control name_input @error('name') is-invalid @enderror"
                                            placeholder="Name*" value="{{ old('name') }}" required>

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
                                            I authorize company representatives to Call, SMS, Email or WhatsApp me about
                                            its
                                            products and offers.
                                            This consent overrides any registration for DNC/NDNC.
                                        </label>
                                    </div>

                                </form>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="footer-line"></div>

    <div class="row">


    </div>
    </div>
</section>

<div class="small-footer">
    <div class="container">
        <div class="dis">
            <div class="box">
                <p class="btm-foot">
                    Disclaimer - This is not the official website of the developer; it belongs to an authorized channel
                    partner and is for informational purposes only. This website is in the process of being updated. By
                    accessing this website, the viewer confirms that the information including brochures and marketing
                    collaterals on this website are solely for informational purposes only and the viewer has not relied
                    on this information for making any booking/purchase in any project of the Company.
                </p>
                <div class="text-left1 text-center moretext" style="display: none; user-select: auto;">

                    <p class="btm-foot">Nothing on this website, constitutes advertising,
                        marketing, booking, selling or an offer for sale, or invitation to purchase a unit in any
                        project by the Company. The Company is not liable for any consequence of any action taken by the
                        viewer relying on such material/ information on this website.</p>
                </div>
                <h6 class="moreless-button" style="cursor: pointer; user-select: auto;">Read more</h6>
                <!-- <p>
                  <a href="images/OMKAR-1973-QR-CODE.webp" class="with-caption image-link" title="Rera">
                     <img src="images/OMKAR-1973-QR-CODE.webp" alt="" style="max-width: 100px;">
                  </a>
               </p> -->
                <!-- <p> Project Rera: Phase I-UPRERAPRJ1133 | Phase II-UPRERAPRJ723</p> -->
                <p class="btm-foot"><a href="disclaimer.html" target="_blank"> Disclaimer &amp; Privacy Policy</a></p>
            </div>
        </div>
    </div>
</div>

<div class="mobile-section">
    <a href="javascript:void(0)" class="btn btn_yellow" title="Enquire Now" data-toggle="modal"
        data-target="#exampleModal">
        Enquire Now</a>
    <a href="https://api.whatsapp.com/send?phone=+919311012791  &amp;text=Hello, Looking for Aadvi The Adriatico, Yamuna Expressway. Get in touch with me my name is"
        class="btn btn_yellow"> Whats App</a>
    <a href="tel:+919311012791" class="btn btn_yellow">+91-9311012791</a>
</div>

<div class="modal fade my-modal" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    style="user-select: auto; display: none;" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-body">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        <img src="images/close1.png" alt="" class="img-fluid close-btn">
                    </span>
                </button>
                <div class="form-txt">
                    <h2>Aadvi The Adriatico</h2>
                    <p>Jaypee Green Sports City, Yamuna Expressway</p>
                </div>
                <div class="from-banner-1">
                    <div class="form_content">
                        <div>
                            <form method="post" action="enquiry.php" class="contact-form banner_form">
                                <div class="form_inner">
                                    <div class="form-group">
                                        <input type="text" name="clname" class="form-control name_input"
                                            placeholder="Name*" id="clname" required="">
                                        <span class="line"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="number" name="clphone"
                                            class="form-control number_input number-only" placeholder="Mobile No*"
                                            id="clphone" required="">
                                        <span class="line"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="clemail"
                                            class="form-control email_input email-address" placeholder="E-Mail Address*"
                                            id="clemail" required="">
                                        <span class="line"></span>
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control message_input" type="text" placeholder="Comments*"
                                            name="clmessage" id="clmessage">
                                        <span class="line"></span>
                                    </div>
                                    <button class="btn dark_btn form-btn" id="SubmitQuery">Submit</button>
                                    <!--<button type="button" class="btn dark_btn form-btn" id="SubmitQuerypopup">Submit</button>-->
                                    <div class="inp-box"
                                        style="display: flex; align-items: flex-start; padding-top: 15px; user-select: auto;">
                                        <input type="checkbox" checked="">
                                        <label for="vehicle1" class="inp-txt"
                                            style="margin-left: 7px; font-size: 10px; color: rgb(0, 0, 0); text-align: left; user-select: auto;">
                                            I
                                            authorize company representatives to Call, SMS, Email or WhatsApp me about
                                            its products
                                            and offers. This consent overrides any registration for DNC/NDNC.</label>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 <div class="footer-bottom py-3 bg-black text-center text-white">
       <div class="container text-center text-white">
    © 2025 Lavanya Tech. All Rights Reserved. 
    Powered by 
    <a href="https://lavanyatech.com" class="text-warning text-decoration-none" target="_blank">
        Lavanya Tech
    </a>
</div>