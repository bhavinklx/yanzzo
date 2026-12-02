@extends("layouts.app")
@section('title', $productDetail->product_meta_title ?? DEFAULT_META_TITLE)
@section('keywords', $productDetail->product_meta_keyword ?? DEFAULT_META_KEYWORD)
@section('description', $productDetail->product_meta_desc ?? DEFAULT_META_DESCRIPTION)
@section('canonical', url()->current())
@section("content")
    <!-- Breadcrumb -->
    @if($pagesDetail->page_image!='' && file_exists(public_path('/uploads/pages/'.$pagesDetail->page_image)))
        @php
            $pageBanner = asset('/uploads/pages/'.$pagesDetail->page_image);
        @endphp
    @else
        @php
            $pageBanner = asset('image/innerbanner.jpg');
        @endphp
    @endif
    <!-- Banner -->
    {{--<section class="breadcrumb breadcrumb-list mb-0" style="background-image: url({{ $pageBanner }});"></section>--}}
    <section class="breadcrumb breadcrumb-list mb-0" style="background-image: url({{ $pageBanner }});">
        <div class="container">
            <h1 class="text-white">{{ $pagesDetail->page_title ?? '' }}</h1>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/' . $pagesDetail->page_slug) }}">{{ $pagesDetail->page_title ?? '' }}</a></li>
                @if(request()->has('q') && request()->get('q') != '')
                    <li>Search: {{ request()->get('q') }}</li>
                @elseif($productDetail->category)
                    <li>{{ $productDetail->category->category_title }}</li>
                @elseif($productDetail->subCategory)
                    <li>{{ $productDetail->subCategory->category_title }}</li>
                @else
                    <li>{{ $productDetail->product_title }}</li>
                @endif
            </ul>
        </div>
    </section>

    <!-- Page Content -->
    <div class="content py-4 py-lg-5 mb-0">
        <div class="container">
            <!-- Row -->
            <div class="row g-4 align-items-start">
                <div class="col-12 col-sm-12 col-md-12 col-lg-8">
                    <div class="bg-white border rounded-3 shadow-sm p-4 coach-info mt-0 mb-4">
                        <div class="gallery-wrap position-relative">
                            @php $imgCount = count($productDetail->pimages); @endphp
                            @if($imgCount > 0)
                                <div class="gallery-zoom-hint d-none d-sm-inline-flex align-items-center gap-1">
                                    <i class="feather-maximize-2"></i>
                                    <span>Click image to zoom</span>
                                </div>
                                <div class="gallery-counter-badge">
                                    <i class="feather-image me-1"></i>
                                    <span id="galleryCurrentIndex">1</span> / {{ $imgCount }}
                                </div>
                            @endif

                            <div class="owl-carousel gallery-slider owl-theme">
                                @if($imgCount > 0)
                                    @foreach($productDetail->pimages as $image)
                                        <div class="gallery-widget-item">
                                            <a class="corner-radius-10" href="{{ asset('uploads/product/' . $image->pimage_image) }}" data-fancybox="gallery2">
                                                <img class="img-fluid corner-radius-10" alt="{{ $productDetail->product_title }}" src="{{ asset('uploads/product/' . $image->pimage_image) }}">
                                            </a>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="gallery-widget-item">
                                        <img class="img-fluid corner-radius-10" alt="{{ $productDetail->product_title }}" src="{{ asset('image/product-img.jpg') }}">
                                    </div>
                                @endif
                            </div>

                            @if($imgCount > 1)
                                <div class="gallery-thumbs-wrapper mt-3">
                                    <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 gallery-thumbs">
                                        @foreach($productDetail->pimages as $idx => $image)
                                            <button type="button" class="btn p-0 border rounded overflow-hidden gallery-thumb-btn {{ $idx === 0 ? 'active' : '' }}" data-slide-index="{{ $idx }}" aria-label="View photo {{ $idx + 1 }}">
                                                <img src="{{ asset('uploads/product/' . $image->pimage_image) }}" alt="{{ $productDetail->product_title }} thumbnail {{ $idx + 1 }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="info w-100">
                            <div class="d-sm-flex justify-content-between align-items-start">
                                <h3 class="d-flex align-items-center justify-content-start mb-0">
                                    {{ $productDetail->product_title }}
                                    @if($productDetail->product_is_sold == '1')
                                        <span class="badge bg-danger ms-2 text-white" style="font-size: 14px; vertical-align: middle; text-transform: uppercase; padding: 5px 12px; display: inline-flex; align-items: center; border-radius: 8px;">
                                            <i class="feather-x-circle me-1" style="font-size: 16px;"></i> SOLD OUT
                                        </span>
                                    @endif
                                </h3>
                            </div>
                            <p>{{ $productDetail->product_short_desc }}</p>
                            <ul class="d-sm-flex align-items-center listing-details-group">
                                <li class="d-flex align-items-center me-3">
                                    <div class="white-bg d-flex align-items-center review shadow-sm mb-0">
                                        <span class="dark-yellow-bg d-flex align-items-center justify-content-center me-2">
                                            <i class="feather-eye"></i>
                                        </span>
                                        <span class="text-dark fw-bold">{{ $productDetail->product_view }} Views</span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center">
                                    <div class="white-bg d-flex align-items-center review shadow-sm mb-0">
                                        <span class="dark-yellow-bg d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 28px; border-radius: 5px; padding: 5px;">
                                            <i class="feather-map-pin"></i>
                                        </span>
                                        <span class="text-dark fw-bold">{{ $productDetail->city->city_name ?? 'N/A' }}</span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center ms-sm-auto">
                                    <button type="button" class="btn btn-favourite {{ $isFavourite ? 'active' : '' }}" onclick="toggleFavourite({{ $productDetail->product_id }}, this)">
                                        <i class="{{ $isFavourite ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                        <span>Favourite</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <!-- Modern Spec Cards -->
                        <div class="spec-cards-grid mt-4">
                            <!-- Price -->
                            <div class="spec-card">
                                <div class="spec-card__body">
                                    <span class="spec-card__label">Asking Price</span>
                                    @if(session()->has('customer_id') && session()->has('customer_id') > 0)
                                        <span class="spec-card__value spec-card__value--price">₹ {{ \App\Helpers\FormatHelper::formatIndianPrice($productDetail->product_price) }}/-</span>
                                    @else
                                        <span class="spec-card__value spec-card__value--masked">₹ XXXXX/-</span>
                                        <a href="javascript:void(0)" class="spec-card__login-link" onclick="return signin_popup()">
                                            <i class="feather-lock me-1"></i>Login to View
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if($productDetail->product_brand)
                            <div class="spec-card">
                                <div class="spec-card__body">
                                    <span class="spec-card__label">Brand</span>
                                    <span class="spec-card__value">{{ $productDetail->product_brand }}</span>
                                </div>
                            </div>
                            @endif

                            @if($productDetail->product_model)
                            <div class="spec-card">
                                <div class="spec-card__body">
                                    <span class="spec-card__label">Model / Year</span>
                                    <span class="spec-card__value">{{ $productDetail->product_model }}</span>
                                </div>
                            </div>
                            @endif

                            @if($productDetail->product_location)
                            <div class="spec-card">
                                <div class="spec-card__body">
                                    <span class="spec-card__label">Location</span>
                                    <span class="spec-card__value">{{ $productDetail->city->city_name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            @endif

                            @if($productDetail->product_listing_id)
                            <div class="spec-card">
                                <div class="spec-card__body">
                                    <span class="spec-card__label">Listing ID</span>
                                    <span class="spec-card__value">
                                        <span class="spec-tag">{{ $productDetail->product_listing_id }}</span>
                                    </span>
                                </div>
                            </div>
                            @endif

                            @if($productDetail->category)
                            <div class="spec-card">
                                <div class="spec-card__body">
                                    <span class="spec-card__label">Category</span>
                                    <span class="spec-card__value">{{ $productDetail->category->category_title }}</span>
                                </div>
                            </div>
                            @endif

                            @if($productDetail->subCategory)
                            <div class="spec-card">
                                <div class="spec-card__body">
                                    <span class="spec-card__label">Sub Category</span>
                                    <span class="spec-card__value">{{ $productDetail->subCategory->category_title }}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="venue-options white-bg mb-4">
                        <ul class="clearfix">
                            <li class="active"><a href="#specification">Specification</a></li>
                            <li><a href="#description">Description</a></li>
                        </ul>
                    </div>

                    <!-- Accordian Contents -->
                    <div class="accordion" id="accordionPanel">
                        <div class="accordion-item mb-4" id="specification">
                            <h4 class="accordion-header" id="panelsStayOpen-short-bio">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                    Specification
                                </button>
                            </h4>
                            <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-short-bio">
                                <div class="accordion-body">
                                    <div class="text show-more-height">
                                        {!! \App\Helpers\SiteHelper::sanitizeHtml($productDetail->product_specification) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-4" id="description">
                            <h4 class="accordion-header" id="panelsStayOpen-lesson-with-me">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="true" aria-controls="panelsStayOpen-collapseTwo">
                                    Description
                                </button>
                            </h4>
                            <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-lesson-with-me">
                                <div class="accordion-body">
                                    <div class="text show-more-height">
                                        {!! \App\Helpers\SiteHelper::sanitizeHtml($productDetail->product_desc) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Accordian Contents -->
                </div>

                <aside class="col-12 col-sm-12 col-md-12 col-lg-4 theiaStickySidebar">
                    {{--<div class="white-bg">
                        <div class="shadow-card">
                            <h2>Login</h2>
                            <p>Login to view Price And Seller Details</p>
                            <form action="user-dashboard.html">
                                <div class="form-group">
                                    <div class="group-img">
                                        <i class="feather-user"></i>
                                        <input type="text" class="form-control" placeholder="Email / Username">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="pass-group group-img">
                                        <i class="toggle-password feather-eye-off"></i>
                                        <input type="password" class="form-control pass-input" placeholder="Password">
                                    </div>
                                </div>
                                <div class="form-group d-sm-flex align-items-center justify-content-between">
                                    <div class="form-check form-switch d-flex align-items-center justify-content-start">
                                        <input class="form-check-input" type="checkbox" id="user-pass">
                                        <label class="form-check-label" for="user-pass">Remember Password</label>
                                    </div>
                                    <span><a href="forgot-password.html" class="forgot-pass">Forgot Password</a></span>
                                </div>
                                <button class="btn btn-secondary register-btn d-inline-flex justify-content-center align-items-center w-100 btn-block" type="submit">Sign In<i class="feather-arrow-right-circle ms-2"></i></button>
                            </form>
                        </div>
                    </div>--}}
                    <div class="white-bg listing-owner">
                        <h4 class="border-bottom">Seller Details</h4>
                        @if(!session()->has('customer_id') || session()->get('customer_id') <= 0)
                            <p>Login to view Price And Seller Details</p>
                        @endif
                        @if($productDetail->customer)
                            <ul>
                                <li>
                                    <div class="owner-info">
                                        @if(session()->has('customer_id') && session()->has('customer_id') > 0)
                                            <h5>{{ $productDetail->customer->customer_name }}</h5>
                                            <p><i class="feather-mail"></i><span>{{ $productDetail->customer->customer_email }}</span></p>
                                            <p>
                                                <i class="feather-phone"></i>
                                                <span>+91 {{ $productDetail->customer->customer_mobile }}</span>
                                            </p>
                                            @if($productDetail->customer->customer_is_whatsapp == '1')
                                                <p>
                                                    <a href="https://wa.me/91{{ $productDetail->customer->customer_mobile }}?text={{ urlencode('Hello, I am interested in ' . $productDetail->product_title) }}" target="_blank">
                                                        <i class="fab fa-whatsapp text-success"></i>
                                                        <span>+91 {{ $productDetail->customer->customer_mobile }} <span class="text-success fw-bold">(Click here to WhatsApp)</span></span>
                                                    </a>
                                                </p>
                                            @endif
                                        @else
                                            @php
                                                $name = trim((string) $productDetail->customer->customer_name);
                                                $nameLen = strlen($name);
                                                $maskedName = $nameLen > 2
                                                    ? substr($name, 0, 1) . str_repeat('*', $nameLen - 2) . substr($name, -1)
                                                    : ($nameLen > 0 ? substr($name, 0, 1) . '***' : 'Seller');

                                                $email = (string) $productDetail->customer->customer_email;
                                                $emailParts = explode('@', $email);
                                                $maskedEmail = substr($emailParts[0] ?? '', 0, 2) . '****@' . ($emailParts[1] ?? '');

                                                $mobile = (string) $productDetail->customer->customer_mobile;
                                                $maskedMobile = strlen($mobile) >= 4
                                                    ? substr($mobile, 0, 2) . '******' . substr($mobile, -2)
                                                    : '**********';
                                            @endphp
                                            <h5>{{ $maskedName }}</h5>
                                            <p><i class="feather-mail"></i><span>{{ $maskedEmail }}</span></p>
                                            <p><i class="feather-phone"></i><span>+91 {{ $maskedMobile }}</span></p>
                                            @if($productDetail->customer->customer_is_whatsapp == '1')
                                                <p>
                                                    <a href="javascript:void(0)" onclick="return signin_popup()">
                                                        <i class="fab fa-whatsapp text-success"></i>
                                                        <span>+91 {{ $maskedMobile }} <span class="text-success fw-bold">(Click here to WhatsApp)</span></span>
                                                    </a>
                                                </p>
                                            @endif
                                        @endif
                                    </div>
                                    @if(session()->has('customer_id') && session()->has('customer_id') > 0)
                                        @if(session()->get('customer_id') != $productDetail->customer_id)
                                            <div class="mt-3">
                                                <a href="{{ url('chat?receiver_id=' . \Crypt::encrypt($productDetail->customer_id) . '&product_id=' . \Crypt::encrypt($productDetail->product_id)) }}" class="btn btn-secondary w-100 shadow-sm rounded-pill mb-2" style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); border: none;">
                                                    <i class="feather-message-circle me-2"></i> Chat with Seller
                                                </a>
                                            </div>
                                        @endif
                                    @else
                                        <div class="mt-3">
                                            <a href="javascript:void(0)" onclick="return signin_popup()" class="btn btn-secondary w-100 shadow-sm rounded-pill" style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); border: none;">
                                                <i class="feather-lock me-2"></i> Login to View
                                            </a>
                                        </div>
                                    @endif
                                </li>
                            </ul>
                        @else
                            <p>No seller information available</p>
                        @endif
                    </div>
                    <div class="white-bg">
                        <h4 class="border-bottom">Share Machine</h4>
                        <div class="a2a_kit a2a_kit_size_32 a2a_default_style">
                            <a class="a2a_button_facebook"></a>
                            <a class="a2a_button_x"></a>
                            <a class="a2a_button_linkedin"></a>
                            <a class="a2a_button_whatsapp"></a>
                            <a class="a2a_button_threads"></a>
                            <!--<a class="a2a_dd" href="https://www.addtoany.com/share"></a>-->
                        </div>
                    </div>
                </aside>
            </div>
            <!-- /Row -->
        </div>
        <!-- /container -->

        @if(count($similarDetail) > 0)
            <section class="section innerpagebg pt-4 pb-5 similar-products-section">
                <div class="container">
                    <div class="featured-slider-group">
                        <h3 class="mb-4">Similar Products</h3>
                        <div class="owl-carousel featured-venues-slider owl-theme similar-products-slider">
                            <!-- Featured Item -->
                            @for($p=0; $p < count($similarDetail); $p++)
                                @include('partials.machine-card', ['product' => $similarDetail[$p]])
                            @endfor
                            <!-- /Featured Item -->
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- Sticky Mobile CTA Bar -->
        <div class="d-lg-none fixed-bottom bg-white border-top shadow-lg px-3 py-2" style="z-index: 1030;">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="small text-muted" style="line-height: 1.1;">Price</div>
                    <div class="fw-bold text-primary" style="font-size: 16px;">
                        @if(session()->has('customer_id') && session()->get('customer_id') > 0)
                            <i class="fa-solid fa-indian-rupee-sign"></i> {{ \App\Helpers\FormatHelper::formatIndianPrice($productDetail->product_price ?? 0) }}/-
                        @else
                            <i class="fa-solid fa-indian-rupee-sign"></i> XXXXX/-
                        @endif
                    </div>
                </div>
                @if(session()->has('customer_id') && session()->get('customer_id') > 0)
                    @if(session()->get('customer_id') != $productDetail->customer_id && $productDetail->customer)
                        <a href="{{ url('chat?receiver_id=' . \Crypt::encrypt($productDetail->customer_id) . '&product_id=' . \Crypt::encrypt($productDetail->product_id)) }}" class="btn btn-secondary btn-sm rounded-pill px-4 py-2 fw-bold" style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); border: none;">
                            <i class="feather-message-circle me-1"></i> Chat with Seller
                        </a>
                    @endif
                @else
                    <a href="javascript:void(0)" onclick="return signin_popup()" class="btn btn-secondary btn-sm rounded-pill px-4 py-2 fw-bold" style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); border: none;">
                        <i class="feather-lock me-1"></i> Login to View
                    </a>
                @endif
            </div>
        </div>
    </div>
    <!-- /Page Content -->
