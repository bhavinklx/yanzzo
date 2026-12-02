@extends("layouts.app")
@section('title', $pagesDetail->page_meta_title ?? DEFAULT_META_TITLE)
@section('keywords', $pagesDetail->page_meta_keyword ?? DEFAULT_META_KEYWORD)
@section('description', $pagesDetail->page_meta_desc ?? DEFAULT_META_DESCRIPTION)
@section('canonical', url()->current())

@section('page-css')
@endsection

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
            @php
                $headerTitle = $pagesDetail->page_title ?? '';
                if (!empty($categorySlug)) {
                    $activeCat = $categoryDetail->firstWhere('category_slug', $categorySlug);
                    if ($activeCat) {
                        $headerTitle = $activeCat->category_title;
                    }
                }
            @endphp
            <h1 class="text-white">{{ $headerTitle }}</h1>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ route('machines') }}">{{ $pagesDetail->page_title ?? 'Machines' }}</a></li>
                @if(!empty($categorySlug) && $activeCat)
                    <li>{{ $activeCat->category_title }}</li>
                @endif
            </ul>
        </div>
    </section>
    <!-- /Breadcrumb -->

    <!-- Page Content -->
    <div class="content py-5">
        <div class="container">
            <div class="row align-items-start">
                <!-- Filter Sidebar -->
                <div class="col-xl-3 col-lg-4 col-md-12">
                    <button class="btn w-100 mb-3 d-lg-none d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#filterSidebar" aria-expanded="false" aria-controls="filterSidebar" style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); color: white; border-radius: 8px; font-weight: 600;">
                        <span><i class="feather-filter me-2"></i> Toggle Filters</span>
                        <i class="feather-chevron-down"></i>
                    </button>
                    
                    <div class="collapse d-lg-block" id="filterSidebar">
                        <div class="card filter-card border-0 shadow-sm mb-4 mt-0">
                            <div class="card-body p-0">
                                <div class="filter-header p-3 border-bottom d-flex justify-content-between align-items-center">
                                    <h4 class="fw-bold mb-0 mt-0" style="color: #2d4487; font-size: 18px; line-height: 1.2;">Filters</h4>
                                    <a href="{{ route('machines') }}" class="text-primary small fw-bold text-decoration-none">Reset All</a>
                                </div>

                            @php
                                $keyword = request('q');
                                $getFilterUrl = function($params) use ($categorySlug, $subcategorySlug, $locationId, $cityId, $sortBy, $keyword) {
                                    $query = [
                                        'q' => array_key_exists('q', $params) ? $params['q'] : $keyword,
                                        'category' => array_key_exists('category', $params) ? $params['category'] : $categorySlug,
                                        'subcategory' => array_key_exists('subcategory', $params) ? $params['subcategory'] : $subcategorySlug,
                                        'location' => array_key_exists('location', $params) ? $params['location'] : $locationId,
                                        'city' => array_key_exists('city', $params) ? $params['city'] : $cityId,
                                        'sort' => array_key_exists('sort', $params) ? $params['sort'] : $sortBy,
                                    ];
                                    if (isset($query['q']) && $query['q'] === '') $query['q'] = null;
                                    if (isset($query['category']) && $query['category'] === '') $query['category'] = null;
                                    if (isset($query['subcategory']) && $query['subcategory'] === '') $query['subcategory'] = null;
                                    if (isset($query['location']) && $query['location'] === '') $query['location'] = null;
                                    if (isset($query['city']) && $query['city'] === '') $query['city'] = null;
                                    if (isset($query['sort']) && $query['sort'] === '') $query['sort'] = null;

                                    return route('machines', array_filter($query));
                                };
                            @endphp

                            <!-- Search -->
                            <div class="filter-section p-3 border-bottom">
                                <form action="{{ route('machines') }}" method="GET" class="m-0" id="filterSearchForm">
                                    @if($categorySlug)
                                        <input type="hidden" name="category" value="{{ $categorySlug }}">
                                    @endif
                                    @if($subcategorySlug)
                                        <input type="hidden" name="subcategory" value="{{ $subcategorySlug }}">
                                    @endif
                                    @if($locationId)
                                        <input type="hidden" name="location" value="{{ is_array($locationId) ? implode(',', $locationId) : $locationId }}">
                                    @endif
                                    @if($cityId)
                                        <input type="hidden" name="city" value="{{ $cityId }}">
                                    @endif
                                    @if($sortBy && $sortBy != 'newest')
                                        <input type="hidden" name="sort" value="{{ $sortBy }}">
                                    @endif

                                    <div class="position-relative">
                                        <input type="text"
                                               name="q"
                                               id="sidebarSearchInput"
                                               value="{{ request('q') }}"
                                               class="form-control form-control-sm"
                                               placeholder="Search machines..."
                                               title="{{ request('q') }}"
                                               autocomplete="off"
                                               style="border-radius: 6px; font-size: 13px; height: 38px; padding-left: 12px; padding-right: 68px !important; text-overflow: ellipsis; border-color: #dee2e6;">
                                        
                                        <button type="button"
                                                id="clearSearchBtn"
                                                class="btn btn-link position-absolute p-0 text-muted d-flex align-items-center justify-content-center {{ request('q') ? '' : 'd-none' }}"
                                                title="Clear search input"
                                                style="right: 32px; top: 50%; transform: translateY(-50%); width: 22px; height: 22px; text-decoration: none; z-index: 5;">
                                            <i class="feather-x" style="font-size: 15px;"></i>
                                        </button>
                                        
                                        <button type="submit"
                                                class="btn btn-link position-absolute text-primary p-0 d-flex align-items-center justify-content-center"
                                                title="Search"
                                                style="right: 8px; top: 50%; transform: translateY(-50%); width: 22px; height: 22px; text-decoration: none; z-index: 5;">
                                            <i class="feather-search" style="font-size: 15px;"></i>
                                        </button>

                                        <div class="d-none sidebarSearchSuggestions" style="position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #fff; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 1050; max-height: 250px; overflow-y: auto; border: 1px solid #e2e8f0;">
                                            <!-- suggestions injected here -->
                                        </div>
                                    </div>

                                    @if(request('q'))
                                        <div class="mt-2 d-flex align-items-center justify-content-between p-2 rounded bg-light border" style="font-size: 11px;">
                                            <div class="text-truncate me-2" title="{{ request('q') }}">
                                                <span class="text-muted">Filtering by:</span> <strong class="text-dark">"{{ request('q') }}"</strong>
                                            </div>
                                            <a href="{{ $getFilterUrl(['q' => '']) }}" class="text-danger fw-bold text-decoration-none d-flex align-items-center" title="Remove search filter" style="font-size: 11px; white-space: nowrap;">
                                                <span>Clear</span> <i class="feather-x ms-1"></i>
                                            </a>
                                        </div>
                                    @endif
                                </form>
                            </div>

                            <!-- Categories -->
                            <div class="filter-section p-3 border-bottom">
                                <h5 class="fw-bold mb-3 d-flex justify-content-between align-items-center" style="font-size: 15px;">
                                    Categories
                                </h5>
                                <div class="filter-list-scroll" style="max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                                    <ul class="filter-list list-unstyled mb-0" style="padding-right: 6px;">
                                        @foreach($categoryDetail as $category)
                                            @php
                                                $isCategoryActive = ($categorySlug == $category->category_slug);
                                                $hasSubcats = $category->subCategory && $category->subCategory->count() > 0;
                                            @endphp
                                            <li class="mb-1">
                                                <div class="d-flex justify-content-between align-items-start gap-2 px-2 py-1 rounded {{ $isCategoryActive ? 'bg-light' : '' }}" style="{{ $isCategoryActive ? 'background: rgba(13,110,122,0.08) !important;' : '' }}">
                                                    <div class="d-flex align-items-start gap-2" style="min-width: 0; flex: 1;">
                                                        @if($hasSubcats)
                                                            <a href="javascript:void(0);" class="text-muted flex-shrink-0" style="margin-top: 2px;" onclick="toggleFilterList('subcats_{{ $category->category_id }}', this)">
                                                                <i class="feather-{{ $isCategoryActive ? 'minus' : 'plus' }}-square" style="font-size: 15px;"></i>
                                                            </a>
                                                        @endif
                                                        <a href="{{ $getFilterUrl(['category' => $category->category_slug, 'subcategory' => '']) }}"
                                                           class="text-decoration-none {{ $isCategoryActive ? 'text-primary fw-bold' : 'text-dark' }}"
                                                           style="font-size: 13.5px; font-weight: 600; line-height: 1.35; word-break: break-word;">
                                                            {{ $category->category_title }}
                                                        </a>
                                                    </div>
                                                    @if($hasSubcats)
                                                        <span class="badge rounded-pill flex-shrink-0" style="font-size: 10px; background: #f8f9fa; color: #555; border: 1px solid #e6e9ef; font-weight: 600; padding: 4px 8px;">{{ $category->subCategory->sum('product_count') }}</span>
                                                    @endif
                                                </div>
                                                @if($hasSubcats)
                                                    <ul class="list-unstyled mt-1 mb-2 {{ $isCategoryActive ? '' : 'd-none' }}" id="subcats_{{ $category->category_id }}" style="margin-left: 14px; border-left: 2px solid #e9eef5; padding-left: 14px;">
                                                        @foreach($category->subCategory as $sub)
                                                            <li class="mb-1">
                                                                <a href="{{ $getFilterUrl(['category' => $category->category_slug, 'subcategory' => $sub->category_slug]) }}"
                                                                   class="text-decoration-none d-flex justify-content-between align-items-center gap-2 py-1 {{ $subcategorySlug == $sub->category_slug ? 'text-primary fw-bold' : 'text-dark' }}"
                                                                   style="font-size: 12.5px; opacity: 0.88;">
                                                                    <span style="min-width: 0; flex: 1; line-height: 1.3; word-break: break-word;">{{ $sub->category_title }}</span>
                                                                    <span class="small text-muted flex-shrink-0">({{ $sub->product_count }})</span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <!-- Location -->
                            <div class="filter-section p-3">
                                <h5 class="fw-bold mb-3 d-flex justify-content-between align-items-center" style="font-size: 15px;">
                                    Location
                                </h5>
                                <div class="filter-list-scroll" style="max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                                    <ul class="filter-list list-unstyled mb-0" style="padding-right: 6px;">
                                        @foreach($stateDetail as $state)
                                            @php
                                                $isStateActive = ($locationId == $state->state_id);

                                                $hasActiveCity = false;
                                                foreach($state->cities as $city) {
                                                    if($cityId == $city->city_id) {
                                                        $hasActiveCity = true;
                                                        break;
                                                    }
                                                }

                                                $isOpen = $isStateActive || $hasActiveCity;
                                            @endphp
                                            <li class="mb-2">
                                                <div class="d-flex justify-content-between align-items-center gap-2 px-2 py-1 rounded">
                                                    <div class="d-flex align-items-center gap-2" style="min-width: 0; flex: 1;">
                                                        <a href="javascript:void(0);" class="text-muted city-toggle flex-shrink-0" onclick="toggleCities('{{ $state->state_id }}', this)">
                                                            <i class="feather-{{ $isOpen ? 'minus' : 'plus' }}-square" style="font-size: 15px;"></i>
                                                        </a>
                                                        <a href="{{ $getFilterUrl(['location' => $state->state_id, 'city' => '']) }}"
                                                           class="text-decoration-none {{ $isStateActive ? 'text-primary' : 'text-dark' }}"
                                                           style="font-size: 13.5px; font-weight: 600; line-height: 1.35;">
                                                            {{ $state->state_name }}
                                                        </a>
                                                    </div>
                                                    <span class="badge rounded-pill flex-shrink-0" style="font-size: 10px; background: #f8f9fa; color: #555; border: 1px solid #e6e9ef; font-weight: 600; padding: 4px 8px;">{{ $state->product_count }}</span>
                                                </div>

                                                <ul class="list-unstyled mt-1 mb-2 city-list {{ $isOpen ? '' : 'd-none' }}" id="cities_{{ $state->state_id }}" style="margin-left: 14px; border-left: 2px solid #e9eef5; padding-left: 14px;">
                                                    @foreach($state->cities as $city)
                                                        <li class="mb-1">
                                                            <a href="{{ $getFilterUrl(['location' => $state->state_id, 'city' => $city->city_id]) }}"
                                                               class="text-decoration-none d-flex justify-content-between align-items-center {{ $cityId == $city->city_id ? 'text-primary fw-bold' : 'text-dark' }}"
                                                               style="font-size: 13px; opacity: 0.8;">
                                                                <span>{{ $city->city_name }}</span>
                                                                <span class="ms-1 small text-muted">({{ $city->product_count }})</span>
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <!-- /Filter Sidebar -->

                <div class="col-xl-9 col-lg-8 col-md-12">
                    <!-- Sort By / Count -->
                    <div class="sortby-section bg-white p-3 rounded shadow-sm mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="flex-wrap: wrap;">
                        <div class="count-search mt-0">
                            @php
                                $activeCategoryName = null;
                                if (!empty($categorySlug)) {
                                    $activeCat = $categoryDetail->firstWhere('category_slug', $categorySlug);
                                    if ($activeCat) {
                                        $activeCategoryName = $activeCat->category_title;
                                    }
                                }
                            @endphp
                            <p class="mb-0 text-dark fw-medium mt-0" style="line-height: 1.2;">Found <span>{{ $productDetail->total() }}</span> Machines{{ $activeCategoryName ? ' for ' . $activeCategoryName : ' for you' }}</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-muted small me-2">Sort By:</span>
                            <select class="form-select form-select-sm border shadow-none" onchange="window.location.href=this.value" style="width: auto; min-width: 170px; cursor: pointer; font-size: 13px; border-color: #eee !important; padding-right: 25px;">
                                <option value="{{ $getFilterUrl(['sort' => 'newest']) }}" {{ $sortBy == 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="{{ $getFilterUrl(['sort' => 'price-low']) }}" {{ $sortBy == 'price-low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="{{ $getFilterUrl(['sort' => 'price-high']) }}" {{ $sortBy == 'price-high' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </div>
                    </div>

                    <!-- Active Filter Chips -->
                    @if($categorySlug || $subcategorySlug || $locationId || $cityId || $keyword)
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="small text-muted fw-semibold me-1">Active Filters:</span>
                            @if($keyword)
                                <a href="{{ $getFilterUrl(['q' => '']) }}" class="badge rounded-pill bg-white text-dark border text-decoration-none px-3 py-2 shadow-sm">
                                    Search: "{{ $keyword }}" <i class="feather-x ms-1 text-danger"></i>
                                </a>
                            @endif
                            @if($categorySlug)
                                <a href="{{ $getFilterUrl(['category' => '', 'subcategory' => '']) }}" class="badge rounded-pill bg-white text-dark border text-decoration-none px-3 py-2 shadow-sm">
                                    {{ $activeCategoryName ?? $categorySlug }} <i class="feather-x ms-1 text-danger"></i>
                                </a>
                            @endif
                            @if($subcategorySlug)
                                <a href="{{ $getFilterUrl(['subcategory' => '']) }}" class="badge rounded-pill bg-white text-dark border text-decoration-none px-3 py-2 shadow-sm">
                                    {{ str_replace('-', ' ', ucwords($subcategorySlug)) }} <i class="feather-x ms-1 text-danger"></i>
                                </a>
                            @endif
                            @if($locationId)
                                @php $activeState = $stateDetail->firstWhere('state_id', $locationId); @endphp
                                <a href="{{ $getFilterUrl(['location' => '', 'city' => '']) }}" class="badge rounded-pill bg-white text-dark border text-decoration-none px-3 py-2 shadow-sm">
                                    State: {{ $activeState->state_name ?? $locationId }} <i class="feather-x ms-1 text-danger"></i>
                                </a>
                            @endif
                            @if($cityId)
                                <a href="{{ $getFilterUrl(['city' => '']) }}" class="badge rounded-pill bg-white text-dark border text-decoration-none px-3 py-2 shadow-sm">
                                    City Filter <i class="feather-x ms-1 text-danger"></i>
                                </a>
                            @endif
                            <a href="{{ route('machines') }}" class="small text-danger fw-bold ms-1 text-decoration-none">Clear all</a>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Items -->
                        @if(count($productDetail) > 0) @for($p=0; $p < count($productDetail); $p++)
                            <div class="col-xl-4 col-lg-6 col-md-6 mb-4 d-flex">
                                @include('partials.machine-card', ['product' => $productDetail[$p]])
                            </div>
                        @endfor @else
                            <div class="col-12 text-center py-5">
                                <div class="mb-4"><i class="feather-search" style="font-size: 50px; color: #ddd;"></i></div>
                                <h4>No Machines Found</h4>
                                <p class="text-muted">Try adjusting your filters or search criteria.</p>
                                <a href="{{ route('machines') }}" class="btn btn-primary">Clear All Filters</a>
                            </div>
                        @endif
                        <!-- /Items -->

                        <!--Pagination-->
                        @if($productDetail->hasPages())
                            <div class="col-12">
                                <div class="blog-pagination mt-4 d-flex justify-content-center">
                                    {{ $productDetail->links() }}
                                </div>
                            </div>
                        @endif
                        <!--Pagination-->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page-js')
    <script>
        function toggleFilterList(targetId, element) {
            var target = document.getElementById(targetId);
            if (!target) return;
            var icon = element.querySelector('i');
            if (target.classList.contains('d-none')) {
                target.classList.remove('d-none');
                if (icon) { icon.classList.remove('feather-plus-square'); icon.classList.add('feather-minus-square'); }
            } else {
                target.classList.add('d-none');
                if (icon) { icon.classList.remove('feather-minus-square'); icon.classList.add('feather-plus-square'); }
            }
        }
        function toggleCities(stateId, element) {
            toggleFilterList('cities_' + stateId, element);
        }

        // Sidebar Search Enhancements
        (function() {
            var searchInput = document.getElementById('sidebarSearchInput');
            var clearBtn = document.getElementById('clearSearchBtn');
            var searchForm = document.getElementById('filterSearchForm');
            var suggestionsBox = document.querySelector('.sidebarSearchSuggestions');
            var debounceTimer = null;
            var currentSuggestions = [];
            var activeSuggestionIdx = -1;

            if (!searchInput) return;

            // Auto-select text on focus so user can immediately type to replace long search string
            searchInput.addEventListener('focus', function() {
                if (this.value) {
                    this.select();
                }
            });

            // Toggle clear button and trigger suggestions on typing
            searchInput.addEventListener('input', function() {
                var val = this.value.trim();
                if (clearBtn) {
                    if (val.length > 0) {
                        clearBtn.classList.remove('d-none');
                    } else {
                        clearBtn.classList.add('d-none');
                    }
                }

                clearTimeout(debounceTimer);
                if (val.length < 3) {
                    closeSuggestions();
                    return;
                }

                debounceTimer = setTimeout(function() {
                    fetch('{{ route("search-suggestions") }}?q=' + encodeURIComponent(val), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        renderSuggestions(data);
                    })
                    .catch(function() {
                        closeSuggestions();
                    });
                }, 300);
            });

            // Fast clear button handler
            if (clearBtn) {
                clearBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    searchInput.value = '';
                    clearBtn.classList.add('d-none');
                    searchInput.focus();
                    closeSuggestions();
                });
            }

            function renderSuggestions(data) {
                if (!suggestionsBox) return;
                currentSuggestions = data || [];
                activeSuggestionIdx = -1;

                if (!data || data.length === 0) {
                    suggestionsBox.innerHTML = '<div class="px-3 py-2 text-muted small">No matches found</div>';
                    suggestionsBox.classList.remove('d-none');
                    return;
                }

                var html = '';
                data.forEach(function(item, idx) {
                    var icon = item.type === 'Product' ? 'feather-box' : 'feather-grid';
                    html += '<div class="sidebar-suggest-item px-3 py-2 d-flex align-items-center justify-content-between" data-index="' + idx + '" data-text="' + encodeURIComponent(item.text) + '" style="cursor: pointer; border-bottom: 1px solid #f5f5f5; font-size: 13px; color: #333; transition: background 0.15s;">' +
                                '<span class="text-truncate me-2">' + escapeHtml(item.text) + '</span>' +
                                '<span class="badge bg-light text-muted border" style="font-size: 10px;">' + (item.type || 'Item') + '</span>' +
                            '</div>';
                });

                suggestionsBox.innerHTML = html;
                suggestionsBox.classList.remove('d-none');
            }

            function escapeHtml(text) {
                var div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            function closeSuggestions() {
                if (suggestionsBox) {
                    suggestionsBox.classList.add('d-none');
                    suggestionsBox.innerHTML = '';
                    currentSuggestions = [];
                    activeSuggestionIdx = -1;
                }
            }

            // Keyboard navigation for suggestions
            searchInput.addEventListener('keydown', function(e) {
                if (!suggestionsBox || suggestionsBox.classList.contains('d-none')) return;

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeSuggestionIdx = Math.min(activeSuggestionIdx + 1, currentSuggestions.length - 1);
                    updateActiveItem();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeSuggestionIdx = Math.max(activeSuggestionIdx - 1, -1);
                    updateActiveItem();
                } else if (e.key === 'Enter') {
                    if (activeSuggestionIdx >= 0 && currentSuggestions[activeSuggestionIdx]) {
                        e.preventDefault();
                        selectSuggestion(currentSuggestions[activeSuggestionIdx].text);
                    }
                } else if (e.key === 'Escape') {
                    closeSuggestions();
                }
            });

            function updateActiveItem() {
                var items = suggestionsBox.querySelectorAll('.sidebar-suggest-item');
                items.forEach(function(item, idx) {
                    item.style.backgroundColor = (idx === activeSuggestionIdx) ? '#f0f4ff' : 'transparent';
                });
            }

            function selectSuggestion(text) {
                searchInput.value = text;
                closeSuggestions();
                if (searchForm) {
                    searchForm.submit();
                }
            }

            // Click delegation for suggestions
            document.addEventListener('click', function(e) {
                var item = e.target.closest('.sidebar-suggest-item');
                if (item) {
                    var text = decodeURIComponent(item.dataset.text);
                    selectSuggestion(text);
                } else if (!e.target.closest('#filterSearchForm')) {
                    closeSuggestions();
                }
            });
        })();
    </script>
@endsection
