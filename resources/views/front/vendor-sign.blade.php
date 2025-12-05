@extends('front.include.app')
@section('content')


    <!-- Begin: Main Slider -->
    <div class="innerBan">
        <img src="{{ asset('front/images/innerbnr1.png') }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>Vendor Sign Up</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End: Main Slider -->

    <section class="contact-inner vendor-contact">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="toplogin">
                        <h3 class="mainHead">Become a Vendor</h3>
                        <p>Create your vendor profile and start offering services on House of Gig.</p>
                    </div>
                    <form class="contactform loginform">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" placeholder="John Doe">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Business Name</label>
                                    <input type="text" class="form-control" placeholder="Your Business Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="text" class="form-control" placeholder="demo@gmail.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" placeholder="+ 1 (333) 000-0000">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category Selection</label>
                                    <select type="text" class="form-control">
                                        <option>Select a category</option>
                                        <option>Select a category</option>
                                        <option>Select a category</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>City / Location</label>
                                    <input type="text" class="form-control" placeholder="Los Angeles, CA">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>About Your Business (Bio)</label>
                                    <textarea type="text" class="form-control" placeholder="Tell clients about your business, experience, and what makes you unique…"></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Upload Profile Photo</label>
                                    <input type="file" class="form-control file-option" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Portfolio Upload (Optional)</label>
                                    <input type="file" class="form-control file-option" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="text" class="form-control" placeholder="Create a strong password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="text" class="form-control" placeholder="Re-enter your password">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button class="themeBtn">Register as Vendor</button>
                            </div>
                            <div class="col-md-12">
                                <div class="note-box">
                                    <p> <span>Note:</span> Your profile will be reviewed before approval.</p>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <p>Already have an account?<a href="">Log In</a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
