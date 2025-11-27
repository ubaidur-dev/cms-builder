

@extends('front.include.app')
@section('content')
    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{ asset('front/images/innerbnr1.png') }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>about </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->



    <!-- <section class="about-sec">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-5">
                    <figure class="about-imag">
                        <img src="{{ asset('front/images/aboutimg.webp') }}" class="img-fluid" alt="">
                    </figure>
                </div>
                <div class="col-md-7">
                    <div class="about-content">
                        <h3 class="subHead">about us</h3>
                        <h2 class="mainHead">House of Gigs</h2>
                        <p>Welcome to House of Gigs, your premier destination for all your
                            entertainment and party planning services! Whether you’re planning
                            a wedding, a corporate event, a private party, or any other special
                            occasion, we’ve got you covered.</p>
                        <p>At House of Gigs, we believe that every event deserves the perfect entertainment. That’s why we’ve brought together a diverse and talented roster of bands, singers, DJs, party planners, and more to make your occasion unforgettable. Our mission is to take the stress out of event planning by providing a seamless and enjoyable booking experience.</p>
                        <ul class="houselist">
                            <li><i class="fas fa-star"></i> Expert party planners to help you create the perfect atmosphere.</li>
                            <li><i class="fas fa-star"></i> Hassle-free booking and wedding planning services from start to finish.</li>
                            <li><i class="fas fa-star"></i> A wide selection of live bands, solo artists, DJs, and more for every taste and style.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <section class="about-sec">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-5">
                    <figure class="about-imag">
                        <img src="{{ asset('front/images/aboutimg.webp') }}" class="img-fluid" alt="">
                    </figure>
                </div>
                <div class="col-md-6">
                    <div class="about-content">
                        <!-- <h3 class="subHead">about us</h3> -->
                        <!-- <h2 class="mainHead">House of Gigs</h2> -->
                        <h2 class="mainHead">About Us</h2>
                        <!-- <p>Welcome to House of Gigs, your premier destination for all your
                            entertainment and party planning services! Whether you’re planning
                            a wedding, a corporate event, a private party, or any other special
                            occasion, we’ve got you covered.</p>
                        <p>At House of Gigs, we believe that every event deserves the perfect
                            entertainment. That’s why we’ve brought together a diverse and
                            talented roster of bands, singers, DJs, party planners, and more to
                            make your occasion unforgettable. Our mission is to take the stress
                            out of event planning by providing a seamless and enjoyable booking
                            experience.</p> -->
                        <p>Welcome to House of Gigs, your premier destination for all your entertainment and party planning services! Whether you’re planning a wedding, a corporate event, a private party, or any other special occasion, we’ve got you covered.</p>
                        <p>At House of Gigs, we believe that every event deserves the perfect entertainment. That’s why we’ve brought together a diverse and talented roster of bands, singers, DJs, party planners, and more to make your occasion unforgettable. Our mission is to take the stress out of event planning by providing a seamless and enjoyable booking experience.</p>
                        <ul class="custom-list mt-5">
                            <li>Expert party planners to help you create the perfect atmosphere.</li>
                            <li>Hassle-free booking and wedding planning services from start to finish.</li>
                            <li>A wide selection of live bands, solo artists, DJs, and more for every taste and style.</li>
                        </ul>

                        <!-- <a href="{{ route('front.about') }}" class="themeBtn">More About Us </a> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-sec">
        <div class="container">
            <h3 class="subHead">Easy Steps to Create Your Perfect Event</h3>
            <h2 class="mainHead">The Client Process</h2>

            <div class="row justify-content-center pt-5">

                <!-- 1 -->
                <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">1.</h4>
                        </div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/client1.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Explore Services</h4>
                            <p>Browse through a wide range of entertainment services offered by talented individuals. Whether you need a musician for your event, a photographer for a photoshoot, or a magician for a party, you’ll find it all in one place with trusted Atlanta event planners.</p>
                        </div>
                    </div>
                </div>

                <!-- 2 -->
                <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">2.</h4>
                        </div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/client2.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Select Your Service</h4>
                            <p>Once you find a service that meets your needs, click on it to view more details, including availability, pricing, and reviews from other clients. This makes it easy to compare options, from wedding planners in United States to DJs and photographers.</p>
                        </div>
                    </div>
                </div>

                <!-- 3 -->
                <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">3.</h4>
                        </div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/client3.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Book with Ease</h4>
                            <p>Choose your preferred date and time, and book the service directly through our platform. You’ll receive a confirmation email with all the necessary details.</p>
                        </div>
                    </div>
                </div>

                <!-- 4 -->
                <div class="col-md-4 mb-5">
                    <div class="services-wrapp ">
                        <div class="no">
                            <h4 class="mainHead">4.</h4>
                        </div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/client4.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Enjoy Your Event</h4>
                            <p>Sit back and enjoy the entertainment provided by our skilled service providers. After your event, don’t forget to leave a review to help others make informed decisions when choosing event planners in United States.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 5 -->
                <!-- <div class="col-md-4">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">5.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services8.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Get Paid</h4>
                            <p>Clients pay providers directly for services rendered, ensuring fast and hassle-free
                                payments.</p>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>
    </section>

    <section class="mission">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/mission1.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="mission-content">
                            <h4>Missions</h4>
                            <p>Our mission is to provide a seamless and convenient platform that connects event planners with trusted vendors, offering everything needed to create unforgettable celebrations. We aim to simplify the event planning process, making it easy to find high-quality services and vendors who bring your vision to life, from entertainment to venues and beyond.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/mission2.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="mission-content">
                            <h4>Vision</h4>
                            <p>To become the leading online marketplace for event planning, where every celebration, big or small, is made easier and more memorable. We strive to empower wedding planners in United States and professional party planners with a wide range of reliable vendors, fostering creativity, connection, and exceptional experiences for every occasion.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/mission3.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="mission-content">
                            <h4>Values</h4>
                            <p>Our values focus on quality, convenience, creativity, trust, and customer satisfaction. We connect clients with reliable vendors, making event planning easy and seamless. We encourage creativity while ensuring trust and professionalism, delivering exceptional experiences for every celebration.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-sec p-5">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-7">
                    <div class="about-content">
                        <!-- <h3 class="subHead">about us</h3> -->
                        <!-- <h2 class="mainHead">House of Gigs</h2> -->
                        <h2 class="mainHead">Your Go-To Platform for Event Planning Services in Atlanta</h2>
                        <p>We are tailored specifically for event planners in United States, offering a variety of options to make your event unforgettable. Our platform features services like event concept design, venue selection, catering, photography, and more, all provided by trusted local vendors. Whatever your celebration needs, from wedding planners in United States to corporate event support, we’ve got you covered!</p>

                        <ul class="custom-list mt-3">
                            <li> Event Concept & Theme Design</li>
                            <li>Catering & Menu Planning</li>
                            <li>Photography & Videography Services</li>
                            <li>Entertainment & DJs</li>
                            <li>Lighting & AV Equipment</li>
                            <li>And more</li>
                        </ul>

                        <!-- <a href="{{ route('front.about') }}" class="themeBtn">More About Us </a> -->
                    </div>
                </div>
                <div class="col-md-5">
                    <figure>
                        <img src="{{ asset('front/images/aboutimg.png') }}" class="img-fluid w-100" alt="">
                    </figure>
                </div>

            </div>
        </div>
    </section>

    <!-- <section class="services-sec">
        <div class="container">
            <div class="row" data-aos="fade-up" data-duration="3000">
                <div class="col-md-4">
                    <div class="services-wrapp">
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <div>
                                <h4>Our Vision</h4>
                                <p>To build a platform that is not justed based in Atlanta, but available across the United States and eventually worldwide - making entertainment accessible to everyone, everywhere.
                                </p>
                            </div>
                            <a href="#">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services-wrapp">
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <div>
                                <h4>Our Mission</h4>
                                <p>To simplify the process of recovering and booking by offering and booking entertainment by offering a diverse, user-friendly space for customers, while helping vendors exposure and grow their business.</p>
                            </div>
                            <a href="#">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services-wrapp">
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <div>
                                <h4>Main Message </h4>
                                <p>No matter where you are or what you’re planning, we bring entertainment to your fingertips-easy, personalized, and unforgettable.</p>
                            </div>
                            <a href="#">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->



    <!-- <section class="brand-sec">
        <div class="container">
            <h2 class="mainHead">select a category to find the best party planning services</h2>
            <div class="swiper partySlider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand1.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Caterers</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand2.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>DJs</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand3.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Kids entertainment</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand4.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Live music</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand5.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Live music</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand6.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Photographers</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand7.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Venues</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand8.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Speakers</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand9.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Bartenders</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand10.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Arts and crafts entertainment</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand11.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Comedians</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand12.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Games</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand13.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Karaoke</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand14.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Live performances</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand15.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Party buses</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand16.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Party themes (for adults and kids)</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand17.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Poetry</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper-button-prevs party-prev">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="swiper-button-nexts party-next">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
    </section> -->

    <section class="brand-sec">
        <div class="container">
            <!-- <h2 class="mainHead">select a category to find the best party planning services</h2> -->
            <h2 class="mainHead">or select a category to find the best party planning services</h2>
            <div class="swiper partySlider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand18.webp') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <!-- <h5>Caterers</h5> -->
                                <h5>Bartenders</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand19.png') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Catering</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand20.webp') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>DJs</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand21.webp') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Kids</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand22.webp') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Live Music</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand23.webp') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <!-- <h5>Photographers</h5> -->
                                <h5>Party Planners</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand24.webp') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <!-- <h5>Venues</h5> -->
                                <h5>Photography</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand25.png') }}" class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <!-- <h5>Speakers</h5> -->
                                <h5>Speakers</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand9.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Bartenders</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand10.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Arts and crafts entertainment</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand11.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Comedians</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand12.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Games</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand13.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Karaoke</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand14.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Live performances</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand15.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Party buses</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand16.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Party themes (for adults and kids)</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <img src="{{ asset('front/images/brand17.png') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="brand-content">
                                <h5>Poetry</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>

            <div class="swiper-button-prevs party-prev">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="swiper-button-nexts party-next">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
    </section>

    <section class="meet-sec">
        <div class="container">
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">Meet Our Awesome Team</h2>
            <div class="row" data-aos="fade-up" data-duration="3000">
                <div class="col-md-4">
                    <div class="meet-wrapp">
                        <figure class="meet-img">
                            <img src="{{ asset('front/images/meet1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="meet-content">
                            <h4>Anna Green</h4>
                            <ul class="meet-social">
                                <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="meet-wrapp">
                        <figure class="meet-img">
                            <img src="{{ asset('front/images/meet2.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="meet-content">
                            <h4>James Franklin</h4>
                            <ul class="meet-social">
                                <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="meet-wrapp">
                        <figure class="meet-img">
                            <img src="{{ asset('front/images/meet3.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="meet-content">
                            <h4>Sarah Grant </h4>
                            <ul class="meet-social">
                                <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="feedbak-sec">
        <div class="container">
            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-9">
                    <div class="swiper feedbakslider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
            <img src="{{ asset('front/images/feedbakimg1.webp') }}" class="img-fluid feedbakimg1" alt="">
            <img src="{{ asset('front/images/feedbakimg2.webp') }}" class="img-fluid feedbakimg2" alt="">
        </div>
    </section>

    <section class="dj">
        <div class="dj_text">
            <h3 class="subHead">Search for a wide variety of services</h3>
            <h2 class="mainHead">Easily Find Trusted Vendors for Your Event Needs</h2>
            <p>Our user-friendly platform makes it simple to browse, compare, and book entertainment services with just a few clicks.</p>
            <a href="javascript:;" class="themeBtn">FIND HELP FOR YOUR PARTY</a>
        </div>
    </section>

    <section class="contact-sec">
        <div class="container">
            <div class="contact-top" data-aos="fade-up" data-duration="3000">
                <h2 class="mainHead">Create Your Event</h2>
                <p>Fill out the form below to publish your event</p>
            </div>
            <form class="contact-form" data-aos="fade-up" data-duration="3000">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Event Name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Description">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="date" class="form-control" placeholder="Event Date & Time">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Location">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="file" class="form-control" placeholder="Upload Image">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Ticket Info">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h5>Organizer Info:</h5>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="Name">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="email">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="Phone Number">
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <button class="themeBtn">Publish Event</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection