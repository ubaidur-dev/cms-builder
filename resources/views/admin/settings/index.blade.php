@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Website Settings</h5>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row g-3">

    <div class="col-lg-6">

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Dashboard Settings</h5>
            </div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Dashboard Title</label>
                    <input type="text" class="form-control" name="dashboard_title"
                        value="{{ \App\Models\Setting::getValue('dashboard_title','Dashboard') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Dashboard Logo</label>
                    <input type="file" class="form-control" name="dashboard_logo" accept="image/*">
                    @php $dashboardLogo = \App\Models\Setting::where('key','dashboard_logo')->first(); @endphp
                    @if($dashboardLogo && $dashboardLogo->getFirstMediaUrl('logos'))
                        <img src="{{ $dashboardLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2" style="max-height:80px;">
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Sidebar Background Color</label>
                    <input type="color" class="form-control form-control-color" name="sidebar_bg_color"
                        value="{{ \App\Models\Setting::getValue('sidebar_bg_color','#2c7be5') }}">
                </div>

            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Footer Settings</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Footer Title</label>
                    <input type="text" class="form-control" name="signup_title"
                        value="{{ \App\Models\Setting::getValue('signup_title', 'sign up for daily updates') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Footer Description</label>
                    <textarea class="form-control" name="footer_description" rows="3">{{ \App\Models\Setting::getValue('footer_description','Default footer content here...') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Contact Heading</label>
                    <input type="text" class="form-control" name="contact_heading"
                        value="{{ \App\Models\Setting::getValue('contact_heading','contact info') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Address</label>
                    <input type="text" class="form-control" name="footer_address"
                        value="{{ \App\Models\Setting::getValue('footer_address','Atlanta, Georgia') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control" name="footer_email"
                        value="{{ \App\Models\Setting::getValue('footer_email','HouseOfGigs24@gmail.com') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Facebook URL</label>
                    <input type="text" class="form-control" name="facebook_url"
                        value="{{ \App\Models\Setting::getValue('facebook_url','#') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Instagram URL</label>
                    <input type="text" class="form-control" name="instagram_url"
                        value="{{ \App\Models\Setting::getValue('instagram_url','#') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Website Copyright</label>
                    <input type="text" class="form-control" name="website_copyright"
                        value="{{ \App\Models\Setting::getValue('website_copyright','Copyright © 2025. <a href=\"\">House of Gig.</a> All rights reserved.') }}">
                </div>

            </div>
        </div>

    </div>

    <div class="col-lg-6">

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Stripe Payment Settings</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stripe Test Key</label>
                    <input type="text" class="form-control" name="stripe_test_key"
                        value="{{ \App\Models\Setting::getValue('stripe_test_key') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stripe Private Test Key</label>
                    <input type="password" class="form-control" name="stripe_private_test_key"
                        value="{{ \App\Models\Setting::getValue('stripe_private_test_key') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stripe Live Secret Key</label>
                    <input type="text" class="form-control" name="stripe_live_secret_key"
                        value="{{ \App\Models\Setting::getValue('stripe_live_secret_key') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stripe Private Live Key</label>
                    <input type="password" class="form-control" name="stripe_private_live_key"
                        value="{{ \App\Models\Setting::getValue('stripe_private_live_key') }}">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="sandbox_mode" value="on"
                        {{ \App\Models\Setting::getValue('sandbox_mode') == 'on' ? 'checked' : '' }}>
                    <label class="form-check-label">Enable Sandbox Mode</label>
                </div>

            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Website Logo Settings</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Website Logo</label>
                    <input type="file" class="form-control" name="website_logo" accept="image/*">
                    @php $websiteLogo = \App\Models\Setting::where('key','website_logo')->first(); @endphp
                    @if($websiteLogo && $websiteLogo->getFirstMediaUrl('logos'))
                        <img src="{{ $websiteLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2" style="max-height:80px;">
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Footer Logo</label>
                    <input type="file" class="form-control" name="footer_logo" accept="image/*">
                    @php $footerLogo = \App\Models\Setting::where('key','footer_logo')->first(); @endphp
                    @if($footerLogo && $footerLogo->getFirstMediaUrl('logos'))
                        <img src="{{ $footerLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2" style="max-height:80px;">
                    @endif
                </div>

            </div>
        </div>

    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="row justify-content-between align-items-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Save Settings</h5>
</div>
                <div class="col-auto">
        <button type="reset" class="btn btn-secondary me-2">Reset</button>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-1"></i> Save Settings
        </button>
    </div>
</div>
        </div>
    </div>
</form>
@endsection
