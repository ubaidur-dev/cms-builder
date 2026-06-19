@extends('front.include.app')

@section('content')

    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{ $pageData['intro']['image'] ?? '' }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{$pageData['intro']['heading'] ?? ''}}</h2>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="">/</a></li>
                            <li><a href="">Products</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->


    <section class="catalog-display-section py-5">
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar Area -->
                <aside class="col-lg-3 col-md-4 catalog-sidebar-wrap pr-md-4">
                    <!-- Search Bar -->
                    <div class="search-input-group mb-4">
                        <input type="text" class="form-control custom-search-input" placeholder="Search products..." aria-label="Search">
                        <div class="search-icon-wrap">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- Categories -->
                    <h5 class="sidebar-heading mb-3">CATEGORIES</h5>
                    <ul class="sidebar-menu-list">
                        <!-- Expanded Main Category -->
                        <li class="menu-item expanded">
                            <a href="#" class="menu-link toggle-btn">
                                ANTI-STATIC
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 5L5 1L1 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                            <ul class="sub-menu-list">
                                <li><a href="#" class="sub-menu-link">ANTI-STATIC BUBBLE BAGS</a></li>
                                <li><a href="#" class="sub-menu-link">ANTI-STATIC BUBBLE CUSHIONING</a></li>
                                <li><a href="#" class="sub-menu-link">ANTI-STATIC FOAM ROLLS</a></li>
                                <li><a href="#" class="sub-menu-link">ANTI-STATIC FOAM SHEETS</a></li>
                                <li><a href="#" class="sub-menu-link">ANTI-STATIC LOOSE FILL / PACKING PEANUTS</a></li>
                                <!-- Expanded Sub Category -->
                                <li class="expanded">
                                    <a href="#" class="sub-menu-link toggle-btn">
                                        ANTI-STATIC POLY BAGS
                                        <svg class="chevron-icon" width="8" height="5" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9 5L5 1L1 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                    <ul class="sub-sub-menu-list">
                                        <li><a href="#" class="sub-sub-menu-link">FLAT ANTI-STATIC BAGS 4 MIL</a></li>
                                        <li><a href="#" class="sub-sub-menu-link">FLAT ANTI-STATIC BAGS 6 MIL</a></li>
                                        <li><a href="#" class="sub-sub-menu-link">FLAT ANTI-STATIC BAGS 8 MIL</a></li>
                                    </ul>
                                </li>
                                <li><a href="#" class="sub-menu-link">ANTI-STATIC POLY TUBING</a></li>
                                <li><a href="#" class="sub-menu-link">ANTI-STATIC ZIPLOCK BAGS</a></li>
                                <li><a href="#" class="sub-menu-link">STATIC SHIELDING BAGS OPEN END</a></li>
                                <li><a href="#" class="sub-menu-link">STATIC SHIELDING DATA ZIPLOCK</a></li>
                            </ul>
                        </li>

                        <!-- Collapsed Categories -->
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                BAGS
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                BOXES - CORRUGATED
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                CUSHIONING
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                FOAM PLANK/SHEETS
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                MAILING BAGS
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                POLY TUBING
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                STRAPPING
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                TAPE
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                LABELS
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link toggle-btn">
                                MORE
                                <svg class="chevron-icon" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                    </ul>
                </aside>

                <!-- Product Grid Area -->
                <main class="col-lg-9 col-md-8 catalog-grid-wrap">
                    <div class="row product-stagger-group">

                        <!-- Card 1 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd1.png') }}" alt="Anti-Static Bubble Bags" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC BUBBLE BAGS</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd2.png') }}" alt="Anti-Static Bubble Cushioning" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC BUBBLE<br>CUSHIONING</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd3.png') }}" alt="Anti-Static Foam Rolls" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC FOAM ROLLS</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd4.png') }}" alt="Anti-Static Foam Sheets" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC FOAM SHEETS</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd5.png') }}" alt="Anti-Static Loose Fill / Packing Peanuts" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC LOOSE FILL /<br>PACKING PEANUTS</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd6.png') }}" alt="Anti-Static Poly Bags & Tubing" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC POLY BAGS<br>& TUBING</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 7 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd7.png') }}" alt="Anti-Static Poly Tubing" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC POLY TUBING<br>YZ-WARE</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 8 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd8.png') }}" alt="Anti-Static Ziplock Bags" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>ANTI-STATIC ZIPLOCK BAGS</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 9 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd9.png') }}" alt="Static Shielding Bags Open End" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>STATIC SHIELDING BAGS<br>OPEN END</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 10 -->
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                            <div class="visual-product-card">
                                <img src="{{ asset('front/images/pd10.png') }}" alt="Static Shielding Data Ziplock" class="img-fluid card-img">
                                <div class="card-label-badge">
                                    <span>STATIC SHIELDING DATA<br>ZIPLOCK</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </main>
            </div>
        </div>
    </section>


@endsection