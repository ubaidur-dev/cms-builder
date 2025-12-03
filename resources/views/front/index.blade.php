@extends('front.include.app')
@section('content')

    <section class="main-slider p-0" id="mainSlider">
        <div class="swiper-container homeSlider">
            <div class="swiper-wrapper">
                @if(isset($pageData['Banner Section']['_items']))
                    @foreach($pageData['Banner Section']['_items'] as $banner)
                        <div class="swiper-slide">
                            <div class="slide-inner bg-image" data-background="{{ $banner['Banner Image'] ?? '' }}">
                                <div class="container">
                                    <div class="row aic">
                                        <div class="col-lg-12">
                                            
                                            <div class="slideOne">
                                                <!-- <h3>Discover, Buy and Celebrate</h3> -->
                                                <h3>{{ $banner['First Heading'] ?? '' }}</h3>
                                                <!-- <h1 data-swiper-parallax="-200">All you in One Platform.</h1> -->
                                                <h1 data-swiper-parallax="-200">{{ $banner['Second Heading'] ?? '' }}</h1>
                                                <!-- <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p> -->
                                                <p data-swiper-parallax="-200">{!! $banner['Banner Description'] ?? '' !!}</p>
                                                <form class="main-form">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control first-control"
                                                                    placeholder="what are you looking for">
                                                                <input type="text" class="form-control" placeholder="location">
                                                                <input type="text" class="form-control" placeholder="date">
                                                                <span>
                                                                    <select type="text" class="form-control">
                                                                        <option> category</option>
                                                                        <option> category</option>
                                                                        <option> category</option>
                                                                    </select>
                                                                    <a href=""><i class="far fa-search"></i></a>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
                {{-- <div class="swiper-slide">
                    <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                        <div class="container">
                            <div class="row aic">
                                <div class="col-lg-12">
                                    <div class="slideOne">
                                        <!-- <h3>Discover, Buy and Celebrate</h3> -->
                                        <h3>Services in United States</h3>
                                        <!-- <h1 data-swiper-parallax="-200">All you in One Platform.</h1> -->
                                        <h1 data-swiper-parallax="-200">All Your Party Needs, One Place</h1>
                                        <!-- <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p> -->
                                        <p data-swiper-parallax="-200">Easily find and book United States best caterers,
                                            DJs, venues, and more—stress-free event planning starts here!</p>
                                        <form class="main-form">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control first-control"
                                                            placeholder="what are you looking for">
                                                        <input type="text" class="form-control" placeholder="location">
                                                        <input type="text" class="form-control" placeholder="date">
                                                        <span>
                                                            <select type="text" class="form-control">
                                                                <option> category</option>
                                                                <option> category</option>
                                                                <option> category</option>
                                                            </select>
                                                            <a href=""><i class="far fa-search"></i></a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                        <div class="container">
                            <div class="row aic">
                                <div class="col-lg-12">
                                    <div class="slideOne">
                                        <!-- <h3>Discover, Buy and Celebrate</h3> -->
                                        <h3>Services in United States</h3>
                                        <!-- <h1 data-swiper-parallax="-200">All you in One Platform.</h1> -->
                                        <h1 data-swiper-parallax="-200">All Your Party Needs, One Place</h1>
                                        <!-- <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p> -->
                                        <p data-swiper-parallax="-200">Easily find and book United States best caterers,
                                            DJs, venues, and more—stress-free event planning starts here!</p>
                                        <form class="main-form">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control first-control"
                                                            placeholder="what are you looking for">
                                                        <input type="text" class="form-control" placeholder="location">
                                                        <input type="text" class="form-control" placeholder="date">
                                                        <span>
                                                            <select type="text" class="form-control">
                                                                <option> category</option>
                                                                <option> category</option>
                                                                <option> category</option>
                                                            </select>
                                                            <a href=""><i class="far fa-search"></i></a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            <!-- <div class="swiper-slide">
                    <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                        <div class="container">
                            <div class="row aic">
                                <div class="col-lg-12">
                                    <div class="slideOne">
                                        <h3>Discover, Buy and Celebrate</h3>
                                        <h1 data-swiper-parallax="-200">All you in One Platform.</h1>
                                        <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p>
                                        <form class="main-form">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control first-control" placeholder="what are you looking for">
                                                        <input type="text" class="form-control" placeholder="location">
                                                        <input type="text" class="form-control" placeholder="date">
                                                        <span>
                                                            <select type="text" class="form-control">
                                                                <option> category</option>
                                                                <option> category</option>
                                                                <option> category</option>
                                                            </select>
                                                            <a href=""><i class="far fa-search"></i></a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                            <div class="container">
                                <div class="row aic">
                                    <div class="col-lg-12">
                                        <div class="slideOne">
                                            <h3>Discover, Buy and Celebrate</h3>
                                            <h1 data-swiper-parallax="-200">All you in One Platform.</h1>
                                            <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p>
                                            <form class="main-form">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control first-control" placeholder="what are you looking for">
                                                            <input type="text" class="form-control" placeholder="location">
                                                            <input type="text" class="form-control" placeholder="date">
                                                            <span>
                                                                <select type="text" class="form-control">
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                </select>
                                                                <a href=""><i class="far fa-search"></i></a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                            <div class="container">
                                <div class="row aic">
                                    <div class="col-lg-12">
                                        <div class="slideOne">
                                            <h3>Discover, Buy and Celebrate</h3>
                                            <h1 data-swiper-parallax="-200">All you in One Platform.</h1>
                                            <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p>
                                            <form class="main-form">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control first-control" placeholder="what are you looking for">
                                                            <input type="text" class="form-control" placeholder="location">
                                                            <input type="text" class="form-control" placeholder="date">
                                                            <span>
                                                                <select type="text" class="form-control">
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                </select>
                                                                <a href=""><i class="far fa-search"></i></a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                            <div class="container">
                                <div class="row aic">
                                    <div class="col-lg-12">
                                        <div class="slideOne">
                                            <h3>Discover, Buy and Celebrate</h3>
                                            <h1 data-swiper-parallax="-200">All you in One Platform.</h1>
                                            <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p>
                                            <form class="main-form">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control first-control" placeholder="what are you looking for">
                                                            <input type="text" class="form-control" placeholder="location">
                                                            <input type="text" class="form-control" placeholder="date">
                                                            <span>
                                                                <select type="text" class="form-control">
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                </select>
                                                                <a href=""><i class="far fa-search"></i></a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                            <div class="container">
                                <div class="row aic">
                                    <div class="col-lg-12">
                                        <div class="slideOne">
                                            <h3>Discover, Buy and Celebrate</h3>
                                            <h1 data-swiper-parallax="-200">All you in One Platform.</h1>
                                            <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p>
                                            <form class="main-form">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control first-control" placeholder="what are you looking for">
                                                            <input type="text" class="form-control" placeholder="location">
                                                            <input type="text" class="form-control" placeholder="date">
                                                            <span>
                                                                <select type="text" class="form-control">
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                </select>
                                                                <a href=""><i class="far fa-search"></i></a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slide-inner bg-image" data-background="{{ asset('front/images/mainBnnr.webp') }}">
                            <div class="container">
                                <div class="row aic">
                                    <div class="col-lg-12">
                                        <div class="slideOne">
                                            <h3>Discover, Buy and Celebrate</h3>
                                            <h1 data-swiper-parallax="-200">All you in One Platform.</h1>
                                            <p data-swiper-parallax="-200">Discover verified vendors, compare instantly, and book with confidence.</p>
                                            <form class="main-form">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control first-control" placeholder="what are you looking for">
                                                            <input type="text" class="form-control" placeholder="location">
                                                            <input type="text" class="form-control" placeholder="date">
                                                            <span>
                                                                <select type="text" class="form-control">
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                    <option> category</option>
                                                                </select>
                                                                <a href=""><i class="far fa-search"></i></a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <section class="brand-sec">
        <div class="container">
            <!-- <h2 class="mainHead">select a category to find the best party planning services</h2> -->
            <h2 class="mainHead">or select a category to find the best party planning services</h2>
            <div class="swiper partySlider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand18.webp') }}"
                                        class="img-fluid" alt="img"></a>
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
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand19.png') }}"
                                        class="img-fluid" alt="img"></a>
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
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand20.webp') }}" class="img-fluid"
                                        alt="img"></a>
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
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand21.webp') }}" class="img-fluid"
                                        alt="img"></a>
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
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand22.webp') }}" class="img-fluid"
                                        alt="img"></a>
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
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand23.webp') }}" class="img-fluid"
                                        alt="img"></a>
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
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand24.webp') }}" class="img-fluid"
                                        alt="img"></a>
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
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand25.png') }}"
                                        class="img-fluid" alt="img"></a>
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

    <section class="services-sec">
        <div class="container">
            <h3 class="subHead">{{ $pageData['Our Platform']['Heading'] ?? 'Our Platform' }}</h3>
            <h2 class="mainHead">{{ $pageData['Our Platform']['Sub Heading'] ?? 'The Vendor Process' }}</h2>

            <div class="row justify-content-center pt-5">

                <!-- 1 -->
                @if(isset($pageData['Our Platform Data']['_items']))
                    @foreach($pageData['Our Platform Data']['_items'] as $platformItem)
                        <div class="col-md-4 mb-5">
                            <div class="services-wrapp">
                                <div class="no">
                                    <h4 class="mainHead">{{ $loop->iteration }}</h4>
                                </div>
                                <figure class="services-imag">
                                    <img src="{{ $platformItem['Image'] ?? asset('front/images/services-placeholder.webp') }}" 
                                        class="img-fluid"  alt="">
                                </figure>
                                <div class="services-content">
                                    <h4>{{ $platformItem['Heading'] ?? '' }}</h4>
                                    <p>{!! $platformItem['Paragraph'] ?? '' !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">1.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services4.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Create Your Profile</h4>
                            <p>Sign up and create a detailed profile showcasing your skills, experience, and portfolio.
                                The more details you provide, the easier it will be for clients to choose your services,
                                whether they’re looking for event planners in United States or trusted wedding planners in
                                United States.</p>
                        </div>
                    </div>
                </div> --}}

                <!-- 2 -->
                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">2.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services5.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>List Your Services</h4>
                            <p>Add your offerings with descriptions, pricing, and availability. Include high-quality photos
                                and videos to attract potential clients searching for wedding planning services or
                                professional party planners.</p>
                        </div>
                    </div>
                </div> --}}

                <!-- 3 -->
                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">3.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services6.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Receive Bookings</h4>
                            <p>Clients can book your services directly through our platform. You’ll get notifications with
                                booking details so you can prepare with ease, ideal for busy United States event planners.
                            </p>
                        </div>
                    </div>
                </div> --}}

                <!-- 4 -->
                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">4.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services7.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Provide Exceptional Service</h4>
                            <p>Deliver with excellence, ensuring a memorable experience for your clients. Positive reviews
                                build your reputation and strengthen your profile among the best party planners in the area.
                            </p>
                        </div>
                    </div>
                </div> --}}

                <!-- 5 -->
                {{-- <div class="col-md-4">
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
                </div> --}}

            </div>
        </div>
    </section>

    <section class="about-sec">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-5">
                    <figure class="about-imag">
                        <img src="{{ $pageData['Bringing Your Celebration to Life']['Image'] ?? 'front/images/aboutimg.webp' }}"
                            class="img-fluid" alt="">
                    </figure>
                </div>
                <div class="col-md-6">
                    <div class="about-content">

                        <h2 class="mainHead">
                            {!!   $pageData['Bringing Your Celebration to Life']['Heading'] ?? 'Bringing Your Celebration to Life' !!}
                        </h2>
                        <p>{!! $pageData['Bringing Your Celebration to Life']['Paragraph'] ??
                            'Your one-stop platform for all party needs, where party planners and 
                                                vendors showcase their services, from entertainment to venues, helping you plan the perfect event with ease. Whether you need trusted United States event planners for corporate functions, expert wedding planners in United States, or reliable vendors for private celebrations, our platform makes it simple to connect with the right professionals.' !!}</p>
                        <ul class="custom-list mt-5">
                            <li>Event Concept & Theme Design</li>
                            <li>Venue Selection & Decoration</li>
                            <li>Catering & Menu Planning</li>
                            <li>Photography & Videography Services</li>
                            <li>Event Staffing & Coordination</li>
                        </ul>

                        <!-- <a href="{{ route('front.about') }}" class="themeBtn">More About Us </a> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-sec about2">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-7">
                    <div class="about-content">
                        <h2 class="mainHead">
                            {{ $pageData['How it Works for Vendor']['Heading'] ?? 'How it Works for Vendor' }}</h2>
                        <p>{!! $pageData['How it Works for Vendor']['Paragraph'] ??
                            'As a service provider, you can subscribe to our platform for free and gain access to a wide client base, marketing tools, and a seamless booking system. This free subscription boosts your visibility, helps grow your business, and ensures a smooth experience for both you and your clients. From wedding planning services to United States event planners, vendors gain exposure and more bookings.
                                                Follow the simple steps to enjoy a hassle-free experience on our platform. For any questions, our support team is here to help.' !!}</p>


                        <h6>"{{ $pageData['How it Works for Vendor']['Sub Heading'] ?? 'Key details you can share about your business' }}"
                        </h6>
                        <ul class="custom-list mt-3">
                            @if(is_array($pageData['How it Works for Vendor']['Points'] ?? null))
                                @foreach($pageData['How it Works for Vendor']['Points'] as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            @else
                                <li>{{ $pageData['How it Works for Vendors']['Points'] ?? '' }}</li>
                            @endif
                        </ul>

                        <!-- <a href="{{ route('front.about') }}" class="themeBtn">More About Us </a> -->
                    </div>
                </div>
                <div class="col-md-5">
                    <figure>
                        <img src="{{ $pageData['How it Works for Vendor']['Image'] ?? 'front/images/works-img.webp' }}"
                            class="img-fluid w-100" alt="">
                    </figure>
                </div>

            </div>
        </div>
    </section>

    <section class="solotuion-sec">
        <div class="container-fluid">
            <h3 class="subHead text-center">{{ $pageData['Discover']['Heading'] ?? 'Discover' }}</h3>
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $pageData['Discover']['Sub Heading'] ?? 'Solutions For Your Party Planning Needs' }}</h2>
            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">

                @if(isset($pageData['Discover Data']['_items']))
                    @foreach($pageData['Discover Data']['_items'] as $discoverItem)
                        <div class="col-md-3">
                            <div class="solotuion-wrapp">

                                <figure class="solotuion-img">
                                    <img src="{{ $discoverItem['Image'] ?? '' }}" 
                                        class="img-fluid" 
                                        alt="{{ $discoverItem['Heading'] ?? '' }}">
                                </figure>

                                <div class="solotuion-content">
                                    <h4>{{ $discoverItem['Heading'] ?? '' }}</h4>
                                </div>

                                <div class="solotuion-position">
                                    <h4>{{ $discoverItem['Heading'] ?? '' }}</h4>
                                    <p>{!! $discoverItem['Paragraph'] ?? '' !!}</p>
                                    <a href="{{ $discoverItem['Button'] ?? '#' }}" class="themeBtn">more details</a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif

                 {{-- <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/sloution1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Arts & Craft Entertainment</h4>
                        </div>
                        <div class="solotuion-position">
                            <!-- <h4>Comedians</h4>
                                <p>Find and review the funniest local <br> comedians for your next event.</p> -->
                            <h4>Arts & Craft Entertainment</h4>
                            <p>Creative activities and hands-on projects.</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/sloution1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Arts & Craft Entertainment</h4>
                        </div>
                        <div class="solotuion-position">
                            <!-- <h4>Comedians</h4>
                                <p>Find and review the funniest local <br> comedians for your next event.</p> -->
                            <h4>Arts & Craft Entertainment</h4>
                            <p>Creative activities and hands-on projects.</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution2.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Comedians</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Comedians</h4>
                            <p>Find and review the funniest local comedians for your next event.</p>
                            <p></p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution3.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Games</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Games</h4>
                            <!-- <p>Find and review the funniest local <br> comedians for your next event.</p> -->
                            <p>Fun, interactive challenges and competitions.</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution4.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Karaoke</h4>
                        </div>
                        <div class="solotuion-position">
                            <!-- <h4>Comedians</h4> -->
                            <h4>Karaoke</h4>
                            <!-- <p>Find and review the funniest local <br> comedians for your next event.</p> -->
                            <p>Sing your favorite songs aloud.</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution5.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Live Performance</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Live Performance</h4>
                            <p>Browse top live performance services to elevate your event with unforgettable entertainment.
                            </p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution6.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Party Buses</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Party Buses</h4>
                            <p>Party bus services offer a fun and convenient way to transport groups for celebrations,
                                featuring mu</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution7.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Party Planners</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Party Planners</h4>
                            <p>Make your next party a hit with our expert party planners who specialize in creating
                                memorable and f</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/sloution8.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Poetry</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Poetry</h4>
                            <p>Expressive words, rhythmic emotions.</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution9.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Theme Parties</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Theme Parties</h4>
                            <p>Trusted theme party services that transform any occasion with customized experiences.</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="solotuion-wrapp">
                        <figure class="solotuion-img">
                            <img src="{{ asset('front/images/solution10.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="solotuion-content">
                            <h4>Venues</h4>
                        </div>
                        <div class="solotuion-position">
                            <h4>Venues</h4>
                            <p>Event spaces for gatherings and celebrations.</p>
                            <a href="" class="themeBtn">more details</a>
                        </div>
                    </div>
                </div> --}}

                <div class="col-md-12">
                    <div class="solution-btn text-center">
                        <a href="" class="themeBtn">View All Solutions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="products-sec">
        <div class="container">
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $pageData['Featured Products']['Heading'] ?? 'Featured Products' }}</h2>
            <div class="row" data-aos="fade-up" data-duration="3000">
                @if(isset($pageData['Featured Products Data']['_items']))
                    @foreach($pageData['Featured Products Data']['_items'] as $product)
                        <div class="col-md-3">
                            <div class="products-wrapp">

                                <figure class="products-img">
                                    <img src="{{ $product['Image'] ?? '' }}" 
                                        class="img-fluid" 
                                        alt="{{ $product['Heading'] ?? 'Product' }}">
                                </figure>

                                <div class="products-content">
                                    <a href="{{ $product['Link'] ?? route('front.vendors') }}">
                                        {{ $product['Heading'] ?? 'Product Name' }}
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product2.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product3.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product4.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    <section class="meet-sec">
        <div class="container">
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $pageData['Meet Our Awesome Team']['Heading'] ?? 'Meet Our Awesome Team' }}</h2>
            <div class="row" data-aos="fade-up" data-duration="3000">

                @if(isset($pageData['Meet Our Awesome Team']['_items']))
                    @foreach($pageData['Meet Our Awesome Team']['_items'] as $member)
                        <div class="col-md-4">
                            <div class="meet-wrapp">

                                <figure class="meet-img">
                                    <img src="{{ $member['Image'] ?? '' }}" class="img-fluid" alt="{{ $member['Name'] ?? 'Team Member' }}">
                                </figure>

                                <div class="meet-content">
                                    <h4>{{ $member['Name'] ?? '' }}</h4>
                                    <ul class="meet-social">
                                        <li><a href="{{ $member['Facebook Link'] ?? '#' }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ $member['Instagram Link'] ?? '#' }}"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="{{ $member['Twitter Link'] ?? '#' }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ $member['Linkedin Link'] ?? '#' }}"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="col-md-4">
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
                </div> --}}
            </div>
        </div>
    </section>

    <section class="feedbak-sec">
        <div class="container">
            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-9">
                    <div class="swiper feedbakslider">
                        <div class="swiper-wrapper">
                            @if(isset($pageData['Feedback From Clients']['_items']))
                                @foreach($pageData['Feedback From Clients']['_items'] as $client)
                                    <div class="swiper-slide">
                                        <div class="feedbak-content">
                                            <h2 class="mainHead">
                                                {{ $client['Heading'] ?? '' }}
                                            </h2>
                                            <p>
                                                {!! $client['Paragraph'] ?? '' !!}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            {{-- <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                                        unknown printer took</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                                        unknown printer took</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                                        unknown printer took</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="feedbak-content">
                                    <h2 class="mainHead">Feedback From Clients</h2>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                                        unknown printer took</p>
                                </div>
                            </div> --}}
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
            <img src="{{ asset('front/images/feedbakimg1.webp') }}" class="img-fluid feedbakimg1" alt="">
            <img src="{{ asset('front/images/feedbakimg2.webp') }}" class="img-fluid feedbakimg2" alt="">
        </div>
    </section>

    <section class="best-sec">
        <div class="container-fluid">
            <div class="best_bg">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-md-5">
                            <h2 class="mainHead">
                                {!! $pageData['Services']['Heading'] ??
                                    'find reliable
                                party planning
                                services in United States
                                area' !!}
                            </h2>
                            <a href="#" class="themeBtn">View All Services</a>
                        </div>
                        <div class="col-md-4">
                            <figure>
                                <img src="{{ $pageData['Services']['Image'] ?? 'front/images/best-right' }}"
                                    alt="img" class="img-fluid">
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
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
