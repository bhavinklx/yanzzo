@extends('admin.layouts.app')
@section('title', 'Add Product | Yanzzo Admin')
@include('admin.layouts.partials.ckeditor')
@include('admin.layouts.partials.dropzone')

@section('content')
    <!-- App hero header starts -->
    <div class="app-hero-header d-flex align-items-center">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('product-list') }}">Product List</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                Add Product
            </li>
        </ol>
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <form id="productFrm" method="post" action="{{ route('product-insert') }}">
        {{ csrf_field() }}
        <div class="app-body">
            <div class="row gx-3">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Add Product</h5>
                        </div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="category_id">Category</label>
                                        <select class="form-select" id="category_id" name="category_id">
                                            <option value="0">Select Category</option>
                                            @foreach($categoryDetail as $category)
                                                <option value="{{ $category->category_id }}">{{ $category->category_title }}</option>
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
                                                <option value="{{ $state->state_id }}">{{ $state->state_name }}</option>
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
                                        </select>
                                        <div class="invalid-feedback" id="msg_city_id"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_title">Product Title</label>
                                        <input type="text" class="form-control" id="product_title" name="product_title" placeholder="Enter Product Title">
                                        <div class="invalid-feedback" id="msg_product_title"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_slug">Product Slug</label>
                                        <input type="text" class="form-control" id="product_slug" name="product_slug" placeholder="Enter Product Slug">
                                        <div class="invalid-feedback" id="msg_product_slug"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="customer_id">Customer</label>
                                        <select class="form-select" id="customer_id" name="customer_id">
                                            <option value="0">Select Customer</option>
                                            @foreach($customerDetail as $customer)
                                                <option value="{{ $customer->customer_id }}">{{ $customer->customer_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="msg_customer_id"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_price">Price</label>
                                        <input type="text" class="form-control" id="product_price" name="product_price" placeholder="Enter Product Price">
                                        <div class="invalid-feedback" id="msg_product_price"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_brand">Brand</label>
                                        <input type="text" class="form-control" id="product_brand" name="product_brand" placeholder="Enter Brand">
                                        <div class="invalid-feedback" id="msg_product_brand"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_model">Model</label>
                                        <input type="text" class="form-control" id="product_model" name="product_model" placeholder="Enter Model">
                                        <div class="invalid-feedback" id="msg_product_model"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_meta_title">Meta Title</label>
                                        <input type="text" class="form-control" id="product_meta_title" name="product_meta_title" placeholder="Enter Meta Title">
                                        <div class="invalid-feedback" id="msg_product_meta_title"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_meta_keyword">Meta Keyword</label>
                                        <input type="text" class="form-control" id="product_meta_keyword" name="product_meta_keyword" placeholder="Meta Keyword">
                                        <div class="invalid-feedback" id="msg_product_meta_keyword"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-xxl-6 col-lg-6 col-sm-12">
                                    <div class="mb-3">
                                        <label for="product_short_desc" class="form-label">Short Description</label>
                                        <textarea id="product_short_desc" name="product_short_desc" class="form-control" rows="2"></textarea>
                                        <div class="invalid-feedback" id="msg_product_short_desc"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-6 col-sm-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="product_meta_desc">Meta Description</label>
                                        <textarea class="form-control" id="product_meta_desc" name="product_meta_desc" rows="2"></textarea>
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
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6 mb-3">
                                    <label for="product_desc" class="form-label">Description</label>
                                    <textarea id="product_desc" name="product_desc"></textarea>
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
                                    <textarea id="product_specification" name="product_specification"></textarea>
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
                                        <button type="submit" name="submit" class="btn btn-primary">Add Product</button>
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
    @include('admin.product._form-scripts', ['isEdit' => false])
@endsection
