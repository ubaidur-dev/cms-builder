@extends('front.include.app')

@section('content')
    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{asset('front/images/innerbnr1.png')}}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>about us</h2>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="">/</a></li>
                            <li><a href="">About Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->


    <section class="about-arrow-packaging-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="about-arrow-image-wrapper">
                        <img src="{{asset('front/images/aboutimg11.png')}}" class="img-fluid w-100" alt="Discounted Packaging Bags">
                        <div class="about-arrow-discount-overlay">
                            <div class="discount-percentage">
                                <span class="number">20</span>
                                <span class="percent">%</span>
                            </div>
                            <div class="discount-text">
                                Exclusive<br>Discount Live
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 pl-lg-5">
                    <div class="about-arrow-content">
                        <h6 class="about-arrow-subtitle text-uppercase">ABOUT US</h6>
                        <h2 class="about-arrow-title">ARROW PACKAGING, INC.</h2>
                        <p class="about-arrow-desc">
                            Arrow Packaging, Inc., Founded in 1992, we are an established company, with a long history and success record, all attributed to one simple principle - listen to the customer. With over 25 years of experience in the packaging business, Arrow Packaging, Inc., is ready to help you order the right packaging supplies for you and your company's needs.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="videosec" data-aos="fade-up">
        <figure>
            <img src="{{asset('front/images/videoimg1.png')}}" class="img-fluid" alt="">
            <a href=""><i class="fas fa-play"></i></a>
        </figure>
    </section>

    <section class="client-sec">
        <div class="container">
            <div class="client-top" data-aos="fade-up" data-duration="3000">
                <h3 class="subHead">Whatever you need</h3>
                <h2 class="mainHead">What are Our Customers Saying</h2>
            </div>
            <div class="row" data-aos="fade-up" data-duration="3000">
                <div class="col-md-12">
                    <div class="swiper clientslider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="client-flex">
                                    <a href="" class="quote"><i class="fas fa-pause"></i></a>
                                    <div class="client-content">
                                        <p>Lorem ipsum dolor sit amet, consec tetur adipiscing
                                            elitsed eiusmod tempor inci didunt ut labore et
                                            dolore magna aliqua. Ut enim ad mi ven amquis nos
                                            trudrtes ex citation ul amco la boris nisi ut.</p>
                                        <h5>Lory Molwet</h5>
                                        <ul class="client-stars">
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="client-flex">
                                    <a href="" class="quote"><i class="fas fa-pause"></i></a>
                                    <div class="client-content">
                                        <p>Lorem ipsum dolor sit amet, consec tetur adipiscing
                                            elitsed eiusmod tempor inci didunt ut labore et
                                            dolore magna aliqua. Ut enim ad mi ven amquis nos
                                            trudrtes ex citation ul amco la boris nisi ut.</p>
                                        <h5>Josh Hatchinks</h5>
                                        <ul class="client-stars">
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="client-flex">
                                    <a href="" class="quote"><i class="fas fa-pause"></i></a>
                                    <div class="client-content">
                                        <p>Lorem ipsum dolor sit amet, consec tetur adipiscing
                                            elitsed eiusmod tempor inci didunt ut labore et
                                            dolore magna aliqua. Ut enim ad mi ven amquis nos
                                            trudrtes ex citation ul amco la boris nisi ut.</p>
                                        <h5>Henry M. Trivett</h5>
                                        <ul class="client-stars">
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                            <li><a href=""><i class="fas fa-star"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row" data-aos="fade-up" data-duration="3000">
                <div class="col-md-12">
                    <ul class="client-list">
                        <li>
                            <figure class="client-sub">
                                <img src="{{asset('front/images/client1.webp')}}" class="img-fluid" alt="">
                                <h5>Free & Fast Delivery</h5>
                            </figure>
                        </li>
                        <li>
                            <figure class="client-sub">
                                <img src="{{asset('front/images/client2.webp')}}" class="img-fluid" alt="">
                                <h5>Secure Checkout</h5>
                            </figure>
                        </li>
                        <li>
                            <figure class="client-sub">
                                <img src="{{asset('front/images/client3.webp')}}" class="img-fluid" alt="">
                                <h5>Easy Order Tracking</h5>
                            </figure>
                        </li>
                        <li>
                            <figure class="client-sub">
                                <img src="{{asset('front/images/client4.webp')}}" class="img-fluid" alt="">
                                <h5>Maximum Cargo Safety</h5>
                            </figure>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="swiper-button-next"><i class="far fa-long-arrow-right"></i></div>
            <div class="swiper-button-prev"><i class="far fa-long-arrow-left"></i></div>
        </div>
    </section>


    @endsection