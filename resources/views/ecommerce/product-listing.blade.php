@extends('front.include.app')
@section('content')
    <div class="innerBan mb-3">
        <img src="{{ $pageData['Banner Vendor']['Background Image'] ?? 'front/images/innerbnr1.png' }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData['Banner Vendor']['Heading'] ?? 'Product Listing' }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="vendorlist-sec">
        <div class="container p-0">
            <div class="toplogin">
                <h3 class="mainHead">{{ $pageData['Explore Products']['Heading'] ?? 'Explore Products' }}</h3>
                <p>{!! $pageData['Explore Products']['Paragraph'] ?? 'Find authentic products for your home or office.' !!}</p>
            </div>
            <div class="listing-main">
                <div class="col-md-3 col-sm-12">
                    <h2>Showing 4 vendors</h2>
                </div>
                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-md-4 col-sm-6">
                            <div class="listing-wrapp">
                                <figure>
                                    <img src="{{ $product->getFirstMediaUrl('products') }}" class="img-fluid"
                                        alt="{{ $product->alt_text ?? $product->name }}">
                                </figure>
                                <div class="listing-overlay">
                                    <div class="listing-content">
                                        <h3>{{ $product->name }}</h3>
                                        <p>{{ $product->short_description ?? 'Featured Product' }}</p>
                                        @if ($product->categories->isNotEmpty())
                                            <a href="javascript:void(0)" class="themeBtn">
                                                {{ $product->categories->first()->name }}
                                            </a>
                                        @endif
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
                                            <h5>4.9 (127 reviews)</h5>
                                        </div>
                                        <ul class="listing-info">
                                            <li><i class="fas fa-map-marker-alt"></i> Store Location</li>
                                            <li>Starting at ${{ number_format($product->sale_price, 2) }}</li>
                                        </ul>
                                        <a href="{{ route('product-details', $product->slug) }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="col-12">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
