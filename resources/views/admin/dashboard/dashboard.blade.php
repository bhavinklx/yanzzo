@extends("admin.layouts.app")
@section('title', 'Dashboard | Yanzzo Admin')
@include('admin.layouts.partials.apexcharts')

@section("content")
    <!-- App hero header starts -->
    <div class="app-hero-header d-flex align-items-center">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route("dashboard") }}">Home</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                Dashboard
            </li>
        </ol>
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <div class="app-body">
        <!-- KPI Cards Row starts -->
        <div class="row gx-3">
            <!-- Total Products -->
            <div class="col-xxl-2 col-md-4 col-sm-6">
                <div class="card mb-3 kpi-card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-box xl bg-primary-subtle rounded-5 mb-2 no-shadow">
                                <i class="ri-shopping-bag-3-line fs-1 text-primary"></i>
                            </div>
                            <h2 class="text-primary fw-bold mb-1">{{ number_format($totalProducts) }}</h2>
                            <h6 class="text-muted mb-2">Total Products</h6>
                            <a href="{{ route("product-list") }}" class="text-primary small text-decoration-none fw-semibold">
                                View All <i class="ri-arrow-right-line ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Approval -->
            <div class="col-xxl-2 col-md-4 col-sm-6">
                <div class="card mb-3 kpi-card {{ $pendingProducts > 0 ? 'border-warning' : '' }}">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-box xl bg-warning-subtle rounded-5 mb-2 no-shadow">
                                <i class="ri-time-line fs-1 text-warning"></i>
                            </div>
                            <h2 class="text-warning fw-bold mb-1">{{ number_format($pendingProducts) }}</h2>
                            <h6 class="text-muted mb-2">Pending Approval</h6>
                            <a href="{{ route("product-list", ['status' => '0']) }}" class="text-warning small text-decoration-none fw-semibold">
                                Review Now <i class="ri-arrow-right-line ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sold Machines -->
            <div class="col-xxl-2 col-md-4 col-sm-6">
                <div class="card mb-3 kpi-card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-box xl bg-danger-subtle rounded-5 mb-2 no-shadow">
                                <i class="ri-price-tag-3-line fs-1 text-danger"></i>
                            </div>
                            <h2 class="text-danger fw-bold mb-1">{{ number_format($soldProducts) }}</h2>
                            <h6 class="text-muted mb-2">Sold Machines</h6>
                            <a href="{{ route("product-list", ['sold' => '1']) }}" class="text-danger small text-decoration-none fw-semibold">
                                View Sold <i class="ri-arrow-right-line ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registered Users -->
            <div class="col-xxl-2 col-md-4 col-sm-6">
                <div class="card mb-3 kpi-card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-box xl bg-success-subtle rounded-5 mb-2 no-shadow">
                                <i class="ri-team-line fs-1 text-success"></i>
                            </div>
                            <h2 class="text-success fw-bold mb-1">{{ number_format($totalCustomers) }}</h2>
                            <h6 class="text-muted mb-2">Yanzzo Users</h6>
                            <a href="{{ route('customer-list') }}" class="text-success small text-decoration-none fw-semibold">
                                View All <i class="ri-arrow-right-line ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Inquiry -->
            <div class="col-xxl-2 col-md-4 col-sm-6">
                <div class="card mb-3 kpi-card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-box xl bg-info-subtle rounded-5 mb-2 no-shadow">
                                <i class="ri-mail-send-line fs-1 text-info"></i>
                            </div>
                            <h2 class="text-info fw-bold mb-1">{{ number_format($totalContact) }}</h2>
                            <h6 class="text-muted mb-2">Contact Inquiries</h6>
                            <a href="{{ route('contact-list') }}" class="text-info small text-decoration-none fw-semibold">
                                View All <i class="ri-arrow-right-line ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Blogs -->
            <div class="col-xxl-2 col-md-4 col-sm-6">
                <div class="card mb-3 kpi-card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <div class="icon-box xl bg-dark-subtle rounded-5 mb-2 no-shadow">
                                <i class="ri-news-line fs-1 text-dark"></i>
                            </div>
                            <h2 class="text-dark fw-bold mb-1">{{ number_format($totalBlog) }}</h2>
                            <h6 class="text-muted mb-2">Blogs</h6>
                            <a href="{{ route('blog-list') }}" class="text-dark small text-decoration-none fw-semibold">
                                View All <i class="ri-arrow-right-line ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- KPI Cards Row ends -->

        <!-- Charts Row starts -->
        <div class="row gx-3">
            <div class="col-lg-6 col-md-12">
                <div class="card mb-3">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">User Registrations</h5>
                            <small class="text-muted">Last 30 days daily activity &amp; trend</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                {{ array_sum($customerDaily) }} Users
                            </span>
                        </div>
                    </div>
                    <div class="card-body pt-2">
                        <div id="customerGraph" style="min-height: 310px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="card mb-3">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">Product Listings</h5>
                            <small class="text-muted">Last 30 days daily activity &amp; trend</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                {{ array_sum($productDaily) }} Listings
                            </span>
                        </div>
                    </div>
                    <div class="card-body pt-2">
                        <div id="productGraph" style="min-height: 310px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Charts Row ends -->

        <!-- Recent Activity Row starts -->
        <div class="row gx-3">
            <!-- Recent Products -->
            <div class="col-lg-6 col-md-12 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">Latest Machine Listings</h5>
                        <a href="{{ route('product-list') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover m-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Machine</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentProducts as $item)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold text-truncate" style="max-width: 210px;" title="{{ $item->product_title }}">
                                                    {{ $item->product_title }}
                                                </div>
                                                <small class="text-muted">{{ $item->customer->customer_name ?? 'Admin' }} &bull; {{ date('d M Y', strtotime($item->created_at)) }}</small>
                                            </td>
                                            <td class="fw-semibold text-nowrap">&#8377; {{ \App\Helpers\FormatHelper::formatIndianPrice($item->product_price) }}</td>
                                            <td>
                                                @if($item->product_is_sold == '1')
                                                    <span class="badge badge-danger-bg">Sold</span>
                                                @elseif($item->product_status == '1')
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge badge-warning-light-bg">Pending</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @can('product-edit')
                                                    <a href="{{ route('product-edit', ['id' => $item->product_id]) }}" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-title="Edit Product">
                                                        <i class="ri-edit-box-line"></i>
                                                    </a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">No machine listings found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Inquiries -->
            <div class="col-lg-6 col-md-12 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">Latest Contact Inquiries</h5>
                        <a href="{{ route('contact-list') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover m-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentContacts as $inquiry)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $inquiry->contact_name }}</div>
                                                <small class="text-muted text-truncate d-block" style="max-width: 190px;">{{ $inquiry->contact_message }}</small>
                                            </td>
                                            <td>
                                                <div class="small">{{ $inquiry->contact_email }}</div>
                                                <small class="text-muted">{{ $inquiry->contact_mobile }}</small>
                                            </td>
                                            <td class="small text-nowrap text-muted">{{ date('d M Y', strtotime($inquiry->created_at)) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">No inquiries found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Activity Row ends -->
    </div>
    <!-- App body ends -->
@endsection

@section('page-js')
    <script type="text/javascript">
        function buildTrendChart(selector, dailyName, dailyData, avgData, yTitle, colors) {
            var options = {
                chart: {
                    height: 310,
                    type: 'area',
                    fontFamily: 'inherit',
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    dropShadow: {
                        enabled: true,
                        top: 6,
                        left: 0,
                        blur: 8,
                        opacity: 0.12,
                        color: colors[0]
                    }
                },
                dataLabels: { enabled: false },
                stroke: {
                    curve: 'smooth',
                    width: [3, 2],
                    dashArray: [0, 5]
                },
                fill: {
                    type: ['gradient', 'solid'],
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        shadeIntensity: 0.4,
                        opacityFrom: 0.38,
                        opacityTo: 0.03,
                        stops: [0, 85, 100]
                    },
                    opacity: [1, 1]
                },
                series: [
                    { name: dailyName, type: 'area', data: dailyData },
                    { name: '7-Day Avg', type: 'line', data: avgData }
                ],
                grid: {
                    borderColor: '#e2e8f0',
                    strokeDashArray: 4,
                    xaxis: { lines: { show: false } },
                    yaxis: { lines: { show: true } },
                    padding: { left: 8, right: 8 }
                },
                xaxis: {
                    categories: @json($customerLabels),
                    tickAmount: 8,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        rotate: 0,
                        style: { colors: '#64748b', fontSize: '11px' }
                    },
                    tooltip: { enabled: false }
                },
                yaxis: {
                    title: {
                        text: yTitle,
                        style: { color: '#64748b', fontSize: '12px', fontWeight: 500 }
                    },
                    min: 0,
                    forceNiceScale: true,
                    labels: {
                        style: { colors: '#64748b', fontSize: '11px' },
                        formatter: function (val) {
                            return Math.round(val);
                        }
                    }
                },
                colors: colors,
                markers: {
                    size: [3, 0],
                    strokeWidth: 2,
                    strokeColors: '#fff',
                    hover: { size: 6 }
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    theme: 'light',
                    y: {
                        formatter: function (val, opts) {
                            return opts.seriesIndex === 0 ? Math.round(val) : val.toFixed(1);
                        }
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    fontSize: '12px',
                    markers: { width: 10, height: 10, radius: 10 }
                }
            };
            new ApexCharts(document.querySelector(selector), options).render();
        }

        buildTrendChart(
            '#customerGraph',
            'Registered Users',
            @json($customerDaily),
            @json($movingAverage),
            'Users',
            ['#116aef', '#f59e0b']
        );

        buildTrendChart(
            '#productGraph',
            'Listed Products',
            @json($productDaily),
            @json($productMovingAverage),
            'Listings',
            ['#0d9488', '#6366f1']
        );
    </script>
@endsection
