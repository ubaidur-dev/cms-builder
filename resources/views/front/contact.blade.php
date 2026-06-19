@extends('front.include.app')

@section('content')

    <div class="innerBan">
        <img src="{{$pageData['bannersec']['image'] ?? '' }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{$pageData['bannersec']['heading'] ?? '' }}</h2>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="">/</a></li>
                            <li><a href=""> Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <section class="contact-inquiry-section" style="opacity: 1 !important; visibility: visible !important; display: block !important;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="cis-header-area text-center" style="opacity: 1 !important;">
                        <span class="cis-subtitle" style="opacity: 1 !important;">Contact Us</span>
                        <h2 class="cis-title" style="opacity: 1 !important;">Get in touch with us</h2>
                        <p class="cis-desc" style="opacity: 1 !important;">
                            Schedule a complimentary consultation to talk about your needs and explore how the<br>
                            Storehouse Group can support your financial structure, stewardship, and sustainability.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row cis-cards-row" style="opacity: 1 !important;">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="cis-card" style="opacity: 1 !important; filter: none !important;">
                        <div class="cis-icon-box">
                            <svg viewBox="0 0 24 24" class="cis-icon-svg">
                                <path d="M15.05 5A5 5 0 0 1 19 8.95M15.05 1A9 9 0 0 1 23 8.94m-1 7.98v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="cis-card-text" style="color: #000000 !important;">
                            Phone: 408-441-8804<br>
                            Fax: 408-441-8897
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="cis-card" style="opacity: 1 !important; filter: none !important;">
                        <div class="cis-icon-box">
                            <svg viewBox="0 0 24 24" class="cis-icon-svg">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div class="cis-card-text" style="color: #000000 !important;">
                            info@arrowpackaging.com
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="cis-card" style="opacity: 1 !important; filter: none !important;">
                        <div class="cis-icon-box">
                            <svg viewBox="0 0 24 24" class="cis-icon-svg">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div class="cis-card-text" style="color: #000000 !important;">
                            2325 Paragon Dr, #20<br>
                            San Jose, CA 95131
                        </div>
                    </div>
                </div>
            </div>

            <div class="row cis-bottom-row" style="opacity: 1 !important;">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="cis-img-wrapper" style="opacity: 1 !important;">
                        <img src="{{ asset('front/images/wasycntct1.png') }}" alt="Contact Us Support Agent" class="img-fluid" style="opacity: 1 !important; display: block !important;">
                    </div>
                </div>
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <div class="cis-form-area" style="opacity: 1 !important; filter: none !important;">
                        <span class="cis-subtitle" style="opacity: 1 !important;">Contact Us</span>
                        <h2 class="cis-title" style="opacity: 1 !important;">Easy way to Contact us</h2>
                        <form class="cis-form" onsubmit="return false;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="text" class="cis-input" placeholder="First name*" required style="color: #000000 !important;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="text" class="cis-input" placeholder="Last name*" required style="color: #000000 !important;">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="email" class="cis-input" placeholder="Email address*" required style="color: #000000 !important;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="text" class="cis-input" placeholder="Choose subject*" required style="color: #000000 !important;">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="cis-input-group cis-msg-group">
                                        <textarea class="cis-input cis-textarea" placeholder="Type message*" required rows="3" style="color: #000000 !important;"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="cis-checkbox-wrapper">
                                <label class="cis-checkbox-label">
                                    <input type="checkbox" required>
                                    <span class="cis-cb-text" style="color: #222222 !important;">I agree to the terms and conditions</span>
                                </label>
                            </div>
                            <button type="submit" class="cis-submit-btn" style="opacity: 1 !important; display: inline-block !important;">Submit now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
    // Page load hote hi agar koi script initialize ho, toh usko bypass karne ke liye
    window.AOS = null; 
    window.WOW = null;
</script>
    </section>

    <script>
    // Page load hote hi agar koi script initialize ho, toh usko bypass karne ke liye
    window.AOS = null; 
    window.WOW = null;
</script>



@endsection