@endsection
@section('page-js')
<script src="{{ \App\Helpers\SiteHelper::versionedAsset('js/page.js') }}"></script>
<script>
function toggleFavourite(productId, btn) {
    @if(!session()->has('customer_id') || session()->get('customer_id') <= 0)
        signin_popup();
        return false;
    @endif

    $.ajax({
        url: "{{ route('favourite-toggle') }}",
        type: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            product_id: productId
        },
        success: function(response) {
            if (response.message === 'added') {
                $(btn).addClass('active');
                $(btn).find('i').removeClass('fa-regular').addClass('fa-solid');
            } else if (response.message === 'removed') {
                $(btn).removeClass('active');
                $(btn).find('i').removeClass('fa-solid').addClass('fa-regular');
            } else if (response.message === 'login_required') {
                signin_popup();
            }
        },
        error: function() {
            alert('Something went wrong. Please try again.');
        }
    });
}
$(document).on('click', '.gallery-thumb-btn', function() {
    var idx = parseInt($(this).data('slide-index'), 10) || 0;
    $('.gallery-thumb-btn').removeClass('active');
    $(this).addClass('active');
    $('#galleryCurrentIndex').text(idx + 1);
    $('.gallery-slider').trigger('to.owl.carousel', [idx, 300, true]);
});
$('.gallery-slider').on('changed.owl.carousel', function(event) {
    if (!event.relatedTarget) return;
    var count = event.item.count || 1;
    var idx = event.relatedTarget.relative(event.item.index);
    if (idx < 0) idx = 0;
    if (idx >= count) idx = idx % count;
    $('.gallery-thumb-btn').removeClass('active');
    $('.gallery-thumb-btn[data-slide-index="' + idx + '"]').addClass('active');
    $('#galleryCurrentIndex').text(idx + 1);
});
</script>
<style>
    .similar-products-slider .owl-stage {
        display: flex;
    }
    .similar-products-slider .owl-item {
        display: flex;
    }
    .gallery-wrap {
        position: relative;
    }
    .gallery-zoom-hint {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 4;
        background: rgba(16, 42, 58, 0.72);
        color: #fff;
        font-size: 12px;
        font-weight: 500;
        padding: 5px 11px;
        border-radius: 50px;
        pointer-events: none;
        backdrop-filter: blur(4px);
    }
    .gallery-counter-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 4;
        background: rgba(16, 42, 58, 0.72);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 50px;
        pointer-events: none;
        backdrop-filter: blur(4px);
    }
    .gallery-slider .owl-nav .owl-prev {
        left: 14px !important;
        transform: translateY(-50%) !important;
    }
    .gallery-slider .owl-nav .owl-next {
        right: 14px !important;
        transform: translateY(-50%) !important;
    }
    .gallery-slider .owl-nav button i {
        width: 40px !important;
        height: 40px !important;
        line-height: 40px !important;
        background: rgba(255, 255, 255, 0.94) !important;
        color: #102a3a !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16) !important;
        border: 1px solid #e2e8f0;
    }
    .gallery-slider .owl-nav button:hover i {
        background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%) !important;
        color: #fff !important;
        border-color: transparent;
    }
    .gallery-thumbs-wrapper {
        background: #f8fafc;
        border: 1px solid #e9eef5;
        border-radius: 10px;
        padding: 10px 14px;
    }
    .gallery-thumb-btn {
        width: 78px;
        height: 56px;
        opacity: 0.65;
        border: 2px solid transparent !important;
        transition: all 0.2s ease;
    }
    .gallery-thumb-btn:hover {
        opacity: 0.95;
    }
    .gallery-thumb-btn.active {
        border: 2.5px solid #0d6e7a !important;
        opacity: 1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 122, 0.25);
    }
    .gallery-slider .owl-stage,
    .gallery-slider .owl-stage-outer,
    .gallery-slider .owl-item {
        transition: height 0.3s ease;
    }
    .gallery-widget-item {
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg, #f8fafc 0%, #eef2f6 100%);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        height: 430px;
        padding: 12px;
    }
    @media (max-width: 767.98px) {
        .gallery-widget-item {
            height: 280px;
            padding: 8px;
        }
        .gallery-thumb-btn {
            width: 64px;
            height: 48px;
        }
    }
    .gallery-widget-item a {
        width: 100%;
        height: 100%;
        display: flex !important;
        align-items: center;
        justify-content: center;
        line-height: 0;
    }
    .gallery-widget-item img {
        max-width: 100%;
        max-height: 100%;
        width: auto !important;
        height: auto !important;
        object-fit: contain;
        display: block;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(16, 42, 58, 0.08);
    }
    .venue-coach-details aside .listing-owner,
    .venue-coach-details aside .white-bg {
        border: 1px solid #edf1f5;
        border-radius: 12px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.05);
    }
</style>
@endsection
