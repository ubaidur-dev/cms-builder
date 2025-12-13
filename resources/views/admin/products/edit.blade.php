@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Edit Product</h5>
                <p class="text-muted mb-0">Update product information</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Products
                </a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Product Information</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Product Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name', $product->name) }}" placeholder="Enter product name" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">SKU *</label>
                            <input type="text" class="form-control @error('sku') is-invalid @enderror"
                                   name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Product SKU" required>
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Short Description</label>
                            <textarea class="form-control @error('short_description') is-invalid @enderror"
                                      rows="3" name="short_description" placeholder="Brief product description">{{ old('short_description', $product->short_description) }}</textarea>
                            @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Description *</label>
                            <textarea class="form-control summernote @error('description') is-invalid @enderror"
                                      rows="8" name="description" placeholder="Detailed product description" required>{{ old('description', $product->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Product Images</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Main Image</label>

                            @if($product->main_image)
                                <div class="mb-2">
                                    <img src="{{ $product->main_image }}" alt="{{ $product->name }}"
                                         class="img-thumbnail" style="max-height: 150px;">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox"
                                               name="remove_main_image" value="1" id="remove_main_image">
                                        <label class="form-check-label text-danger" for="remove_main_image">
                                            Remove current image
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <input type="file" class="form-control @error('main_image') is-invalid @enderror"
                                   name="main_image" accept="image/*">
                            <small class="form-text text-muted">Supported formats: JPEG, PNG, GIF, WebP. Maximum file size: 5MB.</small>
                            @error('main_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Gallery Images</label>

                            @if($product->gallery_images->count() > 0)
                                <div class="row mb-3">
                                    @foreach($product->gallery_images as $image)
                                        <div class="col-md-3 mb-2">
                                            <div class="position-relative">
                                                <img src="{{ $image->getUrl() }}" alt="Gallery image"
                                                     class="img-thumbnail" style="max-height: 100px;">
                                                <div class="form-check position-absolute top-0 start-0 mt-1 ms-1">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="remove_gallery_images[]" value="{{ $image->id }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <small class="text-muted d-block mb-2">Check images to remove</small>
                            @endif

                            <input type="file" class="form-control @error('gallery_images') is-invalid @enderror"
                                   name="gallery_images[]" accept="image/*" multiple>
                            <small class="form-text text-muted">You can select multiple images.</small>
                            @error('gallery_images')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Categories</h6>
                </div>
                <div class="card-body">
                    <label class="form-label fw-bold">Product Categories *</label>
                    <div class="category-checkboxes" style="max-height: 300px; overflow-y: auto;">
                        @include('admin.products.partials.category-tree', [
                            'categories' => $categories,
                            'selected' => old('categories', $product->categories->pluck('id')->toArray())
                        ])
                    </div>
                    @error('categories')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Status</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Product Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   id="is_active" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active Product</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Featured Product</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                                   id="is_featured" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Mark as Featured</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Pricing</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Base Price ($) *</label>
                            <input type="number" step="0.01" min="0" class="form-control @error('base_price') is-invalid @enderror"
                                   name="base_price" value="{{ old('base_price', $product->base_price) }}" required>
                            @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sale Price ($)</label>
                            <input type="number" step="0.01" min="0" class="form-control @error('sale_price') is-invalid @enderror"
                                   name="sale_price" value="{{ old('sale_price', $product->sale_price) }}">
                            @error('sale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Inventory</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-bold">Stock Quantity *</label>
                            <input type="number" min="0" class="form-control @error('stock_quantity') is-invalid @enderror"
                                   name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
                            @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-6">
                            <label class="form-label fw-bold">Weight (kg)</label>
                            <input type="number" step="0.01" min="0" class="form-control"
                                   name="weight" value="{{ old('weight', $product->weight) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="row justify-content-between align-items-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Update Product</h5>
                    <p class="text-muted mb-0">Save changes to this product</p>
                </div>
                <div class="col-auto">
                    <button type="reset" class="btn btn-secondary me-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Product
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('custom-script')
<script>
    $(document).ready(function() {
        // Summernote初始化
        $('.summernote').summernote({
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onChange: function(contents) {
                    $(this).val(contents);
                }
            }
        });

        // 分类折叠功能
        $('.category-toggle').click(function(e) {
            e.preventDefault();
            $(this).find('i').toggleClass('fa-chevron-right fa-chevron-down');
            $(this).next('.category-children').slideToggle();
        });
    });
</script>
@endpush
