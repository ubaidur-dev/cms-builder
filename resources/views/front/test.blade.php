@php
    use App\Helpers\CmsHelper;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ CmsHelper::getCmsData('home-page', 'Banner Section', ['field' => 'Page Title', 'default' => 'Home Page']) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-banner {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                       url('{{ CmsHelper::getCmsData("home-page", "Banner Section", ["field" => "Background Image"]) }}');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .feature-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .blog-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            height: 100%;
        }
        .blog-image {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                {{ CmsHelper::getCmsData('home-page', 'Header Section', ['field' => 'Site Name', 'default' => 'My Website']) }}
            </a>
        </div>
    </nav>

    @if(CmsHelper::getCmsData('home-page', 'Banner Section', ['check_listable' => false]))

        <section class="hero-banner" style="background-image: url('{{ CmsHelper::getCmsData("home-page", "Banner Section", ["field" => "Banner Image", "default" => "/default-image.jpg"]) }}')">
            <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h1 class="display-4 fw-bold mb-4">
                        {{ CmsHelper::getCmsData('home-page', 'Banner Section', ['field' => 'Banner Heading', 'default' => 'Welcome to Our Website']) }}
                    </h1>

                    @php
                        $descriptions = CmsHelper::getCmsData('home-page', 'Banner Section', [
                            'field' => 'Banner Description',
                            'field_type' => 'multiple',
                            'default' => []
                        ]);
                    @endphp

                    @foreach($descriptions as $description)
                    <p class="lead mb-4">
                        {!! $description !!}
                    </p>
                    @endforeach

                    @php
                        $isButtonMultiple = CmsHelper::getCmsData('home-page', 'Banner Section', [
                            'field' => 'Button Text',
                            'check_multiple' => true
                        ]);
                    @endphp

                    @if(CmsHelper::getCmsData('home-page', 'Banner Section', ['field' => 'Button Text']))
                    <a href="{{ CmsHelper::getCmsData('home-page', 'Banner Section', ['field' => 'Button Link', 'default' => '#']) }}"
                       class="btn btn-primary btn-lg">
                        {{ CmsHelper::getCmsData('home-page', 'Banner Section', ['field' => 'Button Text', 'default' => 'Get Started']) }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    @php
        $featureItems = CmsHelper::getCmsData('home-page', 'Features Section', [
            'field' => 'Feature List',
            'field_type' => 'multiple',
            'default' => []
        ]);
    @endphp

    @if(count($featureItems) > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold">
                        {{ CmsHelper::getCmsData('home-page', 'Features Section', ['field' => 'First Heading', 'default' => 'Our Features']) }}
                    </h2>
                    <p class="lead">
                        {{ CmsHelper::getCmsData('home-page', 'Features Section', ['field' => 'Features Description', 'default' => 'Discover our amazing features']) }}
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach($featureItems as $index => $feature)
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-star fa-2x text-primary"></i>
                            </div>
                            <h5 class="card-title">Feature {{ $index + 1 }}</h5>
                            <p class="card-text">{{ $feature }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @php
        $blogsSection = CmsHelper::getCmsData('home-page', 'Blogs Section', ['get_items' => true]);
    @endphp

    @if($blogsSection && $blogsSection->items->count() > 0)
        <section class="py-5">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="display-5 fw-bold">
                            {{ CmsHelper::getCmsData('home-page', 'Blogs Section', ['field' => 'Section Title', 'default' => 'Latest Blogs']) }}
                        </h2>
                        <p class="lead">
                            {{ CmsHelper::getCmsData('home-page', 'Blogs Section', ['field' => 'Section Description', 'default' => 'Check out our latest articles and news']) }}
                        </p>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($blogsSection->items as $blog)
                    <div class="col-lg-4 col-md-6">
                        <div class="card blog-card">
                            @if($blogImage = CmsHelper::getItemFieldValue($blog, 'Blog Image'))
                            <img src="{{ $blogImage }}" class="card-img-top blog-image" alt="{{ CmsHelper::getItemFieldValue($blog, 'Blog Title') }}">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ CmsHelper::getItemFieldValue($blog, 'Blog Title') }}</h5>
                                <p class="card-text">{{ CmsHelper::getItemFieldValue($blog, 'Blog Excerpt') }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">{{ CmsHelper::getItemFieldValue($blog, 'Publish Date') }}</small>
                                    <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

     @php
        $serviceSection = CmsHelper::getCmsData('home-page', 'Services Section', ['get_items' => true]);
    @endphp


    @if($serviceSection && $serviceSection->items->count() > 0)
        <section class="py-5">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="display-5 fw-bold">
                            {{ CmsHelper::getCmsData('home-page', 'Blogs Section', ['field' => 'Section Title', 'default' => 'Latest Blogs']) }}
                        </h2>
                        <p class="lead">
                            {{ CmsHelper::getCmsData('home-page', 'Blogs Section', ['field' => 'Section Description', 'default' => 'Check out our latest articles and news']) }}
                        </p>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($serviceSection->items as $section)
                    <div class="col-lg-4 col-md-6">
                        <div class="card blog-card">
                            @if($sectionImage = CmsHelper::getItemFieldValue($section, 'Service Image safsa'))
                            <img src="{{ $sectionImage }}" class="card-img-top blog-image" alt="{{ CmsHelper::getItemFieldValue($section, 'Services Heading') }}">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ CmsHelper::getItemFieldValue($section, 'Services Heading') }}</h5>
                                <p class="card-text">{{ CmsHelper::getItemFieldValue($section, 'Services Descripiton') }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">{{ CmsHelper::getItemFieldValue($section, 'Publish Date') }}</small>
                                    <a href="#" class="btn btn-sm btn-outline-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if(CmsHelper::getCmsData('home-page', 'Team Section', ['check_listable' => true]))
    <div class="alert alert-info">
        Team Section is listable (CRUD available)
    </div>
    @endif

    @if(CmsHelper::getCmsData('home-page', 'Features Section', ['field' => 'Feature List', 'check_multiple' => true]))
    <div class="alert alert-warning">
        Feature List field supports multiple values
    </div>
    @endif

    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 {{ CmsHelper::getCmsData('home-page', 'Footer Section', ['field' => 'Copyright Text', 'default' => 'Your Company Name']) }}. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>{{ CmsHelper::getCmsData('home-page', 'Footer Section', ['field' => 'Footer Text', 'default' => 'Made with ❤️']) }}</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
