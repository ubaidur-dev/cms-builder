<footer>
    <div class="container">
        <div class="row align-items-center justify-content-between footer-top">
            <div class="col-md-3">
                <a href="">
                    <figure class="footerlogo">
                        <img src="{{asset('front/images/footerlogo.webp')}}" class="img-fluid" alt="">
                    </figure>
                </a>
            </div>
            <div class="col-md-6">
                <h6>Sign up here for insider offers</h6>
                <form class="footer-form">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Your email">
                                <button class="themeBtn">Subscribe</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="row justify-content-between">
            <div class="col-md-3">
                <h2>About us</h2>
                <p>{{ \App\Models\Setting::getValue('footer_description', 'Arrow Packaging, Inc., Founded in 1992, we are an established company.') }}</p>
                <ul class="footer-icon">
                    <li><a href=""><img src="{{asset('front/images/footer1.webp')}}" class="img-fluid" alt="">{{ \App\Models\Setting::getValue('footer_email', 'info@arrowpackaging.com') }}</a>
                    </li>
                    <li><a href=""><img src="{{asset('front/images/footer2.webp')}}" class="img-fluid" alt="">{{ \App\Models\Setting::getValue('footer_phone', '(408) 441-8894') }}</a></li>
                    <li><a href=""><img src="{{asset('front/images/footer3.webp')}}" class="img-fluid" alt="">{{ \App\Models\Setting::getValue('footer_address', '2325 Paragon Dr. #20  San Jose, CA 95131') }}</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h2>QUICK LINKS</h2>
                <ul class="footer-list">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="product.php">Products</a></li>
                    <li><a href="">Sitemap</a></li>
                    <li><a href="">Terms & Conditions</a></li>
                    <li><a href="">Privacy Policy</a></li>
                    <li><a href="">Delivery Rates</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h2>CATEGORY</h2>
                <ul class="footer-list">
                    <li><a href="">Labels</a></li>
                    <li><a href="">More</a></li>
                    <li><a href="">Tape</a></li>
                    <li><a href="">Strapping</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h2>Follow us:</h2>
                <p>{{ \App\Models\Setting::getValue('followup_description', 'Arrow Packaging, Inc., Founded in 1992, we are an established company.') }}</p>
                <ul class="footer-social">
                    <li><a href="{{ \App\Models\Setting::getValue('facebook_url', 'https://www.facebook.com/ahmedraufessaofficial/') }}"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="{{ \App\Models\Setting::getValue('twitter_url', 'https://x.com/ahmed?lang=en') }}"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="{{ \App\Models\Setting::getValue('linkedin_url', 'https://pk.linkedin.com/company/ahmedfoods') }}"><i class="fab fa-linkedin-in"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="row footer-bottom">
            <div class="col-md-6">
                <p>{{ \App\Models\Setting::getValue('website_copyright', 'Copyright © 2025. <a href=\"\">House of Gig.</a> All rights reserved.') }}</p>
            </div>
            <div class="col-md-6">
                <p><a href="">{{ \App\Models\Setting::getValue('designed_developed', 'Designed & Developed by <a href=\"\">House of Gig.</a>') }}</a></p>
            </div>
        </div>
    </div>
</footer>



<!-- ALL JS LIBRARIES -->
<script src="{{asset('front/js/all.min.js')}}"></script>

<!-- CUSTOM JS -->
<script src="{{asset('front/js/custom.min.js')}}"></script>


</body>

</html>