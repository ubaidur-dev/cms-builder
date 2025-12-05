@extends('front.include.app')
@section('content')

    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{ asset('front/images/innerbnr1.png') }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12  col-sm-12">
                        <h2>Login</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->

    <section class="contact-inner login-contact">
        <div class="container">

            <div class="row justify-content-center">

                <div class="col-md-6 col-sm-12">
                    <div class="toplogin">
                        <h3 class="mainHead">Welcome Back</h3>
                        <p>Log in to continue your journey with House of Gig.</p>
                    </div>
                    <form class="contactform loginform">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="text" class="form-control" placeholder="demo@gmail.com">
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" class="form-control" placeholder="*******">

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="keepLoggedIn" checked>
                                    <label class="form-check-label" for="keepLoggedIn">
                                        Keep me logged in
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <a href="">Forgot Password</a>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <div class="form-group">
                                    <button class="themeBtn">Log in</button>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <p>Don't have an account? <a href="">Register</a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
