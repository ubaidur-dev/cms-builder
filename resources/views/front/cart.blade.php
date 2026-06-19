@extends('front.include.app')

@section('content')

    <!-- Begin: Main Slider -->
    <div class="innerBan innerbncolor">
        <!-- <img src="images/innerbnr1.png" class="w-100" alt=""> -->
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>cart</h2>
                        <ul>
                            <li><a href="index.php">Home </a></li>
                            <li><a href="">/</a></li>
                            <li><a href="">cart</a></li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->
    <div class="sc-cart-page-wrapper py-5">
        <div class="container">
            <div class="sc-cart-items-section mb-5">
                <div class="sc-table-header d-flex text-uppercase pb-3 border-bottom">
                    <div class="sc-col-product">Product</div>
                    <div class="sc-col-item text-center">Item#</div>
                    <div class="sc-col-desc text-center">Description</div>
                    <div class="sc-col-qty-case text-center">Qty/Case</div>
                    <div class="sc-col-price text-center">PRICE PER CASE</div>
                    <div class="sc-col-qty text-center">Qty</div>
                    <div class="sc-col-subtotal text-right">Subtotal</div>
                </div>

                <div class="sc-item-row d-flex align-items-center py-4 border-bottom sc-gsap-row">
                    <div class="sc-col-product d-flex align-items-center">
                        <span class="sc-remove-btn mr-3" role="button">&times;</span>
                        <img src="{{ asset('front/images/cart111.png') }}" alt="Product" class="sc-product-img mr-3 rounded">
                        <span class="sc-product-name">Anti-Static Bubble Bags</span>
                    </div>
                    <div class="sc-col-item text-center">
                        <div class="sc-fake-dropdown">ABB10424</div>
                    </div>
                    <div class="sc-col-desc text-center">
                        <div class="sc-fake-dropdown">10 X 14 1/2</div>
                    </div>
                    <div class="sc-col-qty-case text-center">
                        <div class="sc-fake-dropdown">500</div>
                    </div>
                    <div class="sc-col-price text-center">
                        <div class="sc-fake-dropdown">$141.50</div>
                    </div>
                    <div class="sc-col-qty text-center">
                        <div class="sc-fake-qty-selector">
                            <span class="sc-qty-minus">&lt;</span>
                            <span class="sc-qty-val">1</span>
                            <span class="sc-qty-plus">&gt;</span>
                        </div>
                    </div>
                    <div class="sc-col-subtotal text-right font-weight-bold sc-price-text">
                        $151.50
                    </div>
                </div>

                <div class="sc-cart-actions d-flex justify-content-between align-items-center mt-4 sc-gsap-row">
                    <div class="sc-coupon-group d-flex">
                        <input type="text" class="form-control sc-input-pill border-0 mr-3" placeholder="Coupon code">
                        <button class="btn sc-btn-outline-pill">Apply coupon</button>
                    </div>
                    <button class="btn sc-btn-outline-pill">Update cart</button>
                </div>
            </div>

            <div class="sc-cart-totals-section sc-gsap-row">
                <h5 class="sc-totals-title mb-4">CART TOTALS</h5>

                <div class="sc-totals-table">
                    <div class="sc-totals-row d-flex py-3 border-bottom">
                        <div class="sc-totals-label">Subtotal</div>
                        <div class="sc-totals-value">$113</div>
                    </div>
                    <div class="sc-totals-row d-flex py-3 border-bottom">
                        <div class="sc-totals-label">Shipping</div>
                        <div class="sc-totals-value sc-shipping-details">
                            <div>Flat rate: $150</div>
                            <div>Shipping to <strong>CA</strong>.</div>
                            <a href="#" class="sc-change-address-link">Change address</a>
                        </div>
                    </div>
                    <div class="sc-totals-row d-flex py-3 border-bottom align-items-center">
                        <div class="sc-totals-label">Total</div>
                        <div class="sc-totals-value sc-total-price font-weight-bold">$161.50</div>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn sc-btn-outline-pill">Proceed to checkout</button>
                </div>
            </div>
        </div>
    </div>

@endsection