@extends('admin.layouts.app')
@section('title', 'Edit Product | Yanzzo Admin')
@include('admin.layouts.partials.ckeditor')
@include('admin.layouts.partials.dropzone')

@section('content')
    <!-- App hero header starts -->
    <div class="app-hero-header d-flex align-items-center justify-content-between">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('product-list') }}">Product List</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                Edit Product
            </li>
        </ol>
        @if(!empty($productDetail->product_slug))
            <a href="{{ url('machines/' . $productDetail->product_slug) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="ri-external-link-line me-1"></i> View on Site
            </a>
        @endif
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <form id="productFrm" method="post" action="{{ route('product-update') }}">
        {{ csrf_field() }}
        <input type="hidden" name="product_id" value="{{ $productDetail->product_id }}">
        <div class="app-body">
            <div class="row gx-3">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <h5 class="card-title mb-0">Edit Product</h5>
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <div class="d-flex align-items-center gap-2">
                                    <label class="form-label mb-0 small fw-semibold text-muted text-nowrap" for="product_status">Listing Status:</label>
                                    <select class="form-select form-select-sm fw-semibold {{ $productDetail->product_status == '1' ? 'border-success text-success' : 'border-warning text-warning' }}"
                                            id="product_status"
                                            name="product_status"
                                            style="width: auto; min-width: 155px;">
                                        <option value="1" {{ $productDetail->product_status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $productDetail->product_status == '0' ? 'selected' : '' }}>Pending / Inactive</option>
                                    </select>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <label class="form-label mb-0 small fw-semibold text-muted text-nowrap" for="product_is_sold">Sold Status:</label>
                                    <select class="form-select form-select-sm fw-semibold {{ $productDetail->product_is_sold == '1' ? 'border-danger text-danger' : 'border-primary text-primary' }}"
                                            id="product_is_sold"
                                            name="product_is_sold"
                                            style="width: auto; min-width: 120px;">
                                        <option value="0" {{ $productDetail->product_is_sold != '1' ? 'selected' : '' }}>Available</option>
                                        <option value="1" {{ $productDetail->product_is_sold == '1' ? 'selected' : '' }}>Sold</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="category_id">Category</label>
                                        <select class="form-select" id="category_id" name="category_id">
                                            <option value="0">Select Category</option>
                                            @foreach($categoryDetail as $category)
                                                <option value="{{ $category->category_id }}" {{ $productDetail->category_id == $category->category_id ? 'selected' : '' }}>{{ $category->category_title }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="msg_category_id"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="subcategory_id">Sub Category</label>
                                        <select class="form-select" id="subcategory_id" name="subcategory_id">
                                            <option value="0">Select Sub Category</option>
                                            @foreach($subcategoryDetail as $subcategory)
                                                <option value="{{ $subcategory->category_id }}" {{ $productDetail->subcategory_id == $subcategory->category_id ? 'selected' : '' }}>{{ $subcategory->category_title }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="msg_subcategory_id"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="state_id">State</label>
                                        <select class="form-select" id="state_id" name="state_id">
                                            <option value="0">Select State</option>
                                            @foreach($stateDetail as $state)
                                                <option value="{{ $state->state_id }}" {{ $productDetail->state_id == $state->state_id ? 'selected' : '' }}>{{ $state->state_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="msg_state_id"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="city_id">City</label>
                                        <select class="form-select" id="city_id" name="city_id">
                                            <option value="0">Select City</option>
                                            @foreach($cityDetail as $city)
                                                <option value="{{ $city->city_id }}" {{ $productDetail->city_id == $city->city_id ? 'selected' : '' }}>{{ $city->city_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="msg_city_id"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_title">Product Title</label>
                                        <input type="text" class="form-control" id="product_title" name="product_title" placeholder="Enter Product Title" value="{{ $productDetail->product_title }}">
                                        <div class="invalid-feedback" id="msg_product_title"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_slug">Product Slug</label>
                                        <div class="input-group has-validation">
                                            <input type="text" class="form-control" id="product_slug" name="product_slug" placeholder="Enter Product Slug" value="{{ $productDetail->product_slug }}">
                                            <button type="button" id="regenerateSlugBtn" class="btn btn-outline-primary d-inline-flex align-items-center gap-1" style="box-shadow: none;" data-bs-toggle="tooltip" data-bs-title="Regenerate slug from title">
                                                <i class="ri-refresh-line"></i>
                                                <span>Regenerate</span>
                                            </button>
                                            <div class="invalid-feedback" id="msg_product_slug"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="customer_id">Customer</label>
                                        <select class="form-select" id="customer_id" name="customer_id">
                                            <option value="0">Select Customer</option>
                                            @foreach($customerDetail as $customer)
                                                <option value="{{ $customer->customer_id }}" {{ $productDetail->customer_id == $customer->customer_id ? 'selected' : '' }}>{{ $customer->customer_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="msg_customer_id"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_price">Price</label>
                                        <input type="text" class="form-control" id="product_price" name="product_price" placeholder="Enter Product Price" value="{{ $productDetail->product_price }}">
                                        <div class="invalid-feedback" id="msg_product_price"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_brand">Brand</label>
                                        <input type="text" class="form-control" id="product_brand" name="product_brand" placeholder="Enter Brand" value="{{ $productDetail->product_brand }}">
                                        <div class="invalid-feedback" id="msg_product_brand"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_model">Model</label>
                                        <input type="text" class="form-control" id="product_model" name="product_model" placeholder="Enter Model" value="{{ $productDetail->product_model }}">
                                        <div class="invalid-feedback" id="msg_product_model"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_meta_title">Meta Title</label>
                                        <input type="text" class="form-control" id="product_meta_title" name="product_meta_title" placeholder="Enter Meta Title" value="{{ $productDetail->product_meta_title }}">
                                        <div class="invalid-feedback" id="msg_product_meta_title"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_meta_keyword">Meta Keyword</label>
                                        <input type="text" class="form-control" id="product_meta_keyword" name="product_meta_keyword" placeholder="Meta Keyword" value="{{ $productDetail->product_meta_keyword }}">
                                        <div class="invalid-feedback" id="msg_product_meta_keyword"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-xxl-6 col-lg-6 col-sm-12">
                                    <div class="mb-3">
                                        <label for="product_short_desc" class="form-label">Short Description</label>
                                        <textarea id="product_short_desc" name="product_short_desc" class="form-control" rows="2">{{ $productDetail->product_short_desc }}</textarea>
                                        <div class="invalid-feedback" id="msg_product_short_desc"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-6 col-sm-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_meta_desc">Meta Description</label>
                                        <textarea class="form-control" id="product_meta_desc" name="product_meta_desc" rows="2">{{ $productDetail->product_meta_desc }}</textarea>
                                        <div class="invalid-feedback" id="msg_product_meta_desc"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label mb-0">Product Image</label>
                                            <small class="text-muted">JPG, JPEG, PNG, WEBP &bull; Max <strong>10 MB</strong> per photo</small>
                                        </div>
                                        <div class="dropzone dz-clickable" id="product-images-upload">
                                            <div class="dz-message">
                                                <button type="button" class="dz-button">
                                                    Click here to upload product photos (Max 10 MB each)
                                                </button>
                                            </div>
                                        </div>
                                        <div id="product-images-container"></div>
                                        <div id="msg_product_images" class="mt-1"></div>
                                        <div class="row mt-3" id="existing-images">
                                            @foreach($productDetail->pimages as $pimage)
                                                <div class="col-sm-2 mb-3 text-center" id="pimage_{{ $pimage->pimage_id }}">
                                                    <img src="{{ asset('uploads/product/' . $pimage->pimage_image) }}" class="img-thumbnail mb-2" style="height: 100px; width: 100%; object-fit: cover;">
                                                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="deleteExistingImage({{ $pimage->pimage_id }})">Delete</button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6 mb-3">
                                    <label for="product_desc" class="form-label">Description</label>
                                    <textarea id="product_desc" name="product_desc">{{ $productDetail->product_desc }}</textarea>
                                    <script type="text/javascript">
                                        CKEDITOR.replace('product_desc', {
                                            filebrowserBrowseUrl: '{{ asset('assets/ckfinder/ckfinder.html') }}',
                                            filebrowserImageBrowseUrl: '{{ asset('assets/ckfinder/ckfinder.html?Type=Images') }}',
                                            filebrowserFlashBrowseUrl: '{{ asset('assets/ckfinder/ckfinder.html?Type=Flash') }}',
                                            filebrowserUploadUrl: '{{ asset('assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}',
                                            filebrowserImageUploadUrl: '{{ asset('assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}',
                                            filebrowserFlashUploadUrl: '{{ asset('assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash') }}',
                                            enterMode: CKEDITOR.ENTER_P
                                        });
                                    </script>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label for="product_specification" class="form-label">Specification</label>
                                    <textarea id="product_specification" name="product_specification">{{ $productDetail->product_specification }}</textarea>
                                    <script type="text/javascript">
                                        CKEDITOR.replace('product_specification', {
                                            filebrowserBrowseUrl: '{{ asset('assets/ckfinder/ckfinder.html') }}',
                                            filebrowserImageBrowseUrl: '{{ asset('assets/ckfinder/ckfinder.html?Type=Images') }}',
                                            filebrowserFlashBrowseUrl: '{{ asset('assets/ckfinder/ckfinder.html?Type=Flash') }}',
                                            filebrowserUploadUrl: '{{ asset('assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}',
                                            filebrowserImageUploadUrl: '{{ asset('assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}',
                                            filebrowserFlashUploadUrl: '{{ asset('assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash') }}',
                                            enterMode: CKEDITOR.ENTER_P
                                        });
                                    </script>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('product-list') }}" class="btn btn-outline-secondary">Cancel</a>
                                        <button type="submit" name="submit" class="btn btn-primary">Update Product</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('page-js')
    @include('admin.product._form-scripts', ['isEdit' => true])
@endsection
