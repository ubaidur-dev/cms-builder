@extends('front.include.app')
@section('content')
    <section class="profile-sec">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-12">
                    <div class="profile-flex">
                        <div class="profile-overlay">
                            <figure class="profile-img">
                                <img src="{{ asset('front/images/profile1.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="profile-content">
                                <h4>Glamour Studio</h4>
                                <p>Premium services tailored for your special events.</p>
                                <div class="profile-info">
                                    <ul>
                                        <li><a href=""><i class="fas fa-star"></i>4.9 (127 reviews)</a></li>
                                        <li><a href=""><i class="fas fa-map-marker-alt"></i>Los Angeles, CA</a></li>
                                    </ul>
                                    <span>Makeup Artist</span>
                                </div>
                            </div>
                        </div>
                        <figure class="profiel-sub">
                            <img src="{{ asset('front/images/profile2.png') }}" class="img-fluid" alt="">
                            <h5>View Portfolio</h5>
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="studio-sec inner">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-8">
                    <div class="studio-overlay">
                        <div class="studioleft-main">
                            <h3>About Sarah Johnson</h3>
                            <p>Professional makeup artist with over 10 years of experience specializing in bridal and special event makeup. I believe in enhancing
                                natural beauty while creating stunning looks that last all day.</p>
                            <h4>Experience: <span> 10+ years in professional makeup artistry, certified by MAC Cosmetics</span></h4>
                        </div>
                        <h2 class="top-heading">Services Offered</h2>
                        <div class="studioleft-main">
                            <div class="studio-flex">
                                <h3>Bridal Makeup</h3>
                                <h5>$300</h5>
                            </div>
                            <p>Complete bridal makeup with trial session</p>
                            <ul class="studiolist">
                                <li><a href=""><i class="fal fa-check"></i> Trial session included</a></li>
                                <li><a href=""><i class="fal fa-check"></i> Premium products</a></li>
                                <li><a href=""><i class="fal fa-check"></i> Touch-up kit</a></li>
                                <li><a href=""><i class="fal fa-check"></i> Lashes included</a></li>
                            </ul>
                        </div>
                        <div class="studioleft-main">
                            <div class="studio-flex">
                                <h3>Party Makeup</h3>
                                <h5>$150</h5>
                            </div>
                            <p>Glamorous makeup for special occasions</p>
                            <ul class="studiolist">
                                <li><a href=""><i class="fal fa-check"></i> Custom look</a></li>
                                <li><a href=""><i class="fal fa-check"></i> Long-lasting</a></li>
                                <li><a href=""><i class="fal fa-check"></i> Premium products</a></li>
                            </ul>
                        </div>
                        <div class="studioleft-main">
                            <div class="studio-flex">
                                <h3>Airbrush Makeup</h3>
                                <h5>$200</h5>
                            </div>
                            <p>Flawless airbrush makeup for events</p>
                            <ul class="studiolist">
                                <li><a href=""><i class="fal fa-check"></i> HD finish</a></li>
                                <li><a href=""><i class="fal fa-check"></i> Waterproof</a></li>
                                <li><a href=""><i class="fal fa-check"></i> Long-lasting</a></li>
                            </ul>
                        </div>
                        <h2 class="top-heading">Customer Reviews</h2>
                        <div class="studioleft-main">
                            <div class="studio-flex">
                                <h3>Emily Roberts</h3>
                                <ul class="star">
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                </ul>
                            </div>
                            <p>November 29, 2025</p>
                            <h6>Sarah did an amazing job on my wedding day! My makeup looked flawless and lasted all day and night. Highly recommend!</h6>
                        </div>
                        <div class="studioleft-main">
                            <div class="studio-flex">
                                <h3>Jessica Lee</h3>
                                <ul class="star">
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                </ul>
                            </div>
                            <p>November 29, 2025</p>
                            <h6>Professional, talented, and so easy to work with. My makeup was exactly what I wanted!</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="studioright-main">
                        <h3>Basic</h3>
                        <h4>$150</h4>
                        <ul class="studiolist">
                            <li><a href=""><i class="fal fa-check"></i> Party makeup</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Basic products</a></li>
                            <li><a href=""><i class="fal fa-check"></i> 1 hour session</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Touch-up tips</a></li>
                        </ul>
                        <a href="" class="themeBtn">Select Package</a>
                    </div>
                    <div class="studioright-main">
                        <h3>Basic</h3>
                        <h4>$150</h4>
                        <ul class="studiolist">
                            <li><a href=""><i class="fal fa-check"></i> Party makeup</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Basic products</a></li>
                            <li><a href=""><i class="fal fa-check"></i> 1 hour session</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Touch-up tips</a></li>
                        </ul>
                        <a href="" class="themeBtn">Select Package</a>
                    </div>
                    <div class="studioright-main">
                        <h3>Standard</h3>
                        <h4>$250</h4>
                        <ul class="studiolist">
                            <li><a href=""><i class="fal fa-check"></i> Bridal makeup</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Premium products</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Trial session</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Touch-up kit</a></li>
                            <li><a href=""><i class="fal fa-check"></i> Lashes</a></li>
                        </ul>
                        <a href="" class="themeBtn">Select Package</a>
                    </div>
                    <div class="studioright-bottom">
                        <a href="" class="themeBtn">Book Service</a>
                        <div class="studioright-bottombox">
                            <p>Have questions? Contact Sarah Johnson directly to discuss your needs.</p>
                            <a href="" class="themeBtn">Send Message</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
