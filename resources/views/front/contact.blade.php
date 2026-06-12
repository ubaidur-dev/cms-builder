@extends('front.include.app')

@section('content')

    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{asset('front/images/innerbnr2.png')}}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2> Contact Us</h2>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="">/</a></li>
                            <li><a href=""> Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->

    <section class="contact-inquiry-section">
        <div class="container">
            <!-- Top Header Area -->
            <div class="row">
                <div class="col-12">
                    <div class="cis-header-area text-center">
                        <span class="cis-subtitle">Contact Us</span>
                        <h2 class="cis-title">Get in touch with us</h2>
                        <p class="cis-desc">
                            Schedule a complimentary consultation to talk about your needs and explore how the<br>
                            Storehouse Group can support your financial structure, stewardship, and sustainability.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Cards Area -->
            <div class="row cis-cards-row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="cis-card">
                        <div class="cis-icon-box">
                            <svg viewBox="0 0 24 24" class="cis-icon-svg">
                                <path d="M15.05 5A5 5 0 0 1 19 8.95M15.05 1A9 9 0 0 1 23 8.94m-1 7.98v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="cis-card-text">
                            Phone: 408-441-8804<br>
                            Fax: 408-441-8897
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="cis-card">
                        <div class="cis-icon-box">
                            <svg viewBox="0 0 24 24" class="cis-icon-svg">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div class="cis-card-text">
                            info@arrowpackaging.com
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="cis-card">
                        <div class="cis-icon-box">
                            <svg viewBox="0 0 24 24" class="cis-icon-svg">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div class="cis-card-text">
                            2325 Paragon Dr, #20<br>
                            San Jose, CA 95131
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Form Area -->
            <div class="row cis-bottom-row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="cis-img-wrapper">
                        <img src="{{asset('front/images/wasycntct1.png')}}" alt="Contact Us Support Agent" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6  d-flex flex-column justify-content-center">
                    <div class="cis-form-area">
                        <span class="cis-subtitle">Contact Us</span>
                        <h2 class="cis-title">Easy way to Contact us</h2>
                        <form class="cis-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="text" class="cis-input" placeholder="First name*" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="text" class="cis-input" placeholder="Last name*" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="email" class="cis-input" placeholder="Email address*" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="cis-input-group">
                                        <input type="text" class="cis-input" placeholder="Choose subject*" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="cis-input-group cis-msg-group">
                                        <input type="text" class="cis-input" placeholder="Type message*" required>
                                    </div>
                                </div>
                            </div>
                            <div class="cis-checkbox-wrapper">
                                <label class="cis-checkbox-label">
                                    <input type="checkbox" required>
                                    <span class="cis-cb-text">I agree to the terms and conditions</span>
                                </label>
                            </div>
                            <button type="submit" class="cis-submit-btn">Submit now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @endsection