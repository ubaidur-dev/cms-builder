@extends('front.include.app')

@section('content')

    <!-- <div class="preLoader">
        <div class="spinner">
            <div class="rect1"></div>
            <div class="rect2"></div>
            <div class="rect3"></div>
            <div class="rect4"></div>
            <div class="rect5"></div>
        </div>
    </div> -->


    <section class="main-sec">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-6">
                    <div class="main-wrapper">
                        <figure class="main-img">
                            <img src="{{asset('front/images/main1.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="main-content">
                            <h3>Custom Boxes</h3>
                            <a href="">View All<i class="far fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="main-wrapper">
                        <figure class="main-img">
                            <img src="{{asset('front/images/main2.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="main-content">
                            <h3>WOODEN CRATES</h3>
                            <a href="">View All<i class="far fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="product-sec">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product1.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>TAPE<span>0 items</span></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product2.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Strapping<span>0 items</span></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product3.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>FOAM PLANK SHEETS<span>0 items</span></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product4.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Cushioning<span>0 items</span></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product5.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Custom Boxes<span>0 items</span></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product6.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Desiccants<span>0 items</span></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product7.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Edge Protectors<span>0 items</span></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-duration="3000">
                    <div class="product-main">
                        <figure class="product-imag">
                            <img src="{{asset('front/images/product8.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-overlay">
                            <a href=""><span>SHOP NOW</span></a>
                            <a href="" class="product-btn">View All</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="choose-sec">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-12" data-aos="fade-up" data-duration="3000">
                    <figure class="choose-img">
                        <img src="{{asset('front/images/choosbg.webp')}}" class="img-fluid" alt="">
                    </figure>
                </div>
            </div>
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
                            <img src="{{asset('front/images/product9.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>1.5 Mil Poly Tubing</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product10.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Tools & Dispensers</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product11.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Strapping Kits</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product12.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Poly Strapping</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product13.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Stretch Film</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product14.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Shrink Wrap</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product15.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Moving Boxes & Supply</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="flip-right" data-duration="3000">
                    <div class="product-wrapper">
                        <figure class="product-img">
                            <img src="{{asset('front/images/product16.webp')}}" class="img-fluid" alt="">
                        </figure>
                        <div class="product-content">
                            <h5>Kraft Paper</h5>
                            <a href="categories.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="categories-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-4" data-aos="fade-right" data-duration="3000">
                    <div class="sticky-box">
                        <div class="categories-main">
                            <form class="categories-form">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Search products…">
                                            <a href="#"><i class="far fa-search"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <h6>Categories</h6>
                            <ul class="categories-list">
                                <li><a href="">Custom Boxes</a></li>
                                <li><a href="">Desiccants</a></li>
                                <li><a href="">Edge Protectors</a></li>
                                <li><a href="">Gloves</a></li>
                                <li><a href="">Honeycomb / Hexacomb Sheets</a></li>
                                <li><a href=""> Knives & Blades</a></li>
                                <li><a href="">Kraft Paper</a></li>
                                <li><a href=""> Mailing Tubes</a></li>
                                <li><a href=""> Moving Boxes & Supply</a></li>
                                <li><a href="">Newsprint</a></li>
                            </ul>
                            <ul class="categories-info">
                                <li>
                                    <figure class="categories-sub">
                                        <img src="{{asset('front/images/categdub1.webp')}}" class="img-fluid" alt="">
                                        <h5>Framed Print Sahara Nightfall<span>$130</span></h5>
                                    </figure>
                                </li>
                                <li>
                                    <figure class="categories-sub">
                                        <img src="{{asset('front/images/categdub2.webp')}}" class="img-fluid" alt="">
                                        <h5>Secret Font Family<span>$50 – $130</span></h5>
                                    </figure>
                                </li>
                                <li>
                                    <figure class="categories-sub">
                                        <img src="{{asset('front/images/categdub3.webp')}}" class="img-fluid" alt="">
                                        <h5>Framed Print Motivation Text<span>$120</span></h5>
                                    </figure>
                                </li>
                                <li>
                                    <figure class="categories-sub">
                                        <img src="{{asset('front/images/categdub4.webp')}}" class="img-fluid" alt="">
                                        <h5>Colorful And Artistic Design Female <br>
                                            Silhouette<span>$50 – $130</span></h5>
                                    </figure>
                                </li>
                                <li>
                                    <figure class="categories-sub">
                                        <img src="{{asset('front/images/categdub5.webp')}}" class="img-fluid" alt="">
                                        <h5>Dark Art Pircture<span>$50 – $130</span></h5>
                                    </figure>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories1.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>products</h6>
                                    <h4>Edge Protectors</h4>
                                    <p>$130</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories2.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>products</h6>
                                    <h4>Mailing Tubes</h4>
                                    <p>$50 - $130</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories3.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>products</h6>
                                    <h4>Strapping Kits</h4>
                                    <p>$120</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories4.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>products</h6>
                                    <h4>Poly Strapping</h4>
                                    <p>$50 - $130</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories5.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>products</h6>
                                    <h4>Stretch Film</h4>
                                    <p>$50 - $130</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories6.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>products</h6>
                                    <h4>Shrink Wrap</h4>
                                    <p>$50 - $130</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories7.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>by Bone Kones</h6>
                                    <h4>3D Art Coffe And Sunflower <br>
                                        Design</h4>
                                    <p>$50 - $130</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories8.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>by Coleny Partet</h6>
                                    <h4>Rose And Blue Ocean</h4>
                                    <p>$120 $80</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="zoom-in" data-duration="3000">
                            <div class="categories-wrapper">
                                <figure class="categories-img img-shine-box is-visible">
                                    <span class="img-shine-layer"></span>
                                    <img src="{{asset('front/images/categories9.webp')}}" class="img-fluid" alt="">
                                </figure>
                                <div class="categories-content">
                                    <h6>by Coleny Partet</h6>
                                    <h4>Bin Boxes</h4>
                                    <p>$160</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{asset('front/images/boximg.webp')}}" class="img-fluid box-img left" alt="">
    </section>

    <section class="client-sec">
        <div class="container">
            <div class="client-top" data-aos="fade-up" data-duration="3000">
                <h3 class="subHead">{{$homePageData['Testimonials Section']['Heading'] ?? ''}}</h3>
                <h2 class="mainHead">{{$homePageData['Testimonials Section']['Tagline'] ?? ''}}</h2>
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