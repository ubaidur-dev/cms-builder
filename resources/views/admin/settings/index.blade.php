<!-- resources/views/admin/settings/index.blade.php -->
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

    <div class="row g-0">
        <div class="col-lg-6 pe-lg-2">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Dashboard Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Dashboard Title</label>
                        <input type="text" class="form-control" name="dashboard_title"
                               value="{{ \App\Models\Setting::getValue('dashboard_title', 'Dashboard') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dashboard Logo</label>
                        <input type="file" class="form-control" name="dashboard_logo" accept="image/*">
                        @php
                            $dashboardLogo = \App\Models\Setting::where('key', 'dashboard_logo')->first();
                        @endphp
                        @if($dashboardLogo && $dashboardLogo->getFirstMediaUrl('logos'))
                            <div class="mt-2">
                                <img src="{{ $dashboardLogo->getFirstMediaUrl('logos') }}"
                                     alt="Dashboard Logo" class="img-thumbnail" style="max-height: 80px;">
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Copyright Content</label>
                        <textarea class="form-control" name="dashboard_copyright" rows="3">{{ \App\Models\Setting::getValue('dashboard_copyright', '© 2024 All rights reserved.') }}</textarea>
                        <small class="text-muted">You can use HTML tags like &lt;strong&gt;, &lt;a&gt;, etc.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sidebar Background Color</label>
                        <input type="color" class="form-control form-control-color" name="sidebar_bg_color"
                               value="{{ \App\Models\Setting::getValue('sidebar_bg_color', '#2c7be5') }}">
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Website Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Website Title</label>
                        <input type="text" class="form-control" name="website_title"
                               value="{{ \App\Models\Setting::getValue('website_title', 'My Website') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Website Logo</label>
                        <input type="file" class="form-control" name="website_logo" accept="image/*">
                        @php
                            $websiteLogo = \App\Models\Setting::where('key', 'website_logo')->first();
                        @endphp
                        @if($websiteLogo && $websiteLogo->getFirstMediaUrl('logos'))
                            <div class="mt-2">
                                <img src="{{ $websiteLogo->getFirstMediaUrl('logos') }}"
                                     alt="Website Logo" class="img-thumbnail" style="max-height: 80px;">
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Footer Logo</label>
                        <input type="file" class="form-control" name="footer_logo" accept="image/*">
                        @php
                            $footerLogo = \App\Models\Setting::where('key', 'footer_logo')->first();
                        @endphp
                        @if($footerLogo && $footerLogo->getFirstMediaUrl('logos'))
                            <div class="mt-2">
                                <img src="{{ $footerLogo->getFirstMediaUrl('logos') }}"
                                     alt="Footer Logo" class="img-thumbnail" style="max-height: 80px;">
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Website Copyright</label>
                        <textarea class="form-control" name="website_copyright" rows="3">{{ \App\Models\Setting::getValue('website_copyright', '© 2024 My Website. All rights reserved.') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 ps-lg-2">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Stripe Payment Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Stripe Test Key</label>
                        <input type="text" class="form-control" name="stripe_test_key"
                               value="{{ \App\Models\Setting::getValue('stripe_test_key') }}"
                               placeholder="pk_test_...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stripe Private Test Key</label>
                        <input type="password" class="form-control" name="stripe_private_test_key"
                               value="{{ \App\Models\Setting::getValue('stripe_private_test_key') }}"
                               placeholder="sk_test_...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stripe Live Secret Key</label>
                        <input type="text" class="form-control" name="stripe_live_secret_key"
                               value="{{ \App\Models\Setting::getValue('stripe_live_secret_key') }}"
                               placeholder="pk_live_...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stripe Private Live Key</label>
                        <input type="password" class="form-control" name="stripe_private_live_key"
                               value="{{ \App\Models\Setting::getValue('stripe_private_live_key') }}"
                               placeholder="sk_live_...">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="sandbox_mode"
                                   id="sandbox_mode" value="on"
                                   {{ \App\Models\Setting::getValue('sandbox_mode') === 'on' ? 'checked' : '' }}>
                            <label class="form-check-label" for="sandbox_mode">
                                Enable Sandbox Mode
                            </label>
                        </div>
                        <small class="text-muted">When enabled, Stripe will use test keys instead of live keys.</small>
                    </div>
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
