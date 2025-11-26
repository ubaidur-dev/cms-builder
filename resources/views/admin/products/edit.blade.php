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
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Product Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       name="name"
                                       value="{{ old('name', $product->name) }}"
                                       placeholder="Enter product name"
                                       required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    SKU <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('sku') is-invalid @enderror"
                                       name="sku"
                                       value="{{ old('sku', $product->sku) }}"
                                       placeholder="Product SKU"
                                       required>
                                @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Short Description
                                </label>
                                <textarea class="form-control @error('short_description') is-invalid @enderror"
                                          rows="3"
                                          name="short_description"
                                          placeholder="Brief product description">{{ old('short_description', $product->short_description) }}</textarea>
                                @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Description <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control summernote @error('description') is-invalid @enderror"
                                          rows="8"
                                          name="description"
                                          placeholder="Detailed product description"
                                          required>{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Product Variations</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Select Variations
                                </label>
                                <select class="form-control select2-multiple"
                                        id="variation_select"
                                        name="selected_variations[]"
                                        multiple>
                                    <option value="">Select Variations</option>
                                    @foreach($variations as $variation)
                                        <option value="{{ $variation->id }}"
                                            {{ in_array($variation->id, old('selected_variations', $product->variations->pluck('variationOptions.*.variation_id')->flatten()->unique()->toArray())) ? 'selected' : '' }}>
                                            {{ $variation->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">
                                    Select variations that apply to this product (e.g., Size, Color)
                                </small>
                            </div>
                        </div>
                    </div>

                    <div id="variation-options-container" class="mt-4">
                    </div>

                    @if($product->variations->count() > 0)
                    <div class="mt-4">
                        <h6 class="mb-3">Existing Variations</h6>
                        @foreach($product->variations as $index => $variation)
                        <div class="variation-row mb-3 p-3 border rounded">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <h6 class="mb-2">
                                        @foreach($variation->variationOptions as $option)
                                            {{ $option->variation->name }}: {{ $option->value }}
                                            @if(!$loop->last) | @endif
                                        @endforeach
                                    </h6>
                                    <input type="hidden" name="existing_variations[{{ $index }}][id]" value="{{ $variation->id }}">
                                    <input type="hidden" name="existing_variations[{{ $index }}][options]" value="{{ $variation->variationOptions->pluck('id')->implode(',') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">SKU <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control"
                                           name="existing_variations[{{ $index }}][sku]"
                                           value="{{ old('existing_variations.'.$index.'.sku', $variation->sku) }}"
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="form-control"
                                           name="existing_variations[{{ $index }}][price]"
                                           value="{{ old('existing_variations.'.$index.'.price', $variation->price) }}"
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Sale Price (₹)</label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="form-control"
                                           name="existing_variations[{{ $index }}][sale_price]"
                                           value="{{ old('existing_variations.'.$index.'.sale_price', $variation->sale_price) }}"
                                           placeholder="0.00">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Stock <span class="text-danger">*</span></label>
                                    <input type="number"
                                           min="0"
                                           class="form-control"
                                           name="existing_variations[{{ $index }}][stock_quantity]"
                                           value="{{ old('existing_variations.'.$index.'.stock_quantity', $variation->stock_quantity) }}"
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Weight (kg)</label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="form-control"
                                           name="existing_variations[{{ $index }}][weight]"
                                           value="{{ old('existing_variations.'.$index.'.weight', $variation->weight) }}"
                                           placeholder="0.00">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="existing_variations[{{ $index }}][is_active]">
                                        <option value="1" {{ $variation->is_active ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ !$variation->is_active ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="existing_variations[{{ $index }}][manage_stock]"
                                               value="1"
                                               {{ $variation->manage_stock ? 'checked' : '' }}>
                                        <label class="form-check-label">
                                            Manage stock for this variation
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-danger btn-sm remove-variation" data-variation-id="{{ $variation->id }}">
                                        <i class="fas fa-trash me-1"></i> Remove Variation
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <div id="variation-combinations" class="mt-4" style="display: none;">
                        <h6 class="mb-3">New Variation Combinations</h6>
                        <div id="combinations-container">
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Main Image
                                </label>
                                @if($product->main_image)
                                <div class="mb-2">
                                    <img src="{{ $product->main_image }}"
                                         alt="{{ $product->name }}"
                                         class="img-thumbnail"
                                         style="max-height: 150px;">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="remove_main_image"
                                               value="1"
                                               id="remove_main_image">
                                        <label class="form-check-label text-danger" for="remove_main_image">
                                            Remove current image
                                        </label>
                                    </div>
                                </div>
                                @endif
                                <input type="file"
                                       class="form-control @error('main_image') is-invalid @enderror"
                                       name="main_image"
                                       accept="image/*">
                                <small class="form-text text-muted">
                                    Supported formats: JPEG, PNG, GIF, WebP. Maximum file size: 5MB.
                                </small>
                                @error('main_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Gallery Images
                                </label>

                                @if($product->gallery_images->count() > 0)
                                <div class="row mb-3">
                                    @foreach($product->gallery_images as $image)
                                    <div class="col-md-3 mb-2">
                                        <div class="position-relative">
                                            <img src="{{ $image->getUrl() }}"
                                                 alt="Gallery image"
                                                 class="img-thumbnail"
                                                 style="max-height: 100px;">
                                            <div class="form-check position-absolute top-0 start-0 mt-1 ms-1">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="remove_gallery_images[]"
                                                       value="{{ $image->id }}">
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <small class="text-muted d-block mb-2">Check images to remove</small>
                                @endif

                                <input type="file"
                                       class="form-control @error('gallery_images') is-invalid @enderror"
                                       name="gallery_images[]"
                                       accept="image/*"
                                       multiple>
                                <small class="form-text text-muted">
                                    You can select multiple images. Supported formats: JPEG, PNG, GIF, WebP.
                                </small>
                                @error('gallery_images')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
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
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Product Categories <span class="text-danger">*</span>
                        </label>
                        <div class="category-checkboxes" style="max-height: 300px; overflow-y: auto;">
                            @foreach($categories as $category)
                            <div class="form-check mb-2">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="categories[]"
                                       value="{{ $category->id }}"
                                       id="category_{{ $category->id }}"
                                       {{ in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <label class="form-check-label" for="category_{{ $category->id }}">
                                    {{ $category->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @error('categories')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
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
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   value="1"
                                   id="is_active"
                                   {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active Product
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            Inactive products won't be visible on the website.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Featured Product</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_featured"
                                   value="1"
                                   id="is_featured"
                                   {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                Mark as Featured
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            Featured products will be highlighted on the website.
                        </small>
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Base Price ($) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control @error('base_price') is-invalid @enderror"
                                       name="base_price"
                                       value="{{ old('base_price', $product->base_price) }}"
                                       placeholder="0.00"
                                       required>
                                @error('base_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Sale Price ($)
                                </label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control @error('sale_price') is-invalid @enderror"
                                       name="sale_price"
                                       value="{{ old('sale_price', $product->sale_price) }}"
                                       placeholder="0.00">
                                @error('sale_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Shipping</h6>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Weight (kg)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control"
                                       name="weight"
                                       value="{{ old('weight', $product->weight) }}"
                                       placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Length (cm)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control"
                                       name="length"
                                       value="{{ old('length', $product->length) }}"
                                       placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Width (cm)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control"
                                       name="width"
                                       value="{{ old('width', $product->width) }}"
                                       placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Height (cm)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control"
                                       name="height"
                                       value="{{ old('height', $product->height) }}"
                                       placeholder="0.00">
                            </div>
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
                onChange: function(contents, $editable) {
                    $(this).val(contents);
                }
            }
        });

        $('.select2-multiple').select2({
            placeholder: "Select variations",
            allowClear: true
        });

        autoSelectExistingVariations();

        $('#variation_select').on('change', function() {
            const selectedVariations = $(this).val();
            loadVariationOptions(selectedVariations);
        });

        function autoSelectExistingVariations() {
            const existingVariationIds = @json($product->variations->pluck('variationOptions.*.variation_id')->flatten()->unique()->toArray());
            if (existingVariationIds.length > 0) {
                $('#variation_select').val(existingVariationIds).trigger('change');
            }
        }

        function loadVariationOptions(variationIds) {
            if (!variationIds || variationIds.length === 0) {
                $('#variation-options-container').empty();
                $('#variation-combinations').hide();
                return;
            }

            $.ajax({
                url: '{{ route("admin.variations.getOptions") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    variation_ids: variationIds,
                    product_id: '{{ $product->id }}'
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.variations && Array.isArray(response.variations)) {
                        displayVariationOptions(response.variations);
                    } else {
                        console.error('Invalid response format');
                    }
                },
                error: function(xhr) {
                    console.error('Error loading variation options', xhr.responseText);
                }
            });
        }

        function displayVariationOptions(variations) {
            const container = $('#variation-options-container');
            container.empty();

            variations.forEach(variation => {
                const options = variation.active_options || [];

                const variationHtml = `
                    <div class="variation-options-card card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">${variation.name} Options</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                ${options.map(option => `
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input variation-option"
                                                   type="checkbox"
                                                   name="selected_options[]"
                                                   value="${option.id}"
                                                   data-variation-id="${variation.id}"
                                                   data-variation-name="${variation.name}"
                                                   data-option-value="${option.value}"
                                                   data-is-used="${option.is_used}"
                                                   id="option_${option.id}"
                                                   ${option.is_used ? 'checked disabled' : ''}>
                                            <label class="form-check-label ${option.is_used ? 'text-success fw-bold' : ''}" for="option_${option.id}">
                                                ${option.value}
                                                ${option.color ? `<span class="color-indicator ms-2" style="background-color: ${option.color};"></span>` : ''}
                                                ${option.is_used ? '<span class="badge bg-success ms-2">Already Added</span>' : ''}
                                            </label>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                `;
                container.append(variationHtml);
            });

            $(document).off('change', '.variation-option').on('change', '.variation-option', function() {
                generateVariations();
            });
        }

        function generateVariations() {
            const selectedOptions = [];

            $('.variation-option:checked:not(:disabled)').each(function() {
                const optionId = $(this).val();
                const variationId = $(this).data('variation-id');
                const variationName = $(this).data('variation-name');
                const optionValue = $(this).data('option-value');

                selectedOptions.push({
                    option_id: optionId,
                    variation_id: variationId,
                    variation_name: variationName,
                    option_value: optionValue
                });
            });

            if (selectedOptions.length === 0) {
                $('#variation-combinations').hide();
                return;
            }

            displayVariations(selectedOptions);
            $('#variation-combinations').show();
        }

        function displayVariations(selectedOptions) {
            const container = $('#combinations-container');
            container.empty();

            selectedOptions.forEach((option, index) => {
                const variationName = `${option.variation_name}: ${option.option_value}`;

                const variationHtml = `
                    <div class="variation-row mb-3 p-3 border rounded">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <h6 class="mb-2">${variationName}</h6>
                                <input type="hidden" name="variations[${index}][options]" value="${option.option_id}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">SKU <span class="text-danger">*</span></label>
                                <input type="text"
                                       class="form-control"
                                       name="variations[${index}][sku]"
                                       placeholder="Auto-generated"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control"
                                       name="variations[${index}][price]"
                                       value="{{ old('base_price', $product->base_price) }}"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Sale Price (₹)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control"
                                       name="variations[${index}][sale_price]"
                                       placeholder="0.00">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stock <span class="text-danger">*</span></label>
                                <input type="number"
                                       min="0"
                                       class="form-control"
                                       name="variations[${index}][stock_quantity]"
                                       value="0"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control"
                                       name="variations[${index}][weight]"
                                       placeholder="0.00">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="variations[${index}][is_active]">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="variations[${index}][manage_stock]"
                                           value="1"
                                           checked>
                                    <label class="form-check-label">
                                        Manage stock for this variation
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="button" class="btn btn-danger btn-sm remove-new-variation">
                                    <i class="fas fa-trash me-1"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                container.append(variationHtml);
            });

            autoGenerateVariationSKUs();
        }

        function autoGenerateVariationSKUs() {
            const baseSKU = $('input[name="sku"]').val();
            $('.variation-row').each(function(index) {
                const skuInput = $(this).find('input[name*="[sku]"]');
                if (!skuInput.val()) {
                    skuInput.val(baseSKU + '-V' + (index + 1));
                }
            });
        }

        $(document).on('click', '.remove-new-variation', function() {
            const variationRow = $(this).closest('.variation-row');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This variation will be removed!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    variationRow.remove();
                    const optionId = variationRow.find('input[name*="[options]"]').val();
                    $(`input.variation-option[value="${optionId}"]`).prop('checked', false);

                    if ($('#combinations-container').children().length === 0) {
                        $('#variation-combinations').hide();
                    }
                }
            });
        });

        $(document).on('click', '.remove-variation', function() {
            const variationId = $(this).data('variation-id');
            const variationRow = $(this).closest('.variation-row');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This variation will be removed from the product!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    variationRow.find('input, select, textarea').prop('disabled', true);
                    variationRow.append(`<input type="hidden" name="remove_variations[]" value="${variationId}">`);
                    variationRow.hide();

                    const optionIds = variationRow.find('input[name*="[options]"]').val().split(',');
                    optionIds.forEach(optionId => {
                        $(`input.variation-option[value="${optionId}"]`).prop('disabled', false);
                    });
                }
            });
        });

        $('input[name="sku"]').on('blur', function() {
            autoGenerateVariationSKUs();
        });

        const initialVariations = $('#variation_select').val();
        if (initialVariations && initialVariations.length > 0) {
            loadVariationOptions(initialVariations);
        }
    });
</script>
@endpush
