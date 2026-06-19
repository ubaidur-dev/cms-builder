@extends('front.include.app')

@section('content')

    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{ $pageData['banner']['image'] ?? '' }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData['banner']['heading'] ?? '' }}</h2>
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
                        <img src="{{ $pageData['discount']['image']??'' }}" class="img-fluid w-100" alt="Discounted Packaging Bags">
                        <div class="about-arrow-discount-overlay">
                            <div class="discount-percentage">
                                <span class="number">{{ $pageData['discount']['percent']??'' }}</span>
                                {{-- <span class="percent">%</span> --}}
                            </div>
                            <div class="discount-text">
                                {!! $pageData['discount']['linee']?? '' !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 pl-lg-5">
                    <div class="about-arrow-content">
                        <h6 class="about-arrow-subtitle text-uppercase">{{ $pageData['overview']['heading'] ?? '' }}</h6>
                        <h2 class="about-arrow-title">{{ $pageData['overview']['line']??'' }}</h2>
                        <p class="about-arrow-desc">{!! $pageData['overview']['description'] ?? '' !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="videosec" data-aos="fade-up">
        <figure>
            <img src="{{ asset('front/images/videoimg1.png') }}" class="img-fluid" alt="">
            <a href=""><i class="fas fa-play"></i></a>
        </figure>
    </section>

    <section class="client-sec">
        <div class="container">
            <div class="client-top" data-aos="fade-up" data-duration="3000">
                <h3 class="subHead">{{ $homePage['reviews']['heading'] ?? '' }}</h3>
                <h2 class="mainHead">{{ $homePage['reviews']['tag-line'] ?? '' }}</h2>
            </div>
            <div class="row" data-aos="fade-up" data-duration="3000">
                <div class="col-md-12">
                    <div class="swiper clientslider">

                        <div class="swiper-wrapper">
    @if(isset($homePage["customer-reviews"]["_items"]))
        @foreach ($homePage["customer-reviews"]["_items"] as $review)
            <div class="swiper-slide">
                <div class="client-flex">
                    <a href="" class="quote"><i class="fas fa-pause"></i></a>
                    <div class="client-content">
                        {{-- 1. Description - Customer ka Review yahan ayega --}}
                        <p>{!! $review["description"] ?? "" !!}</p>
                        
                        {{-- 2. Heading - Customer ka Name yahan ayega --}}
                        <h5>{{ $review["heading"] ?? "" }}</h5>
                        
                        {{-- Aapki Design ke mutabiq Stars styling --}}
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
        @endforeach
    @endif
</div>
            @if(isset($homePage["services"]["_items"]))
    <div class="row" data-aos="fade-up" data-duration="3000">
        <div class="col-md-12">
            <ul class="client-list">
                @foreach ($homePage["services"]["_items"] as $service)
                    <li>
                        <figure class="client-sub">
                            {{-- Fetching Dynamic Image with fallback --}}
                            <img src="{{ isset($service['image']) ? asset($service['image']) : asset('front/images/client1.webp') }}" 
                                 class="img-fluid" 
                                 alt="{{ $service['heading'] ?? 'service image' }}">
                            
                            {{-- Fetching Dynamic Heading --}}
                            <h5>{{ $service["heading"] ?? "" }}</h5>
                        </figure>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif            <div class="swiper-button-next"><i class="far fa-long-arrow-right"></i></div>
            <div class="swiper-button-prev"><i class="far fa-long-arrow-left"></i></div>
        </div>
    </section>


    @endsection