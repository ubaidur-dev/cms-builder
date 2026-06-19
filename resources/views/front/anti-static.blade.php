@extends('front.include.app')

@section('content')
    <!-- Begin: Main Slider -->
    <div class="innerBan innerbncolor">
        <!-- <img src="images/innerbnr1.png" class="w-100" alt=""> -->
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>Anti-Static Bubble Bags</h2>
                        <ul>
                            <li><a href="index.php">Home </a></li>
                            <li><a href="">/</a></li>
                            <li><a href=""> Product</a></li>
                            <li><a href="">/</a></li>
                            <li><a href=""> Anti-Static </a></li>
                            <li><a href="">/</a></li>
                            <li><a href="">Anti-Static Bubble Bags</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->

    <section class="product-details-section ">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="product-image-wrapper"><img src="{{ asset('front/images/antii11.png') }}" alt="Anti-Static Bubble Bags" class="img-fluid w-100"></div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <h1 class="product-title stagger-el">Anti-Static Bubble Bags</h1>
                    <div class="product-description stagger-el">
                        <h3 class="description-heading">Description</h3>
                        <ul class="description-list">
                            <li>Simply insert product, peel tape and seal!</li>
                            <li>Self-seal bubble bags have a 1 1/2" lip and tape seal.</li>
                            <li>Made with high slip 3/16" bubble.</li>
                            <li>Choose between clear and anti-static bubble bags.</li>
                        </ul>
                    </div>
                    <form class="product-form">
                        <div class="form-group stagger-el"><label class="form-label">Item</label><select class="custom-select custom-select-minimal">
                                <option selected>S-4014</option>
                            </select></div>
                        <div class="form-group stagger-el"><label class="form-label">Dimensions</label><select class="custom-select custom-select-minimal">
                                <option selected>10 x 11 1/2"</option>
                            </select></div>
                        <div class="form-group stagger-el"><label class="form-label">Qty/Case</label><select class="custom-select custom-select-minimal">
                                <option selected>250</option>
                            </select></div>
                        <div class="form-group stagger-el"><label class="form-label">Price Per Case</label><select class="custom-select custom-select-minimal">
                                <option selected>$180.00</option>
                            </select></div>
                        <div class="form-group stagger-el"><label class="form-label">Qty</label><select class="custom-select custom-select-minimal">
                                <option selected>25</option>
                            </select></div><button type="button" class="btn btn-dark btn-block btn-add-cart stagger-el">ADD TO CART</button>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <section class="client-sec anitclient">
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

            <div class="swiper-button-next"><i class="far fa-long-arrow-right"></i></div>
            <div class="swiper-button-prev"><i class="far fa-long-arrow-left"></i></div>
        </div>
    </section>


    <section class="product-sec next-product">
        <div class="container">
            <div class="product-top" data-aos="fade-up" data-duration="3000">
                <h3 class="subHead">our products</h3>
                <h2 class="mainHead">Our Premium Products</h2>
            </div>
        </div>
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{ asset('front/images/product9.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>1.5 Mil Poly Tubing</h5>
                            <a href="">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{ asset('front/images/product10.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Tools & Dispensers</h5>
                            <a href="">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{ asset('front/images/product11.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Strapping Kits</h5>
                            <a href="">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{ asset('front/images/product12.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Poly Strapping</h5>
                            <a href="">SHOP NOW</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @endsection