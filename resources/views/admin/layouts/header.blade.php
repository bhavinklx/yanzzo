@php
    $pendingProductCount = 0;
    if (auth()->check() && auth()->user()->can('product-list')) {
        $pendingProductCount = \App\Models\Product::where('product_status', '0')->count();
    }
    $userInitials = collect(explode(' ', trim(Auth::user()->name ?? 'A')))
        ->filter()
        ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<!-- App header starts -->
<div class="app-header d-flex align-items-center justify-content-between">
    <!-- Toggle buttons & Brand Logo starts -->
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="toggle-sidebar" title="Toggle Menu">
            <i class="ri-menu-line"></i>
        </button>
        <button type="button" class="pin-sidebar" title="Collapse / Pin Sidebar">
            <i class="ri-menu-fold-line"></i>
        </button>
        <a href="{{ route('dashboard') }}"
           class="header-brand-pill d-inline-flex align-items-center bg-white rounded-3 px-2 py-1 shadow-sm ms-1 text-decoration-none"
           title="Yanzzo Admin Dashboard">
            <img src="{{ asset('image/logo.png') }}" alt="Yanzzo" class="header-brand-logo">
        </a>
    </div>
    <!-- Toggle buttons & Brand Logo ends -->

    <!-- App header actions starts -->
    <div class="header-actions d-flex align-items-center gap-2">
        @if(auth()->user()->can('product-list'))
            <a href="{{ route('product-list', ['status' => '0']) }}"
               class="btn btn-sm {{ $pendingProductCount > 0 ? 'btn-warning text-dark fw-semibold border-0 shadow-sm' : 'header-btn-glass' }} d-none d-sm-inline-flex align-items-center gap-2"
               style="border-radius: 8px; padding: 6px 12px;"
               data-bs-toggle="tooltip" data-bs-title="Machines Pending Approval">
                <i class="ri-time-line"></i>
                <span>Pending</span>
                <span class="badge {{ $pendingProductCount > 0 ? 'bg-dark text-white' : 'bg-white text-primary' }} rounded-pill">{{ $pendingProductCount }}</span>
            </a>
        @endif

        <a href="{{ url('/') }}" target="_blank"
           class="btn btn-sm header-btn-white d-none d-md-inline-flex align-items-center gap-1 me-1"
           data-bs-toggle="tooltip" data-bs-title="Open Live Website">
            <i class="ri-external-link-line"></i>
            <span>View Website</span>
        </a>

        <!-- Header user settings starts -->
        <div class="dropdown ms-1">
            <a id="userSettings" class="dropdown-toggle d-flex align-items-center" href="#!" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar-box">
                    {{ $userInitials }}
                    <span class="status online"></span>
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow-lg">
                <div class="px-3 py-2 border-bottom">
                    <span class="small text-muted">{{ Auth::user()->getRoleNames()->first() ?? 'Administrator' }}</span>
                    <h6 class="m-0">{{ Auth::user()->name }}</h6>
                </div>
                <div class="mx-3 my-2 d-grid gap-1">
                    <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="ri-external-link-line me-1"></i> View Website
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">
                        <i class="ri-logout-box-r-line me-1"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        <!-- Header user settings ends -->
    </div>
    <!-- App header actions ends -->
</div>
<!-- App header ends -->
