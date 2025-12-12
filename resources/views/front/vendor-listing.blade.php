@extends('front.include.app')
@section('content')


    <div class="innerBan">
        <img src="{{ $pageData ['Banner Vendor']['Background Image'] ?? 'front/images/innerbnr1.png'}}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData ['Banner Vendor']['Heading'] ?? 'Vendor Listing'}}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="vendorlist-sec">
        <div class="container-fluid p-0">
            <div class="toplogin">
                <h3 class="mainHead">{{ $pageData ['Explore Top Vendors']['Heading'] ?? 'Explore Top Vendors'}}</h3>
                <p>{!! $pageData ['Explore Top Vendors']['Paragraph'] ?? 'Find trusted professionals for your event or special day.'!!}</p>
            </div>
            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <div class="filter-main">
                        <h2>Filters</h2>
                        <form class="filer-form">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select type="text" class="form-control">
                                            <option>All Categories</option>
                                            <option>All Categories</option>
                                            <option>All Categories</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Location</label>
                                        <select type="text" class="form-control">
                                            <option>All Locations</option>
                                            <option>All Locations</option>
                                            <option>All Locations</option>
                                            <option>All Locations</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </form>
                        <div class="range-container">

                            <label>Price Range</label>

                            <div class="slider">
                                <div class="track"></div>

                                <input type="range" id="minSlider" min="0" max="5000" value="0">
                                <input type="range" id="maxSlider" min="0" max="5000" value="5000">
                            </div>

                            <div class="values">
                                <span id="minVal">$0</span>
                                <span id="maxVal">$5000</span>
                            </div>

                        </div>
                        <a href="">Reset Filters</a>
                    </div>
                </div>
                <div class="col-md-8 col-sm-12">
                    <div class="listing-main">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <h2>Showing 4 vendors</h2>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="listing-wrapp">
                                    <figure><img src="{{ asset('front/images/listimg1.png') }}" class="img-fluid" alt=""></figure>
                                    <div class="listing-overlay">
                                        <div class="listing-content">
                                            <h3>Showing 4 vendors</h3>
                                            <p>Sarah Johnson</p>
                                            <a href="" class="themeBtn">Makeup Artist</a>
                                        </div>
                                        <div class="listingcontent">
                                            <div class="listing-flex">
                                                <ul class="listing-items">
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                </ul>
                                                <h5>4.9 (127 reviews)</h5>
                                            </div>
                                            <ul class="listing-info">
                                                <li><i class="fas fa-map-marker-alt"></i>Los Angeles, CA</li>
                                                <li>Starting at $150</li>
                                            </ul>
                                            <a href="{{ route ('front.detail') }}" class="themeBtn">View Profile</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="listing-wrapp">
                                    <figure><img src="{{ asset('front/images/listimg2.png') }}" class="img-fluid" alt=""></figure>
                                    <div class="listing-overlay">
                                        <div class="listing-content">
                                            <h3>Showing 4 vendors</h3>
                                            <p>Sarah Johnson</p>
                                            <a href="" class="themeBtn">Makeup Artist</a>
                                        </div>
                                        <div class="listingcontent">
                                            <div class="listing-flex">
                                                <ul class="listing-items">
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                </ul>
                                                <h5>4.9 (127 reviews)</h5>
                                            </div>
                                            <ul class="listing-info">
                                                <li><i class="fas fa-map-marker-alt"></i>Los Angeles, CA</li>
                                                <li>Starting at $150</li>
                                            </ul>
                                            <a href="" class="themeBtn">View Profile</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="listing-wrapp">
                                    <figure><img src="{{ asset('front/images/listimg3.png') }}" class="img-fluid" alt=""></figure>
                                    <div class="listing-overlay">
                                        <div class="listing-content">
                                            <h3>Showing 4 vendors</h3>
                                            <p>Sarah Johnson</p>
                                            <a href="" class="themeBtn">Makeup Artist</a>
                                        </div>
                                        <div class="listingcontent">
                                            <div class="listing-flex">
                                                <ul class="listing-items">
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                </ul>
                                                <h5>4.9 (127 reviews)</h5>
                                            </div>
                                            <ul class="listing-info">
                                                <li><i class="fas fa-map-marker-alt"></i>Los Angeles, CA</li>
                                                <li>Starting at $150</li>
                                            </ul>
                                            <a href="" class="themeBtn">View Profile</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="listing-wrapp">
                                    <figure><img src="{{ asset('front/images/listimg4.png') }}" class="img-fluid" alt=""></figure>
                                    <div class="listing-overlay">
                                        <div class="listing-content">
                                            <h3>Showing 4 vendors</h3>
                                            <p>Sarah Johnson</p>
                                            <a href="" class="themeBtn">Makeup Artist</a>
                                        </div>
                                        <div class="listingcontent">
                                            <div class="listing-flex">
                                                <ul class="listing-items">
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                    <li><a href=""><i class="fas fa-star"></i></a></li>
                                                </ul>
                                                <h5>4.9 (127 reviews)</h5>
                                            </div>
                                            <ul class="listing-info">
                                                <li><i class="fas fa-map-marker-alt"></i>Los Angeles, CA</li>
                                                <li>Starting at $150</li>
                                            </ul>
                                            <a href="" class="themeBtn">View Profile</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
