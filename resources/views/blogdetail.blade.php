@extends("layouts.app")
@section('title', $blogDetail->blog_meta_title ?? DEFAULT_META_TITLE)
@section('keywords', $blogDetail->blog_meta_keyword ?? DEFAULT_META_KEYWORD)
@section('description', $blogDetail->blog_meta_desc ?? DEFAULT_META_DESCRIPTION)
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
    <section class="breadcrumb breadcrumb-list mb-0" style="background-image: url({{ $pageBanner }});">
        <div class="container">
            <h1 class="text-white">{{ $pagesDetail->page_title ?? '' }}</h1>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/'.$pagesDetail->page_slug) }}">{{ $pagesDetail->page_title ?? '' }}</a></li>
                <li>{{ $blogDetail->blog_title ?? '' }}</li>
            </ul>
        </div>
    </section>
    <!-- /Breadcrumb -->

    <!-- Page Content -->
    <div class="content blog-details py-5 mb-0">
        <div class="container">
            <div class="row g-4">
                <div class="col-sm-12 col-md-12 col-lg-8">
                    <!-- Blog -->
                    <div class="featured-venues-item">
                        <div class="listing-item blog-info">
                            @if($blogDetail->blog_image!='' && file_exists(public_path('/uploads/blog/'.$blogDetail->blog_image)))
                                <div class="listing-img">
                                    <img src="{{ asset('/uploads/blog/'.$blogDetail->blog_image) }}" class="img-fluid rounded" alt="{{ $blogDetail->blog_title }}">
                                </div>
                            @endif
                            <div class="listing-content news-content" style="padding: 24px 0px 24px 0px">
                                <div class="listing-venue-owner blog-detail-owner d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <span class="badge rounded-pill" style="background: rgba(13,110,122,0.1); color: #0d6e7a; font-weight: 600; padding: 7px 14px; font-size: 12px; line-height: 1.2;">
                                        {{ $bcategoryNameArray[$blogDetail->bcategory_id] ?? 'Guide' }}
                                    </span>
                                    <div class="text-muted" style="font-size: 14px; display: inline-flex; align-items: center;">
                                        <i class="feather-calendar" style="margin-right: 6px;"></i>{{ date('d M, Y', strtotime($blogDetail->blog_date)) }}
                                    </div>
                                </div>
                                <h2 class="listing-title mb-3">
                                    {{ $blogDetail->blog_title ?? '' }}
                                </h2>

                                {!! $blogDetail->blog_desc !!}
                            </div>
                        </div>
                        <div class="row align-items-center mt-2">
                            <div class="col-12">
                                <div class="d-flex align-items-center social-medias-wrapper">
                                    <h6>Share on :</h6>
                                    <div class="a2a_kit a2a_kit_size_32 a2a_default_style">
                                        <a class="a2a_button_facebook"></a>
                                        <a class="a2a_button_x"></a>
                                        <a class="a2a_button_linkedin"></a>
                                        <a class="a2a_button_whatsapp"></a>
                                        <a class="a2a_button_threads"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Blog -->
                </div>

                <aside class="col-sm-12 col-md-12 col-lg-4 blog-sidebar">
                    @if(isset($bcategoryDetail) && count($bcategoryDetail) > 0)
                        <div class="blog-sidebar-card">
                            <h4 class="border-bottom">Categories</h4>
                            <div class="blog-sidebar-inner">
                                <ul class="list-unstyled mb-0">
                                    @foreach($bcategoryDetail as $cat)
                                        @php $catCount = $totalBlogArray[$cat['bcategory_id']] ?? 0; @endphp
                                        @if($catCount > 0)
                                            <li class="mb-2">
                                                <a href="{{ route('blog', ['category' => $cat['bcategory_slug']]) }}" class="d-flex justify-content-between align-items-center text-dark text-decoration-none py-1">
                                                    <span>{{ $cat['bcategory_title'] }}</span>
                                                    <span class="badge bg-light text-dark border rounded-pill">{{ $catCount }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if(isset($popularDetail) && count($popularDetail) > 0)
                        <div class="blog-sidebar-card">
                            <h4 class="border-bottom">Popular Guides</h4>
                            <div class="blog-sidebar-inner">
                                <ul class="list-unstyled mb-0">
                                    @foreach($popularDetail as $pop)
                                        <li class="{{ !$loop->last ? 'mb-2 pb-2 border-bottom' : 'mb-0' }}">
                                            <a href="{{ url('/blogs/' . $pop['blog_slug']) }}" class="text-dark fw-semibold text-decoration-none d-block" style="font-size: 14px; line-height: 1.4;">
                                                {{ $pop['blog_title'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if(isset($recentDetail) && count($recentDetail) > 0)
                        <div class="blog-sidebar-card mb-0">
                            <h4 class="border-bottom">Recent Articles</h4>
                            <div class="blog-sidebar-inner">
                                @foreach($recentDetail as $rec)
                                    <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : 'mb-0' }}">
                                        @if(!empty($rec['blog_image']) && file_exists(public_path('/uploads/blog/' . $rec['blog_image'])))
                                            <a href="{{ url('/blogs/' . $rec['blog_slug']) }}" class="flex-shrink-0">
                                                <img src="{{ asset('/uploads/blog/' . $rec['blog_image']) }}" alt="{{ $rec['blog_title'] }}" class="rounded object-fit-cover" style="width: 72px; height: 52px;" loading="lazy">
                                            </a>
                                        @endif
                                        <div style="min-width: 0; flex: 1;">
                                            <a href="{{ url('/blogs/' . $rec['blog_slug']) }}" class="text-dark fw-semibold text-decoration-none d-block" style="font-size: 13px; line-height: 1.35;">
                                                {{ \Illuminate\Support\Str::limit($rec['blog_title'], 60) }}
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
    <!-- /Page Content -->
@endsection
@section('page-js')
    <script src="{{ \App\Helpers\SiteHelper::versionedAsset('js/page.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            AOS.init({
                duration:1200,
                once:true
            });
        });
    </script>
    <style>
        .blog-sidebar-card {
            background: #ffffff;
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid #edf1f5;
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.05);
        }
        .blog-sidebar-card h4.border-bottom {
            margin: 0 0 20px 0;
            padding: 0 0 16px 0;
            border-bottom: 1px solid #EAEDF0 !important;
            font-weight: 700;
            color: #192335;
        }
        .blog-sidebar-inner {
            border: 1px solid #EAEDF0;
            border-radius: 10px;
            padding: 16px;
            background: #ffffff;
        }
        .blog-sidebar-inner a:hover {
            color: #0d6e7a !important;
        }
    </style>
@endsection
