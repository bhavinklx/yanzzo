@extends("layouts.app")
@section('title', $pagesDetail->page_meta_title ?? DEFAULT_META_TITLE)
@section('keywords', $pagesDetail->page_meta_keyword ?? DEFAULT_META_KEYWORD)
@section('description', $pagesDetail->page_meta_desc ?? DEFAULT_META_DESCRIPTION)
@section('canonical', url()->current())
@section("content")
    <style>
        .hero-section {
            background: #102a3a !important;
            padding: 0 !important;
            overflow: hidden;
        }
        .hero-carousel .owl-dots {
            position: absolute;
            bottom: 18px;
            left: 0;
            right: 0;
            margin-top: 0 !important;
            z-index: 10;
            text-align: center;
        }
        .hero-carousel .owl-dots .owl-dot span {
            width: 10px;
            height: 10px;
            margin: 0 5px;
            background: rgba(255, 255, 255, 0.45) !important;
            border-radius: 50px;
            transition: all 0.25s ease;
        }
        .hero-carousel .owl-dots .owl-dot.active span,
        .hero-carousel .owl-dots .owl-dot:hover span {
            width: 26px;
            background: #f4b400 !important;
        }
        .heroSearchInput:focus {
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
        }
        .hero-slide {
            min-height: 540px;
        }
        @media (max-width: 767.98px) {
            .hero-slide {
                min-height: 430px;
            }
            .hero-slide h1,
            .hero-slide h2.h1 {
                font-size: 2rem !important;
            }
        }
        .hero-industry-pill {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            font-weight: 500;
            font-size: 13px;
            text-decoration: none;
            backdrop-filter: blur(4px);
            transition: all 0.2s ease;
        }
        .hero-industry-pill:hover {
            background: #f4b400;
            color: #102a3a;
            border-color: #f4b400;
        }
        .home-machine-slider .owl-stage,
        .testimonial-slide .owl-stage {
            display: flex;
        }
        .home-machine-slider .owl-item,
        .testimonial-slide .owl-item {
            display: flex;
        }
        .testimonial-group {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
    </style>
    <!-- Hero Section -->
    @if(is_array($bannerDetail) && count($bannerDetail) > 0)
        <section class="hero-section position-relative p-0" style="overflow: hidden;">
            <div class="container-fluid p-0">
                <div class="home-banner">
                    <!-- Owl Carousel yahan start -->
                    <div class="owl-carousel owl-theme hero-carousel">
                        @for($b=0; $b < count($bannerDetail); $b++)
                            <div class="hero-slide w-100" style="background-image: url('{{ $bannerDetail[$b]['banner_image'] != '' ? asset('uploads/banner/'.$bannerDetail[$b]['banner_image']) : '' }}'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative;">
                                <div class="overlay" style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(14, 38, 59, 0.75);"></div>
                                <div class="container position-relative z-1">
                                    <div class="row">
                                        <div class="col-lg-10 mx-auto text-center py-5">
                                            <div class="section-search aos" data-aos="fade-up">
                                                @if(!empty($bannerDetail[$b]['banner_title']))
                                                    @if($b === 0)
                                                        <h1 class="text-white fw-bold mb-3" style="font-size: 3rem; letter-spacing: -0.5px;">{!! strip_tags($bannerDetail[$b]['banner_title']) !!}</h1>
                                                    @else
                                                        <h2 class="text-white fw-bold mb-3 h1" style="font-size: 3rem; letter-spacing: -0.5px;">{!! strip_tags($bannerDetail[$b]['banner_title']) !!}</h2>
                                                    @endif
                                                @endif
                                                @if(!empty($bannerDetail[$b]['banner_text']))
                                                    <p class="sub-info text-white mb-4" style="font-size: 1.15rem;">{{ $bannerDetail[$b]['banner_text'] }}</p>
                                                @endif

                                                <form action="{{ url('machines') }}" method="GET" class="mt-4 heroSearchForm">
                                                    <div class="position-relative mx-auto" style="max-width: 650px;">
                                                        <div class="input-group shadow-lg align-items-center" style="border-radius: 50px; background: #fff; padding: 6px 8px 6px 25px;">
                                                            <input type="text" name="q" class="form-control border-0 shadow-none p-0 heroSearchInput" placeholder="Search by title, keyword, country or region..." aria-label="Search" style="background: transparent; font-size: 15px;" required autocomplete="off">
                                                            <button class="btn text-white px-4 border-0 ms-2" type="submit" style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); border-radius: 50px; font-weight: 600; padding-top: 10px; padding-bottom: 10px;">
                                                                <i class="fas fa-search me-1"></i> Search
                                                            </button>
                                                        </div>
                                                        <div class="d-none searchSuggestions" style="position: absolute; top: calc(100% + 8px); left: 0; right: 0; background: #fff; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.12); z-index: 1000; overflow: hidden; max-height: 360px; overflow-y: auto;">
                                                            <!-- suggestions injected here -->
                                                        </div>
                                                    </div>

                                                    @php
                                                        $heroCategories = \App\Helpers\SiteHelper::getNavigationData()['headerCategories']->take(7);
                                                    @endphp
                                                    @if($heroCategories->count() > 0)
                                                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                                                            @foreach($heroCategories as $cat)
                                                                <a href="{{ url('machines?category=' . $cat->category_slug) }}" class="btn btn-sm rounded-pill px-3 py-1 hero-industry-pill">{{ $cat->category_title }}</a>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                    <!-- Owl Carousel end -->
                </div>
            </div>
        </section>
    @endif
    <!-- /Hero Section -->

    <!-- Journey -->
    {{--<section class="section journey-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex align-items-center">
                    <div class="start-your-journey aos" data-aos="fade-up">
                        <h2>Start Your Industrial Journey With <span class="active-sport">Yanzzo Machines</span>.</h2>
                        <p>At Yanzzo Machines, we specialize in delivering reliable, high-performance industrial machinery designed to meet the evolving needs of modern manufacturing. With a strong focus on quality, precision, and innovation, we help businesses improve productivity and operational efficiency.</p>
                        <p>Our expertise lies in providing advanced machine solutions backed by engineering excellence, rigorous quality standards, and customer-centric service. From consultation to installation and after-sales support, we ensure seamless execution at every stage.</p>
                        <p>Driven by technology and industry insight, Yanzzo Machines is committed to building long-term partnerships by offering durable machines that perform consistently in demanding industrial environments.</p>
                        <span class="stay-approach">Stay Ahead With Our Advanced Engineering Approach:</span>
                        <div class="journey-list">
                            <ul>
                                <li><i class="fa-solid fa-circle-check"></i>High-Quality Industrial Machinery</li>
                                <li><i class="fa-solid fa-circle-check"></i>Precision Engineering & Manufacturing</li>
                                <li><i class="fa-solid fa-circle-check"></i>Customized Machine Solutions</li>
                            </ul>
                            <ul>
                                <li><i class="fa-solid fa-circle-check"></i>Modern Technology Integration</li>
                                <li><i class="fa-solid fa-circle-check"></i>Strict Quality Control Standards</li>
                                <li><i class="fa-solid fa-circle-check"></i>Reliable After-Sales Support</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="journey-img aos" data-aos="fade-up">
                        <img src="{{ asset('image/about-img.jpg') }}" class="img-fluid" alt="User">
                    </div>
                </div>
            </div>
        </div>
    </section>--}}
    <!-- /Journey -->

    <!-- Latest News -->
    @if(isset($categoryDetail) && count($categoryDetail) > 0)
        @foreach($categoryDetail as $key => $category)
            @if(isset($category['products']) && count($category['products']) > 0)
                <section class="section featured-venues latest-news" style="{{ ($key == 0) ? '' : 'padding-top: 0px' }} ">
                    <div class="container">
                        <div class="section-heading aos" data-aos="fade-up">
                            <h2>Latest Used <span>{{ $category['category_title'] }} Machines</span></h2>
                        </div>
                        <div class="row mb-5">
                            <div class="owl-carousel featured-venues-slider owl-theme home-machine-slider">
                                @foreach($category['products'] as $product)
                                    @include('partials.machine-card', ['product' => $product])
                                @endforeach
                            </div>
                        </div>

                        <!-- View More -->
                        <div class="view-all text-center aos" data-aos="fade-up">
                            <a href="{{ url('/machines?category=' . $category['category_slug']) }}" class="btn btn-secondary d-inline-flex align-items-center">View All {{ $category['category_title'] }} <span class="lh-1"><i class="feather-arrow-right-circle ms-2"></i></span></a>
                        </div>
                        <!-- View More -->
                    </div>
                </section>
            @endif
        @endforeach
    @endif
    <!-- /Latest News -->

    <!-- Buyer & Seller CTA Strip -->
    <section class="py-5" style="background: linear-gradient(135deg, #2d4487 0%, #1d2f63 100%);">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7 text-white">
                    <span class="badge rounded-pill px-3 py-2 mb-2" style="background: #f4b400; color: #2d4487; font-weight: 700;">Zero Brokerage Marketplace</span>
                    <h2 class="text-white fw-bold mb-2">Buy or Sell Used Factory Machinery Directly</h2>
                    <p class="mb-0" style="color: rgba(255,255,255,0.88);">Browse verified pre-owned industrial equipment across India, message machine owners directly, or turn idle shop-floor assets into working capital.</p>
                </div>
                <div class="col-lg-5 d-flex flex-wrap gap-3 justify-content-lg-end">
                    <a href="{{ route('machines') }}" class="btn px-4 py-2 fw-bold rounded-pill shadow-sm" style="background: #f4b400; color: #2d4487; border: 2px solid #f4b400;">
                        <i class="feather-search me-2"></i>Explore Machines
                    </a>
                    <a href="{{ session()->has('customer_id') && session('customer_id') > 0 ? url('/seller-inquiry') : 'javascript:void(0)' }}"
                       onclick="{{ session()->has('customer_id') && session('customer_id') > 0 ? '' : 'return signin_popup()' }}"
                       class="btn px-4 py-2 fw-bold rounded-pill" style="background: #fff; color: #2d4487; border: 2px solid #fff;">
                        <i class="feather-plus-circle me-2"></i>Sell Your Machine
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- /Buyer & Seller CTA Strip -->

    <!-- Group Coaching -->
    @if(is_array($ourFeatureDetail) && count($ourFeatureDetail) > 0)
        <section class="section group-coaching">
            <div class="container">
                <div class="section-heading aos" data-aos="fade-up">
                    <h2>Why <span>Choose Us</span></h2>
                    <p class="sub-title">Simplifying the buying and selling of pre-owned industrial machinery through a trusted, transparent and technology-driven marketplace.</p>
                </div>
                {{--<div class="row">
                    <div class="col-lg-12">
                        <div class="work-grid coaching-grid w-100 aos" data-aos="fade-up">
                            <div class="work-content">
                                <h3>High Demand machines</h3>
                                <ul>
                                    <li><a href="#">Turret Punching Machine</a></li>
                                    <li><a href="#">Bending Machine</a></li>
                                    <li><a href="#">Shearing Machine</a></li>
                                    <li><a href="#">Laser Cutting Machine</a></li>
                                    <li><a href="#">Water Jet Cutting Machine</a></li>
                                    <li><a href="#">CNC Milling Machine</a></li>
                                    <li><a href="#">CNC Turning Machine</a></li>
                                    <li><a href="#">HMC Machines</a></li>
                                    <li><a href="#">VMC Machines</a></li>
                                    <li><a href="#">Silos And Tanks</a></li>
                                    <li><a href="#">Corrugation Machine</a></li>
                                    <li><a href="#">Pasting Machine</a></li>
                                    <li><a href="#">Printing Machine</a></li>
                                    <li><a href="#">Injection Moulding Machines</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>--}}

                <div class="row justify-content-center">
                    @for($o=0; $o < count($ourFeatureDetail); $o++)
                        <div class="col-lg-4 col-md-6 d-flex">
                            <div class="work-grid coaching-grid w-100 aos" data-aos="fade-up">
                                <div class="work-content">
                                    <h3>{{ $ourFeatureDetail[$o]['service_title'] }}</h3>
                                    {!! $ourFeatureDetail[$o]['service_desc'] !!}
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section>
    @endif
    <!-- /Why Choose Us -->

    <!-- How It Works -->
    @if(is_array($whyChooseDetail) && count($whyChooseDetail) > 0)
        <section class="section work-section">
            <div class="container">
                <div class="section-heading aos" data-aos="fade-up">
                    <h2>Why <span>Trade With Us?</span></h2>
                    <p class="sub-title">Making industrial machinery trading simpler, faster, and more reliable for businesses across India.</p>
                </div>
                <div class="row justify-content-center ">
                    @for($w=0; $w < count($whyChooseDetail); $w++)
                        <div class="col-lg-4 col-md-6 d-flex">
                            <div class="work-grid w-100 aos" data-aos="fade-up">
                                @if($whyChooseDetail[$w]['service_image']!='' && file_exists(public_path('/uploads/service/'.$whyChooseDetail[$w]['service_image'])))
                                    <div class="work-icon">
                                        <div class="work-icon-inner">
                                            <img src="{{ asset('/uploads/service/'.$whyChooseDetail[$w]['service_image']) }}" alt="{{ $whyChooseDetail[$w]['service_title'] }}">
                                        </div>
                                    </div>
                                @endif
                                <div class="work-content">
                                    <h5>{{ $whyChooseDetail[$w]['service_title'] }}</h5>
                                    {!! $whyChooseDetail[$w]['service_desc'] !!}
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section>
    @endif
    <!-- /How It Works -->

    <!-- Testimonials -->
    @if(is_array($testimonialDetail) && count($testimonialDetail) > 0)
        <section class="section our-testimonials">
            <div class="container">
                <div class="section-heading aos" data-aos="fade-up">
                    <h2>Our <span>Testimonials</span></h2>
                    <p class="sub-title">Trusted by factory owners, plant engineers, and machinery buyers across India.</p>
                </div>
                <div class="row">
                    <div class="featured-slider-group aos" data-aos="fade-up">
                        <div class="owl-carousel testimonial-slide featured-venues-slider owl-theme">
                            <!-- Testimonials Item -->
                            @for($t=0; $t < count($testimonialDetail); $t++)
                                <div class="testimonial-group">
                                    <div class="testimonial-review">
                                        <div class="rating-point">
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <span > 5.0</span>
                                        </div>
                                        <h5>{{ $testimonialDetail[$t]['testimonial_designation'] }}</h5>
                                        {!! $testimonialDetail[$t]['testimonial_desc'] !!}
                                    </div>
                                    <div class="listing-venue-owner">
                                        @if($testimonialDetail[$t]['testimonial_image']!='' && file_exists(public_path('/uploads/testimonial/'.$testimonialDetail[$t]['testimonial_image'])))
                                            <a class="navigation">
                                                <img src="{{ asset('/uploads/testimonial/'.$testimonialDetail[$t]['testimonial_image']) }}" alt="{{ $testimonialDetail[$t]['testimonial_title'] }}" loading="lazy">
                                            </a>
                                        @endif
                                        <div class="testimonial-content">
                                            <h5><a href="javascript:;">{{ $testimonialDetail[$t]['testimonial_title'] }}</a></h5>
                                        </div>
                                    </div>
                                </div>
                        @endfor
                        <!-- /Testimonials Item -->
                        </div>
                    </div>

                    @if(is_array($sponsorDetail) && count($sponsorDetail) > 0)
                        <div class="brand-slider-group aos" data-aos="fade-up">
                            <div class="owl-carousel testimonial-brand-slider owl-theme">
                                @foreach($sponsorDetail as $sponsor)
                                    @if(!empty($sponsor['sponsor_image']) && file_exists(public_path('/uploads/sponsor/'.$sponsor['sponsor_image'])))
                                        <div class="brand-logos">
                                            <img src="{{ asset('/uploads/sponsor/'.$sponsor['sponsor_image']) }}" alt="{{ $sponsor['sponsor_title'] }}" loading="lazy">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif
    <!-- /Testimonials -->

    <!-- Latest News -->
    @if(is_array($blogDetail) && count($blogDetail) > 0)
        <section class="section latest-news">
            <div class="container">
                <div class="section-heading aos" data-aos="fade-up">
                    <h2>The Latest <span>News</span></h2>
                    <p class="sub-title">Practical buying guides, inspection checklists, and industry insights for pre-owned machinery.</p>
                </div>
                <div class="row" style="padding: 15px">
                    <div class="featured-slider-group ">
                        <div class="owl-carousel featured-venues-slider owl-theme">
                            <!-- News -->
                            @for($b=0; $b < count($blogDetail); $b++)
                                <div class="featured-venues-item aos" data-aos="fade-up">
                                    <div class="listing-item mb-0">
                                        <div class="listing-img">
                                            @if($blogDetail[$b]['blog_image']!='' && file_exists(public_path('/uploads/blog/'.$blogDetail[$b]['blog_image'])))
                                                <a href="{{ url('/blogs/'. $blogDetail[$b]['blog_slug']) }}">
                                                    <img src="{{ asset('/uploads/blog/'.$blogDetail[$b]['blog_image']) }}" alt="{{ $blogDetail[$b]['blog_title'] }}" loading="lazy">
                                                </a>
                                            @endif
                                        </div>
                                        <div class="listing-content news-content">
                                            <div class="listing-venue-owner listing-dates d-inline-flex align-items-center" style="gap: 6px;">
                                                <i class="feather-calendar" style="margin-right: 6px;"></i>{{ date('d M, Y', strtotime($blogDetail[$b]['blog_date'])) }}
                                            </div>
                                            <h3 class="listing-title">
                                                <a href="{{ url('/blogs/'. $blogDetail[$b]['blog_slug']) }}">{{ $blogDetail[$b]['blog_title'] }}</a>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                        @endfor
                        <!-- /News -->
                        </div>
                    </div>
                </div>

                <!-- View More -->
                <div class="view-all text-center aos" data-aos="fade-up">
                    <a href="{{ url('/blogs') }}" class="btn btn-secondary d-inline-flex align-items-center">View All News <span class="lh-1"><i class="feather-arrow-right-circle ms-2"></i></span></a>
                </div>
                <!-- View More -->
            </div>
        </section>
    @endif
    <!-- /Latest News -->

    <!-- Newsletter -->
    {{--<section class="section newsletter-sport">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="subscribe-style aos" data-aos="fade-up">
                        <div class="banner-blk">
                            <img src="{{ asset('image/newsletter.png') }}" class="img-fluid" alt="Subscribe">
                        </div>
                        <div class="banner-info ">
                            <img src="{{ asset('image/subscribe.svg') }}" class="img-fluid" alt="Subscribe">
                            <h2>Subscribe to Newsletter</h2>
                            <p>Just for you, exciting badminton news updates.</p>
                            <div class="subscribe-blk bg-white">
                                <div class="input-group align-items-center">
                                    <i class="feather-mail"></i>
                                    <input type="email" class="form-control" placeholder="Enter Email Address" aria-label="email">
                                    <div class="subscribe-btn-grp">
                                        <input type="submit" class="btn btn-secondary" value="Subscribe">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>--}}
    <!-- /Newsletter -->
