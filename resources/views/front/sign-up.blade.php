@extends('front.include.app')
@section('content')

    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{ asset('front/images/innerbnr1.png') }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 col-sm-12">
                        <h2>Sign Up</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->

    <section class="contact-inner sign-inner">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7  col-sm-12">
                    <div class="toplogin">
                        <h3 class="mainHead">Create Your Account</h3>
                        <p>Join House of Gig and explore the best services.</p>
                    </div>
                    <form class="contactform loginform">
                        <div class="row">
                            <div class="col-md-12  col-sm-12">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" placeholder="John Doe">
                                </div>
                            </div>
                            <div class="col-md-12  col-sm-12">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="text" class="form-control" placeholder="demo@gmail.com">

                                </div>
                            </div>
                            <div class="col-md-12  col-sm-12">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" placeholder="+ 1 (333) 000-0000">

                                </div>
                            </div>
                            <div class="col-md-12  col-sm-12">
                                <div class="form-group">
                                    <label>Password </label>
                                    <input type="text" class="form-control" placeholder="Create a strong password">

                                </div>
                            </div>
                            <div class="col-md-12  col-sm-12">
                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="text" class="form-control" placeholder="Re-enter your password">

                                </div>
                            </div>
                            <div class="col-md-12  col-sm-12">
                                <h3>Select Account Type</h3>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="partyType" id="client" value="client" checked>
                                    <label class="form-check-label" for="client">
                                        Client
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="partyType" id="vendor" value="vendor">
                                    <label class="form-check-label" for="vendor">
                                        Vendor
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12  col-sm-12">
                                <div class="form-group">
                                    <button class="themeBtn">Create Account</button>
                                </div>
                            </div>
                            <div class="col-md-12  col-sm-12">
                                <p>Don't have an account? <a href="">Log In</a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
