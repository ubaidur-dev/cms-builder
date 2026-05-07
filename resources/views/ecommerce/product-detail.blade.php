@extends('front.include.app')

@section('content')
    <section class="product-detail-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="product-image-wrapper p-3 border rounded bg-white shadow-sm">
                        <figure class="main-image mb-3">
                            <img src="{{ $product->getFirstMediaUrl('products') ?: asset('front/images/placeholder.png') }}"
                                class="img-fluid w-100 rounded" alt="{{ $product->name }}" id="mainProductImage">
                        </figure>
                        @if ($product->getMedia('products')->count() > 1)
                            <div class="d-flex gap-2 overflow-auto">
                                @foreach ($product->getMedia('products') as $media)
                                    <img src="{{ $media->getUrl() }}" class="img-thumbnail"
                                        style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                                        onclick="document.getElementById('mainProductImage').src='{{ $media->getUrl() }}'">
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ps-md-4">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent p-0 mb-2">
                                <li class="breadcrumb-item">Shop</li>
                                <li class="breadcrumb-item active">{{ $product->categories->first()->name ?? 'General' }}
                                </li>
                            </ol>
                        </nav>
                        <h1 class="h2 font-weight-bold">{{ $product->name }}</h1>
                        <p class="text-muted mb-2">SKU: <span class="text-dark">{{ $product->sku }}</span></p>
                        <div class="d-flex align-items-center mb-3">
                            <div class="text-warning mr-2 small">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="text-muted small">(4.9 / 127 reviews)</span>
                        </div>
                        <h3 class="mb-4">
                            <span id="currentPrice" class="text-success font-weight-bold">
                                ${{ number_format($product->sale_price ?? $product->base_price, 2) }}
                            </span>
                            @if ($product->sale_price && $product->sale_price < $product->base_price)
                                <del class="text-muted ml-2 small"
                                    id="oldPrice">${{ number_format($product->base_price ?? $product->price, 2) }}</del>
                            @endif
                        </h3>
                        <div class="mb-4">
                            <h6 class="font-weight-bold">Summary</h6>
                            <p class="text-muted">{{ $product->short_description }}</p>
                        </div>
                        <hr>
                        @if ($product->variations->isNotEmpty())
                            <div class="variations-wrapper my-4" id="variation-container">
                                @php
                                    $attributes = $product->variations->flatMap->variationOptions
                                        ->map(fn($option) => $option->attribute)
                                        ->filter()
                                        ->unique('id')
                                        ->values();
                                @endphp
                                @foreach ($attributes as $index => $attribute)
                                    <div class="mb-4 variation-group" data-index="{{ $index }}">
                                        <h6 class="font-weight-bold small text-uppercase">
                                            Select {{ $attribute->name }}
                                        </h6>
                                        <div class="d-flex flex-wrap gap-2 attribute-options"
                                            data-attribute-id="{{ $attribute->id }}">
                                            @if ($index === 0)
                                                @foreach ($product->variations->flatMap->variationOptions->where('variation_id', $attribute->id)->unique('id') as $option)
                                                    <div class="variation-item">
                                                        <input type="radio" name="attr_{{ $attribute->id }}"
                                                            id="opt_{{ $option->id }}" value="{{ $option->id }}"
                                                            class="btn-check d-none variation-selector"
                                                            data-index="{{ $index }}">
                                                        <label for="opt_{{ $option->id }}"
                                                            class="btn btn-outline-dark px-3 py-2">
                                                            {{ $option->value }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p class="text-muted small italic">
                                                    Please select {{ $attributes[$index - 1]->name }} first
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <div class="stock-status mb-4">
                            <strong>Availability:</strong>
                            <span id="stockLabel"
                                class="{{ $product->stock_quantity > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $product->stock_quantity > 0 ? 'In Stock (' . $product->stock_quantity . ')' : 'Out of Stock' }}
                            </span>
                        </div>
                        <form action="{{ route('cart.add') }}" method="POST" class="d-flex align-items-center gap-3">
                            @csrf
                            <input type="hidden" name="product_variation_id" id="selected-variation-id" value="">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="quantity-input" style="width: 100px;">
                                <input type="number" name="qty" id="quantity-input" value="1" min="1"
                                    max="{{ $product->stock_quantity }}" class="form-control">
                            </div>
                            <button type="submit" id="add-to-cart-btn"
                                class="themeBtn border-0 py-2 px-5 ml-2 {{ $product->variations->isNotEmpty() ? 'disabled' : '' }}"
                                {{ $product->variations->isNotEmpty() ? 'disabled' : '' }}>
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-12">
                    <ul class="nav nav-tabs" id="productTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold" id="desc-tab" data-toggle="tab" href="#desc"
                                role="tab">Specifications & Description</a>
                        </li>
                    </ul>
                    <div class="tab-content border border-top-0 p-4 bg-white shadow-sm rounded-bottom"
                        id="productTabContent">
                        <div class="tab-pane fade show active" id="desc" role="tabpanel">
                            {!! $product->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .variation-label {
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s ease;
            border: 1px solid #ddd;
        }

        .btn-check:checked+.variation-label {
            background-color: #000;
            color: #fff;
            border-color: #000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .disabled-option {
            opacity: 0.4;
            text-decoration: line-through;
            cursor: not-allowed;
            background-color: #f8f9fa;
        }

        .themeBtn {
            background: #dc3545;
            color: #fff;
            border-radius: 4px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }

        .themeBtn:hover {
            background: red;
            color: #fff;
            transform: translateY(-1px);
        }

        .themeBtn.disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        #variation-container .btn-outline-dark {
            color: #333;
            background-color: transparent;
            border-color: #333;
            transition: all 0.3s ease;
        }

        #variation-container .btn-outline-dark:hover {
            background-color: #f8f9fa;
            border-color: #333;
            color: #333;
        }

        #variation-container .variation-item .btn-check:checked+label.btn-outline-dark {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #ffffff !important;
            box-shadow: 0 0 5px rgba(220, 53, 69, 0.5);
        }
    </style>

    @push('scripts')
        <script>
            $(document).ready(function() {
                const variations = @json($product->variations->load('variationOptions'));

                $(document).on('change', '.variation-selector', function() {
                    const $this = $(this);
                    const currentIndex = parseInt($this.data('index'));
                    const nextGroup = $(`.variation-group[data-index="${currentIndex + 1}"]`);

                    $(`.variation-group`).each(function() {
                        if (parseInt($(this).data('index')) > currentIndex) {
                            $(this).find('.attribute-options').html(
                                '<p class="text-muted small">Please select previous option</p>');
                        }
                    });

                    let selectedOptionIds = [];
                    $('.variation-selector:checked').each(function() {
                        selectedOptionIds.push(parseInt($(this).val()));
                    });

                    const availableVariations = variations.filter(v => {
                        const vOptionIds = v.variation_options.map(o => o.id);
                        return selectedOptionIds.every(id => vOptionIds.includes(id));
                    });

                    if (nextGroup.length > 0) {
                        const nextAttrContainer = nextGroup.find('.attribute-options');
                        const nextAttrId = nextAttrContainer.data('attribute-id');

                        let validOptions = [];
                        availableVariations.forEach(v => {
                            v.variation_options.forEach(opt => {
                                if (opt.variation_id === nextAttrId) validOptions.push(opt);
                            });
                        });

                        const uniqueOptions = [...new Map(validOptions.map(item => [item.id, item])).values()];

                        let html = '';
                        uniqueOptions.forEach(opt => {
                            html += `
                            <div class="variation-item">
                                <input type="radio" name="attr_${nextAttrId}" id="opt_${opt.id}" value="${opt.id}" 
                                       class="btn-check d-none variation-selector" data-index="${currentIndex + 1}">
                                <label for="opt_${opt.id}" class="btn btn-outline-dark px-3 py-2">${opt.value}</label>
                            </div>`;
                        });
                        nextAttrContainer.html(html);
                    }

                    if (availableVariations.length === 1 && selectedOptionIds.length === $('.variation-group')
                        .length) {
                        const match = availableVariations[0];
                        $('#selected-variation-id').val(match.id);
                        $('#currentPrice').text('$' + parseFloat(match.sale_price || match.price).toFixed(2));
                        const maxStock = parseInt(match.stock_quantity);
                        $('#quantity-input').attr('max', maxStock).val(maxStock > 0 ? 1 : 0);
                        const stockStatus = match.stock_quantity > 0 ?
                            `In Stock (${match.stock_quantity})` :
                            'Out of Stock';
                        $('#stockLabel').text(stockStatus)
                            .removeClass('text-success text-danger')
                            .addClass(match.stock_quantity > 0 ? 'text-success' : 'text-danger');

                        if (maxStock > 0) {
                            $('#add-to-cart-btn').removeClass('disabled').prop('disabled', false);
                        } else {
                            $('#add-to-cart-btn').addClass('disabled').prop('disabled', true);
                        }
                    } else {
                        $('#selected-variation-id').val('');
                        $('#add-to-cart-btn').addClass('disabled').prop('disabled', true);
                    }
                });
            });
        </script>
    @endpush
@endsection
