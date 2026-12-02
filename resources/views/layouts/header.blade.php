<!-- Header -->
@php
    $navData = \App\Helpers\SiteHelper::getNavigationData();
    $headerPages = $navData['headerPages'];
    $subPagesByParent = $navData['subPagesByParent'];
    $headerCategories = $navData['headerCategories'];
    $loggedCustomerId = session()->has('customer_id') ? (int) session('customer_id') : 0;
    $unreadHeader = \App\Helpers\SiteHelper::getUnreadChatCount($loggedCustomerId);
@endphp
<header class="header header-trans">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg header-nav">
            <div class="navbar-header" style="position: relative;">
                <a id="mobile_btn" href="javascript:void(0);" aria-label="Open navigation menu">
                    <span class="bar-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </a>
                <a href="{{ url('/') }}" class="navbar-brand logo">
                    <img src="{{ asset('image/logo.png') }}" class="img-fluid" alt="Yanzzo Logo">
                </a>
                <a href="{{ $loggedCustomerId > 0 ? url('/seller-inquiry') : 'javascript:void(0)' }}"
                    onclick="{{ $loggedCustomerId > 0 ? '' : 'return signin_popup()' }}"
                    class="btn-sell-new d-lg-none"
                    style="position: absolute; right: 0px; top: 50%; transform: translateY(-50%); padding: 6px 12px; font-size: 13px; font-weight: 600;">
                    <i class="feather-plus-circle me-1"></i> SELL
                </a>
            </div>
            <div class="main-menu-wrapper">
                <div class="menu-header">
                    <a href="{{ url('/') }}" class="menu-logo">
                        <img src="{{ asset('image/logo.png') }}" class="img-fluid" alt="Yanzzo Logo">
                    </a>
                    <a id="menu_close" class="menu-close" href="javascript:void(0);" aria-label="Close navigation menu"> <i class="fas fa-times"></i></a>
                </div>
                <ul class="main-nav">
                    @if(isset($headerPages) && count($headerPages) > 0)
                        @foreach($headerPages as $pages)
                            @php
                                if ($pages->page_link != '') {
                                    $SITE_URL = ($pages->page_link != '#') ? $pages->page_link : 'javascript: void(0)';
                                } elseif ($pages->page_slug == 'home') {
                                    $SITE_URL = url('/');
                                } else {
                                    $SITE_URL = url($pages->page_slug);
                                }
                                $ACTIVE_LINK = (url()->current() == $SITE_URL) ? 'active' : '';
                                $subPages = $subPagesByParent->get($pages->page_id, collect());
                                $categories = ($pages->page_id == 3) ? $headerCategories : collect();
                            @endphp
                            @if($subPages->count() > 0 || $categories->count() > 0)
                                <li class="has-submenu {{ $ACTIVE_LINK }}">
                                    <a href="{{ ($pages->page_id == 3) ? $SITE_URL : 'javascript: void (0);' }}">{{ $pages->page_title }}
                                        <i class="fas fa-chevron-down"></i></a>
                                    <ul class="submenu">
                                        @foreach($subPages as $sub)
                                            @php
                                                if ($sub->page_link != '') {
                                                    $SUB_URL = ($sub->page_link != '#') ? $sub->page_link : 'javascript: void(0)';
                                                } elseif ($sub->page_slug == 'home') {
                                                    $SUB_URL = url('/');
                                                } else {
                                                    $SUB_URL = url($sub->page_slug);
                                                }
                                            @endphp
                                            <li><a href="{{ $SUB_URL }}">{{ $sub->page_title }}</a></li>
                                        @endforeach
                                        @foreach($categories as $cat)
                                            <li><a href="{{ url($pages->page_slug . '?category=' . $cat->category_slug) }}">{{ $cat->category_title }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li class="{{ $ACTIVE_LINK }}"><a href="{{ $SITE_URL }}">{{ $pages->page_title }}</a></li>
                            @endif
                        @endforeach
                    @endif
                    @if($loggedCustomerId > 0)
                        <li class="login-link">
                            <a href="javascript: void (0)"><span><i class="feather-users"></i></span> {{ Session::get('customer_name') }}</a>
                        </li>
                        <li class="login-link">
                            <a href="{{ url('/my-account') }}">Dashboard</a>
                        </li>
                        <li class="login-link">
                            <a href="{{ url('/seller-inquiry') }}" class="text-white fw-bold mx-3 mt-2 rounded"
                                style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); padding: 10px 15px; text-align: center;">Sell
                                Your Machine</a>
                        </li>
                        <li class="login-link">
                            <a href="{{ url('/my-listing') }}">My Machines</a>
                        </li>
                        <li class="login-link">
                            <a href="{{ url('/chat') }}">Messages
                                @if($unreadHeader > 0)
                                    <span class="badge badge-danger rounded-circle ms-1"
                                        style="background: #ff4d4d; font-size: 8px; width: 14px; height: 14px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">{{ $unreadHeader }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="login-link">
                            <a href="javascript: void (0)" onclick="return logout()">Logout</a>
                        </li>
                    @else
                        <li class="login-link">
                            <a href="javascript: void (0)" onclick="return signin_popup()"
                                class="text-white fw-bold mx-3 mt-2 rounded"
                                style="background: linear-gradient(135deg, #0d6e7a 0%, #39a68d 100%); padding: 10px 15px; text-align: center;">Sell</a>
                        </li>
                        <li class="login-link">
                            <a href="javascript: void (0)" onclick="return signin_popup()">Login</a>
                        </li>
                    @endif
                </ul>
            </div>
            <ul class="nav header-navbar-rht">
                @if($loggedCustomerId > 0)
                    <li class="nav-item">
                        <div class="user-header-dropdown">
                            <a href="javascript:void(0)" class="user-header-toggle">
                                <i class="feather-user"></i> <span
                                    class="user-name-text">{{ Session::get('customer_name') }}</span> <i
                                    class="fas fa-chevron-down" style="font-size:10px;"></i>
                            </a>
                            <div class="user-header-menu">
                                <a class="user-header-item" href="{{ url('/my-account') }}"><i
                                        class="feather-grid"></i>Dashboard</a>
                                <a class="user-header-item" href="{{ url('/seller-inquiry') }}"><i
                                        class="feather-plus-square"></i> Sell Your Machine</a>
                                <a class="user-header-item" href="{{ url('/my-listing') }}"><i class="feather-list"></i> My
                                    Machines</a>
                                <a class="user-header-item" href="{{ url('/chat') }}">
                                    <i class="feather-message-square"></i> Messages
                                    @if($unreadHeader > 0)
                                        <span class="badge badge-danger rounded-circle ms-1"
                                            style="background: #ff4d4d; font-size: 8px; width: 14px; height: 14px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">{{ $unreadHeader }}</span>
                                    @endif
                                </a>
                                <a class="user-header-item" href="javascript:void(0)" onclick="return logout()"><i
                                        class="feather-log-out"></i> Logout</a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="{{ url('/seller-inquiry') }}" class="btn-sell-new">
                            <i class="feather-plus-circle me-1"></i> SELL
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="javascript: void (0)" onclick="return signin_popup()" class="btn-sell-new">
                            <i class="feather-user me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="javascript: void (0)" onclick="return signin_popup()" class="btn-sell-new">
                            <i class="feather-plus-circle me-1"></i> SELL
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</header>
<!-- /Header -->
