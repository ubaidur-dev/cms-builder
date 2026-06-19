<!-- MOUSE CURSOR -->
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>

<!-- NAV HEADER -->


<div class="top-bar">
    <div class="container-fluid p-0">
        <div class="row align-items-center">
            <div class="col-md-2">
                <a href="index.php">
                    <img src="{{asset('front/images/logo.webp')}}" alt="img">
                </a>
            </div>
            <div class="col-md-7">
                <form class="top-form">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Search...">
                                <a href="#"><i class="far fa-search"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-3">
                <div class="top-flex">
                    <a href="" class="top-info">{{ \App\Models\Setting::getValue('email', 'info@arrowpackaging.com') }}</a>
                    <ul>
                        <li><a href=""><i class="far fa-user"></i></a></li>
                        <li><a href=""><i class="fal fa-heart"></i></a></li>
                        <li><a href=""><i class="fal fa-shopping-bag"></i></a></li>
                        <li><a href=""><span>Cart(0)</span></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<header>
    <nav class="navbar navbar-expand-lg p-0">
        <div class="container-fluid p-0">
            <li class="nav-item drop-down">
                <a class="nav-link" href="#">Categories</a>
                <ul>
                    <li><a href="">Categories </a></li>
                    <li><a href="">Categories </a></li>
                </ul>
            </li>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="fas fa-bars"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav m-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="{{route('front.index')}}">Home <span class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('front.product')}}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('front.about')}}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('front.contact')}}">Contact Us</a>
                    </li>
                </ul>
                <div class="form-inline">
                    <a href="" class="themeBtn">Contact us</a>
                </div>
            </div>
        </div>
    </nav>
</header>



<!-- ! NAV HEADER -->
@include('front.include.header')

@yield('content')

@include('front.include.footer')

<!-- !FOOTER -->

<!-- ALL JS LIBRARIES -->
<script src="{{ asset('front/js/all.min.js') }}"></script>

<!-- CUSTOM JS -->
<script src="{{ asset('front/js/custom.min.js') }}"></script>

@stack('scripts')

</body>

</html>
