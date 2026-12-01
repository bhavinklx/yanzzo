@php
    $fileName = request()->route() ? request()->route()->getName() : '';
    $userInitials = collect(explode(' ', trim(Auth::user()->name ?? 'A')))
        ->filter()
        ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<!-- Sidebar wrapper starts -->
<nav id="sidebar" class="sidebar-wrapper">
    <!-- Sidebar profile starts -->
    <div class="sidebar-profile d-flex align-items-center">
        <div class="avatar-initials me-3 shadow-sm">
            {{ $userInitials }}
        </div>
        <div class="m-0 overflow-hidden">
            <h5 class="mb-1 profile-name text-nowrap text-truncate">{{ Auth::user()->name }}</h5>
            <p class="m-0 small profile-name text-nowrap text-truncate">{{ Auth::user()->getRoleNames()->first() ?? 'Administrator' }}</p>
        </div>
    </div>
    <!-- Sidebar profile ends -->

    <!-- Sidebar menu starts -->
    <div class="sidebarMenuScroll">
        <ul class="sidebar-menu">
            <li class="{{ ($fileName == 'dashboard') ? 'active current-page' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="ri-dashboard-3-line"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>

            @if(auth()->user()->can('user-list') || auth()->user()->can('role-list'))
                <li class="treeview {{ in_array($fileName, ['user-list', 'user-add', 'user-edit', 'user-changepassword', 'role-list', 'role-add', 'role-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-shield-user-line"></i>
                        <span class="menu-text">Administrators</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('user-list')
                            <li>
                                <a href="{{ route('user-list') }}" class="{{ ($fileName == 'user-list') ? 'active-sub' : '' }}">Administrator List</a>
                            </li>
                        @endcan
                        @can('user-add')
                            <li>
                                <a href="{{ route('user-add') }}" class="{{ in_array($fileName, ['user-add', 'user-edit']) ? 'active-sub' : '' }}">Add Administrator</a>
                            </li>
                        @endcan
                        @can('role-list')
                            <li>
                                <a href="{{ route('role-list') }}" class="{{ ($fileName == 'role-list') ? 'active-sub' : '' }}">Role List</a>
                            </li>
                        @endcan
                        @can('role-add')
                            <li>
                                <a href="{{ route('role-add') }}" class="{{ in_array($fileName, ['role-add', 'role-edit']) ? 'active-sub' : '' }}">Add Role</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('customer-list'))
                <li class="{{ in_array($fileName, ['customer-list', 'customer-detail']) ? 'active current-page' : '' }}">
                    <a href="{{ route('customer-list') }}">
                        <i class="ri-team-line"></i>
                        <span class="menu-text">Yanzzo Users</span>
                    </a>
                </li>
            @endif

            @if(auth()->user()->can('category-list') || auth()->user()->can('product-list'))
                <li class="treeview {{ in_array($fileName, ['category-list', 'category-add', 'category-edit', 'product-list', 'product-add', 'product-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-shopping-bag-3-line"></i>
                        <span class="menu-text">Products</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('category-list')
                            <li>
                                <a href="{{ route('category-list') }}" class="{{ ($fileName == 'category-list') ? 'active-sub' : '' }}">Category List</a>
                            </li>
                        @endcan
                        @can('category-add')
                            <li>
                                <a href="{{ route('category-add') }}" class="{{ in_array($fileName, ['category-add', 'category-edit']) ? 'active-sub' : '' }}">Add Category</a>
                            </li>
                        @endcan
                        @can('product-list')
                            <li>
                                <a href="{{ route('product-list') }}" class="{{ ($fileName == 'product-list') ? 'active-sub' : '' }}">Product List</a>
                            </li>
                        @endcan
                        @can('product-add')
                            <li>
                                <a href="{{ route('product-add') }}" class="{{ in_array($fileName, ['product-add', 'product-edit']) ? 'active-sub' : '' }}">Add Product</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('banner-list') || auth()->user()->can('banner-add'))
                <li class="treeview {{ in_array($fileName, ['banner-list', 'banner-add', 'banner-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-file-image-line"></i>
                        <span class="menu-text">Banners</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('banner-list')
                            <li>
                                <a href="{{ route('banner-list') }}" class="{{ ($fileName == 'banner-list') ? 'active-sub' : '' }}">Banner List</a>
                            </li>
                        @endcan
                        @can('banner-add')
                            <li>
                                <a href="{{ route('banner-add') }}" class="{{ in_array($fileName, ['banner-add', 'banner-edit']) ? 'active-sub' : '' }}">Add Banner</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('pages-list') || auth()->user()->can('pages-add'))
                <li class="treeview {{ in_array($fileName, ['pages-list', 'pages-add', 'pages-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-pantone-line"></i>
                        <span class="menu-text">Pages</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('pages-list')
                            <li>
                                <a href="{{ route('pages-list') }}" class="{{ ($fileName == 'pages-list') ? 'active-sub' : '' }}">Page List</a>
                            </li>
                        @endcan
                        @can('pages-add')
                            <li>
                                <a href="{{ route('pages-add') }}" class="{{ in_array($fileName, ['pages-add', 'pages-edit']) ? 'active-sub' : '' }}">Add Page</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('bcategory-list') || auth()->user()->can('blog-list'))
                <li class="treeview {{ in_array($fileName, ['bcategory-list', 'bcategory-add', 'bcategory-edit', 'blog-list', 'blog-add', 'blog-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-news-line"></i>
                        <span class="menu-text">Blogs</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('bcategory-list')
                            <li>
                                <a href="{{ route('bcategory-list') }}" class="{{ ($fileName == 'bcategory-list') ? 'active-sub' : '' }}">Category List</a>
                            </li>
                        @endcan
                        @can('bcategory-add')
                            <li>
                                <a href="{{ route('bcategory-add') }}" class="{{ in_array($fileName, ['bcategory-add', 'bcategory-edit']) ? 'active-sub' : '' }}">Add Category</a>
                            </li>
                        @endcan
                        @can('blog-list')
                            <li>
                                <a href="{{ route('blog-list') }}" class="{{ ($fileName == 'blog-list') ? 'active-sub' : '' }}">Blog List</a>
                            </li>
                        @endcan
                        @can('blog-add')
                            <li>
                                <a href="{{ route('blog-add') }}" class="{{ in_array($fileName, ['blog-add', 'blog-edit']) ? 'active-sub' : '' }}">Add Blog</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('testimonial-list') || auth()->user()->can('testimonial-add'))
                <li class="treeview {{ in_array($fileName, ['testimonial-list', 'testimonial-add', 'testimonial-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-chat-quote-line"></i>
                        <span class="menu-text">Testimonials</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('testimonial-list')
                            <li>
                                <a href="{{ route('testimonial-list') }}" class="{{ ($fileName == 'testimonial-list') ? 'active-sub' : '' }}">Testimonial List</a>
                            </li>
                        @endcan
                        @can('testimonial-add')
                            <li>
                                <a href="{{ route('testimonial-add') }}" class="{{ in_array($fileName, ['testimonial-add', 'testimonial-edit']) ? 'active-sub' : '' }}">Add Testimonial</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('service-list') || auth()->user()->can('service-add'))
                <li class="treeview {{ in_array($fileName, ['service-list', 'service-add', 'service-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-customer-service-2-line"></i>
                        <span class="menu-text">Services</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('service-list')
                            <li>
                                <a href="{{ route('service-list') }}" class="{{ ($fileName == 'service-list') ? 'active-sub' : '' }}">Service List</a>
                            </li>
                        @endcan
                        @can('service-add')
                            <li>
                                <a href="{{ route('service-add') }}" class="{{ in_array($fileName, ['service-add', 'service-edit']) ? 'active-sub' : '' }}">Add Service</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('sponsor-list') || auth()->user()->can('sponsor-add'))
                <li class="treeview {{ in_array($fileName, ['sponsor-list', 'sponsor-add', 'sponsor-edit']) ? 'active current-page' : '' }}">
                    <a href="javascript:void(0)">
                        <i class="ri-award-line"></i>
                        <span class="menu-text">Sponsors</span>
                    </a>
                    <ul class="treeview-menu">
                        @can('sponsor-list')
                            <li>
                                <a href="{{ route('sponsor-list') }}" class="{{ ($fileName == 'sponsor-list') ? 'active-sub' : '' }}">Sponsor List</a>
                            </li>
                        @endcan
                        @can('sponsor-add')
                            <li>
                                <a href="{{ route('sponsor-add') }}" class="{{ in_array($fileName, ['sponsor-add', 'sponsor-edit']) ? 'active-sub' : '' }}">Add Sponsor</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

            @if(auth()->user()->can('contact-list'))
                <li class="{{ ($fileName == 'contact-list') ? 'active current-page' : '' }}">
                    <a href="{{ route('contact-list') }}">
                        <i class="ri-mail-send-line"></i>
                        <span class="menu-text">Contact Inquiry</span>
                    </a>
                </li>
            @endif

            @if(auth()->user()->can('setting-edit'))
                <li class="{{ ($fileName == 'setting') ? 'active current-page' : '' }}">
                    <a href="{{ route('setting') }}">
                        <i class="ri-settings-5-line"></i>
                        <span class="menu-text">Settings</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
    <!-- Sidebar menu ends -->
</nav>
<!-- Sidebar wrapper ends -->
