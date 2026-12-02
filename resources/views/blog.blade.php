@extends("layouts.app")
@section('title', $pagesDetail->page_meta_title ?? DEFAULT_META_TITLE)
@section('keywords', $pagesDetail->page_meta_keyword ?? DEFAULT_META_KEYWORD)
@section('description', $pagesDetail->page_meta_desc ?? DEFAULT_META_DESCRIPTION)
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
                <li>{{ $pagesDetail->page_title ?? '' }}</li>
            </ul>
        </div>
    </section>
    <!-- /Breadcrumb -->

    <!-- Page Content -->
    <div class="content contact-group mb-0">
        <section class="seller-section">
            <div class="container">
                @if(isset($bcategoryDetail) && count($bcategoryDetail) > 0)
                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4 pb-2">
                        <a href="{{ route('blog') }}"
                           class="btn btn-sm rounded-pill px-4 py-2 fw-semibold {{ empty($bcategorySlug) ? 'text-white' : 'btn-outline-secondary bg-white text-dark' }}"
                           style="{{ empty($bcategorySlug) ? 'background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); border: none;' : '' }}">
                            All Articles
                        </a>
                        @foreach($bcategoryDetail as $cat)
                            <a href="{{ route('blog', ['category' => $cat['bcategory_slug']]) }}"
                               class="btn btn-sm rounded-pill px-4 py-2 fw-semibold {{ ($bcategorySlug ?? '') === $cat['bcategory_slug'] ? 'text-white' : 'btn-outline-secondary bg-white text-dark' }}"
                               style="{{ ($bcategorySlug ?? '') === $cat['bcategory_slug'] ? 'background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); border: none;' : '' }}">
                                {{ $cat['bcategory_title'] }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="row" id="filter_by">
                    @if(is_array($blogDetail) && count($blogDetail) > 0)
                        @for($b=0; $b < count($blogDetail); $b++)
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4 mb-4 d-flex">
                                <!-- Blog -->
                                <div class="featured-venues-item w-100">
                                    <div class="listing-item h-100 d-flex flex-column">
                                        <div class="listing-img">
                                            @if($blogDetail[$b]['blog_image']!='' && file_exists(public_path('/uploads/blog/'.$blogDetail[$b]['blog_image'])))
                                                <a href="{{ url('/' . $pagesDetail->page_slug . '/'. $blogDetail[$b]['blog_slug']) }}">
                                                    <img src="{{ asset('/uploads/blog/'.$blogDetail[$b]['blog_image']) }}" class="img-fluid" alt="{{ $blogDetail[$b]['blog_title'] }}" loading="lazy">
                                                </a>
                                            @endif
                                        </div>
                                        <div class="listing-content news-content d-flex flex-column flex-grow-1">
                                            <div class="listing-venue-owner d-flex justify-content-between align-items-center gap-2 mb-3">
                                                <span class="badge rounded-pill" style="background: rgba(13,110,122,0.1); color: #0d6e7a; font-weight: 600; padding: 7px 14px; font-size: 12px; line-height: 1.2;">
                                                    {{ $bcategoryNameArray[$blogDetail[$b]['bcategory_id']] ?? 'Guide' }}
                                                </span>
                                                <div class="text-muted text-nowrap" style="font-size: 13px; display: inline-flex; align-items: center;">
                                                    <i class="feather-calendar" style="margin-right: 6px;"></i>{{ date('d M, Y', strtotime($blogDetail[$b]['blog_date'])) }}
                                                </div>
                                            </div>
                                            <h3 class="listing-title blog-title">
                                                <a href="{{ url('/' . $pagesDetail->page_slug . '/'. $blogDetail[$b]['blog_slug']) }}">{{ $blogDetail[$b]['blog_title'] }}</a>
                                            </h3>
                                            <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.5;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags((string) ($blogDetail[$b]['blog_short_desc'] ?? '')), 110, '...') }}
                                            </p>
                                            <div class="listing-button read-new text-center mt-auto">
                                                <a href="{{ url('/' . $pagesDetail->page_slug . '/'. $blogDetail[$b]['blog_slug']) }}"><span>Read Article</span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Blog -->
                            </div>
                        @endfor
                    @else
                        <div class="col-12 text-center py-5">
                            <h4>No articles found in this category yet.</h4>
                            <a href="{{ route('blog') }}" class="btn btn-primary mt-2">View All Articles</a>
                        </div>
                    @endif
                </div>

                <div class="view-all text-center aos blog-pagination" data-aos="fade-up" id="view_message">
                    <a href="javascript: void(0);" onclick="load_blog()" class="btn btn-secondary d-inline-flex align-items-center">Load More<span class="lh-1"><i class="feather-arrow-right-circle ms-2"></i></span></a>
                </div>
            </div>
        </section>
    </div>
    <!-- /Page Content -->

    <!-- /Page Content -->
    <input type="hidden" id="page" value="2">
    <input type="hidden" id="rows" value="{{ $pagecount }}">
    <input type="hidden" id="allrows" value="{{ $rows }}">
    <input type="hidden" id="bcategory_slug" value="{{ $bcategorySlug ?? '' }}">
@endsection
@section('page-js')
    <script>
        $(document).ready(function () {
            if(parseInt($("#rows").val()) >= parseInt($("#allrows").val())){
                $('#view_message').html('');
            }
        });

        function load_blog()
        {
            var page = $("#page").val();
            var category = $("#bcategory_slug").val();
            $("#view_message").html('<span class="btn btn-secondary disabled"><i class="fas fa-spinner fa-spin me-2"></i>Loading...</span>');
            setTimeout(function (){
                $.ajax({
                    url: "{{ route('blog') }}",
                    type: "GET",
                    data: { act:'load_blog', page:page, category:category },
                    success: function (response) {
                        //alert(response)
                        $('#filter_by').append(response);
                        if (response == '') {
                            $('#view_message').html('');
                        } else {
                            var start_no = parseInt($("#page").val()) + 1;
                            $("#rows").val(parseInt($("#page").val()) * 9);
                            $("#page").val(parseInt(start_no));
                            if(parseInt($("#rows").val()) >= parseInt($("#allrows").val())){
                                $('#view_message').html('');
                            } else {
                                $('#view_message').html('<a href="javascript: void(0);" onclick="load_blog()" class="btn btn-secondary d-inline-flex align-items-center">Load More<span class="lh-1"><i class="feather-arrow-right-circle ms-2"></i></span></a>');
                            }
                        }
                    }
                });
            }, 100)
        }
    </script>
@endsection