@endsection

@section('page-js')
    <script>
        (function() {
            let debounceTimer = null;
            let activeIndex = -1;
            let currentData = [];
            
            function getDropdown(input) {
                const form = input.closest('.heroSearchForm');
                return form ? form.querySelector('.searchSuggestions') : null;
            }

            function closeDropdown(dropdown) {
                if (dropdown) {
                    dropdown.classList.add('d-none');
                }
                activeIndex = -1;
                currentData = [];
            }

            function closeAllDropdowns() {
                document.querySelectorAll('.searchSuggestions').forEach(function(dd) {
                    dd.classList.add('d-none');
                });
                activeIndex = -1;
                currentData = [];
            }

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            function selectText(input, text) {
                input.value = text;
                closeAllDropdowns();
                input.focus();
            }

            function renderSuggestions(dropdown, input, data) {
                currentData = data;
                activeIndex = -1;
                if (!data || data.length === 0) {
                    dropdown.innerHTML = '<div class="px-3 py-3 text-muted" style="font-size: 14px; text-align: left !important;">No results found</div>';
                    dropdown.classList.remove('d-none');
                    return;
                }

                let html = '';
                data.forEach(function(item, index) {
                    html += '<div class="suggestion-item px-3 py-2" data-index="' + index + '" data-text="' + escapeHtml(item.text) + '" style="cursor: pointer; border-bottom: 1px solid #f1f1f1; transition: background 0.15s; font-size: 14px; color: #333; text-align: left !important;">' +
                        escapeHtml(item.text) +
                        '</div>';
                });

                dropdown.innerHTML = html;
                dropdown.classList.remove('d-none');
            }

            function updateActiveItem(dropdown) {
                const items = dropdown.querySelectorAll('.suggestion-item');
                items.forEach(function(item, idx) {
                    item.style.background = (idx === activeIndex) ? '#f0f4ff' : 'transparent';
                });
            }

            // Delegate input events
            document.addEventListener('input', function(e) {
                if (e.target && e.target.classList.contains('heroSearchInput')) {
                    const input = e.target;
                    const dropdown = getDropdown(input);
                    if (!dropdown) return;

                    clearTimeout(debounceTimer);
                    const keyword = input.value.trim();
                    if (keyword.length < 3) {
                        closeDropdown(dropdown);
                        return;
                    }

                    debounceTimer = setTimeout(function() {
                        fetch('{{ route("search-suggestions") }}?q=' + encodeURIComponent(keyword), {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        })
                        .then(function(r) { return r.json(); })
                        .then(function(data) { renderSuggestions(dropdown, input, data); })
                        .catch(function() { closeDropdown(dropdown); });
                    }, 300);
                }
            });

            // Pause owl carousel on focus to prevent scrolling while typing
            document.addEventListener('focusin', function(e) {
                if (e.target && e.target.classList.contains('heroSearchInput')) {
                    if (typeof $ !== 'undefined' && $('.hero-carousel').length) {
                        $('.hero-carousel').trigger('stop.owl.autoplay');
                    }
                }
            });

            document.addEventListener('focusout', function(e) {
                if (e.target && e.target.classList.contains('heroSearchInput')) {
                    if (typeof $ !== 'undefined' && $('.hero-carousel').length) {
                        $('.hero-carousel').trigger('play.owl.autoplay');
                    }
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.target && e.target.classList.contains('heroSearchInput')) {
                    const input = e.target;
                    const dropdown = getDropdown(input);
                    if (!dropdown || dropdown.classList.contains('d-none')) return;

                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        activeIndex = Math.min(activeIndex + 1, currentData.length - 1);
                        updateActiveItem(dropdown);
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        activeIndex = Math.max(activeIndex - 1, -1);
                        updateActiveItem(dropdown);
                    } else if (e.key === 'Enter') {
                        e.preventDefault();
                        if (activeIndex >= 0 && currentData[activeIndex]) {
                            selectText(input, currentData[activeIndex].text);
                        } else {
                            const form = input.closest('.heroSearchForm');
                            if (form) form.submit();
                        }
                    } else if (e.key === 'Escape') {
                        closeDropdown(dropdown);
                    }
                }
            });

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('suggestion-item')) {
                    const input = e.target.closest('.heroSearchForm').querySelector('.heroSearchInput');
                    if (input) {
                        selectText(input, e.target.dataset.text);
                    }
                } else if (!e.target.classList.contains('heroSearchInput') && !e.target.closest('.searchSuggestions')) {
                    closeAllDropdowns();
                }
            });
        })();
    </script>
@endsection
