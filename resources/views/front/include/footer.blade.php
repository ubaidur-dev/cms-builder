<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="mainHead">sign up for daily updates</h2>
                </div>
                <div class="col-md-6">
                    <form class="footer-form">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="enter your email address">
                                    <button class="themeBtn">sign up</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row justify-content-between">
            <div class="col-md-3">
                <a href="" class="footerlogo">
                    <figure>
                        <img src="{{ asset('front/images/footerlogo.webp') }}" class="img-fluid" alt="">
                    </figure>
                </a>
                <p>House of Gigs is a marketplace that connects users in Atlanta with trusted party planning professionals, offering services from catering to entertainment for seamless event experiences.</p>
            </div>
            <div class="col-md-2">
                <h3>quick links</h3>
                <ul class="footer-list">
                    <li><a href="{{ route('front.index') }}">Home</a></li>
                    <li><a href="{{ route('front.about') }}">About</a></li>
                    <li><a href="{{ route('front.vendors') }}">Vendors</a></li>
                    <li><a href="{{ route('front.how-it-works') }}"> How It Works</a></li>
                    <li><a href="{{ route('front.pricing') }}">Pricing</a></li>
                    <li><a href="{{ route('front.contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h3>Popular Categories</h3>
                <ul class="footer-list">
                    <li><a href="">Bartenders</a></li>
                    <li><a href="">Catering</a></li>
                    <li><a href="">DJs</a></li>
                    <li><a href="">Kids</a></li>
                    <li><a href="">Live Music</a></li>
                    <li><a href=""> Party Planners</a></li>
                    <li><a href="">Photography</a></li>
                    <li><a href="">Speakers</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h3>contact info</h3>
                <ul class="footer-items">
                    <li><a href="">Atlanta, Georgia</a></li>
                    <li><a href=""><span>HouseOfGigs24@Gmail.com</span></a></li>
                </ul>
                <ul class="footer-social">
                    <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href=""><i class="fab fa-instagram"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-12">
                    <p>Copyright © 2025. <a href="">House of Gig.</a> All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- !FOOTER -->

<!-- ALL JS LIBRARIES -->
<script src="{{ asset('front/js/all.min.js') }}"></script>

<!-- CUSTOM JS -->
<script src="{{ asset('front/js/custom.min.js') }}"></script>


</body>

</html>