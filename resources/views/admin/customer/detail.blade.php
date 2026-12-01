@extends('admin.layouts.app')
@section('title', $customer->customer_name . ' | Yanzzo User Details')

@section('page-css')
<style>
    #customerDetailTabs.nav-tabs {
        margin: 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .profile-stat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        text-align: center;
    }
    .chat-admin-box {
        flex: 1;
        min-height: 460px;
        max-height: 540px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        background: #fff;
    }
    .chat-contacts-pane {
        width: 300px;
        min-width: 260px;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        background: #fafbfc;
    }
    .chat-contacts-search-header {
        height: 62px;
        padding: 0 12px;
        border-bottom: 1px solid #e2e8f0;
        background: #fff;
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    .chat-search-box {
        display: flex;
        align-items: center;
        width: 100%;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 10px;
        height: 36px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }
    .chat-search-box:hover {
        border-color: #94a3b8;
        background: #fff;
    }
    .chat-search-box:focus-within {
        border-color: #116aef;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(17, 106, 239, 0.14);
    }
    .chat-search-box .search-icon {
        color: #64748b;
        font-size: 14px;
        margin-right: 8px;
        transition: color 0.15s ease;
    }
    .chat-search-box:focus-within .search-icon {
        color: #116aef;
    }
    .chat-search-box input {
        flex: 1;
        border: none !important;
        background: transparent !important;
        outline: none !important;
        box-shadow: none !important;
        font-size: 13px;
        color: #1e293b;
        padding: 0;
        min-width: 0;
    }
    .chat-search-box .clear-search-btn {
        border: none;
        background: transparent;
        color: #94a3b8;
        padding: 0 2px;
        font-size: 14px;
        cursor: pointer;
        line-height: 1;
        display: none;
    }
    .chat-search-box .clear-search-btn:hover {
        color: #dc3545;
    }
    .chat-contacts-list {
        flex: 1;
        overflow-y: auto;
    }
    .chat-contact-item {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background 0.15s ease;
        border-left: 3px solid transparent;
    }
    .chat-contact-item:hover {
        background: #f1f5f9;
    }
    .chat-contact-item.active {
        background: #eef4ff;
        border-left-color: #116aef;
    }
    .chat-thread-pane {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        background: #f8fafc;
    }
    .chat-thread-header {
        height: 62px;
        padding: 0 16px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-shrink: 0;
    }
    .chat-messages-scroll {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .chat-row {
        display: flex;
        flex-direction: column;
        max-width: 78%;
    }
    .chat-row-sent {
        align-self: flex-end;
        align-items: flex-end;
    }
    .chat-row-received {
        align-self: flex-start;
        align-items: flex-start;
    }
    .chat-bubble {
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.45;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        word-break: break-word;
    }
    .chat-bubble-sent {
        background: #116aef;
        color: #fff;
        border-bottom-right-radius: 4px;
    }
    .chat-bubble-received {
        background: #fff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }
    .chat-thread-footer {
        padding: 10px 16px;
        background: #fff;
        border-top: 1px solid #e2e8f0;
        font-size: 12px;
        color: #64748b;
    }
    .chat-date-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 10px 0 4px;
        position: relative;
    }
    .chat-date-divider::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: #cbd5e1;
        opacity: 0.7;
        z-index: 0;
    }
    #customerDetailTabsContent > .tab-pane.active {
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .chat-date-divider span {
        position: relative;
        z-index: 1;
        background: #fff;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 3px 14px;
        font-size: 11px;
        font-weight: 600;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    @media (max-width: 767.98px) {
        .chat-admin-box {
            flex-direction: column;
            height: auto;
            max-height: none;
        }
        .chat-contacts-pane {
            width: 100%;
            max-height: 240px;
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
        }
        .chat-messages-scroll {
            min-height: 320px;
            max-height: 420px;
        }
        .chat-row {
            max-width: 90%;
        }
    }
</style>
@endsection

@section('content')
    @php
        $initials = collect(explode(' ', trim($customer->customer_name ?? 'U')))
            ->filter()
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('');
    @endphp

    <!-- App hero header starts -->
    <div class="app-hero-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('customer-list') }}">Yanzzo Users</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                {{ $customer->customer_name }}
            </li>
        </ol>
        <a href="{{ route('customer-list') }}" class="btn btn-outline-secondary btn-sm">
            <i class="ri-arrow-left-line me-1"></i> Back to User List
        </a>
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <div class="app-body">
        <div class="row gx-3 align-items-stretch">
            <!-- Left Column: Profile & Account Details -->
            <div class="col-xl-4 col-lg-5 d-flex flex-column mb-3">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                @if(!empty($customer->customer_image))
                                    <img src="{{ asset('/uploads/customer/' . $customer->customer_image) }}"
                                         alt="{{ $customer->customer_name }}"
                                         class="rounded-circle border flex-shrink-0"
                                         style="width: 60px; height: 60px; object-fit: cover;"
                                         onerror="this.style.display='none';this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-inline-flex');">
                                    <div class="avatar-initials d-none" style="width: 60px; height: 60px; font-size: 20px;">{{ $initials }}</div>
                                @else
                                    <div class="avatar-initials" style="width: 60px; height: 60px; font-size: 20px;">{{ $initials }}</div>
                                @endif
                                <div class="overflow-hidden">
                                    <h5 class="fw-bold mb-1 text-truncate">{{ $customer->customer_name }}</h5>
                                    <div class="d-flex flex-wrap align-items-center gap-1">
                                        <span id="profileStatusBadge" class="badge {{ $customer->customer_status == '1' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $customer->customer_status == '1' ? 'Active' : 'Inactive' }}
                                        </span>
                                        @if(($customer->customer_is_whatsapp ?? '0') == '1')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="ri-whatsapp-line me-1"></i>WhatsApp
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="d-flex flex-column gap-2 mb-3 pb-3 border-bottom small">
                            <div class="d-flex align-items-center gap-2">
                                <i class="ri-mail-line text-muted"></i>
                                @if(!empty($customer->customer_email))
                                    <a href="mailto:{{ $customer->customer_email }}" class="text-decoration-none text-dark text-truncate">{{ $customer->customer_email }}</a>
                                @else
                                    <span class="text-muted">No email provided</span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="ri-phone-line text-muted"></i>
                                @if(!empty($customer->customer_mobile))
                                    <a href="tel:{{ $customer->customer_mobile }}" class="text-decoration-none text-dark">{{ $customer->customer_mobile }}</a>
                                @else
                                    <span class="text-muted">No mobile provided</span>
                                @endif
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <div class="profile-stat-box">
                                    <div class="fw-bold fs-5 text-primary">{{ $productStats['total'] }}</div>
                                    <small class="text-muted">Machines</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="profile-stat-box">
                                    <div class="fw-bold fs-5 text-success">{{ $productStats['active'] }}</div>
                                    <small class="text-muted">Active</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="profile-stat-box">
                                    <div class="fw-bold fs-5 text-info">{{ count($contacts) }}</div>
                                    <small class="text-muted">Chats</small>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Action -->
                        <div class="d-grid gap-2">
                            <button type="button"
                                    id="toggleStatusBtn"
                                    data-status="{{ $customer->customer_status }}"
                                    onclick="toggleCustomerStatus()"
                                    class="btn btn-sm {{ $customer->customer_status == '1' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                <i class="{{ $customer->customer_status == '1' ? 'ri-forbid-line' : 'ri-check-line' }} me-1"></i>
                                {{ $customer->customer_status == '1' ? 'Deactivate Account' : 'Activate Account' }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Account Activity Card -->
                <div class="card mb-0 flex-grow-1">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Account Information</h6>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">
                        <ul class="list-unstyled mb-0 small d-flex flex-column gap-3">
                            <li class="d-flex justify-content-between gap-2 pb-2 border-bottom border-light">
                                <span class="text-muted">User ID</span>
                                <span class="fw-semibold">#{{ $customer->customer_id }}</span>
                            </li>
                            <li class="d-flex justify-content-between gap-2 pb-2 border-bottom border-light">
                                <span class="text-muted">Registered On</span>
                                <span class="fw-semibold">{{ $customer->created_at ? date('d M Y, h:i A', strtotime($customer->created_at)) : '--' }}</span>
                            </li>
                            <li class="d-flex justify-content-between gap-2 pb-2 border-bottom border-light">
                                <span class="text-muted">Signup IP</span>
                                <span class="fw-semibold">{{ $customer->customer_created_ip ?: '--' }}</span>
                            </li>
                            <li class="d-flex justify-content-between gap-2 pb-2 border-bottom border-light">
                                <span class="text-muted">Last Login</span>
                                <span class="fw-semibold">{{ $customer->customer_last_login_date ? date('d M Y, h:i A', strtotime($customer->customer_last_login_date)) : 'Never' }}</span>
                            </li>
                            <li class="d-flex justify-content-between gap-2 pb-2 border-bottom border-light">
                                <span class="text-muted">Last Login IP</span>
                                <span class="fw-semibold">{{ $customer->customer_last_login_ip ?: '--' }}</span>
                            </li>
                            <li class="d-flex justify-content-between gap-2">
                                <span class="text-muted">Saved Favourites</span>
                                <span class="fw-semibold">{{ $favouritesCount }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Column: Listed Machines & Chat History Tabs -->
            <div class="col-xl-8 col-lg-7 d-flex flex-column mb-3">
                <div class="card mb-0 flex-grow-1 d-flex flex-column">
                    <div class="card-header pb-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="customerDetailTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-semibold" id="machines-tab" data-bs-toggle="tab" data-bs-target="#machinesPane" type="button" role="tab" aria-controls="machinesPane" aria-selected="true">
                                    <i class="ri-shopping-bag-3-line me-1"></i> Listed Machines
                                    <span class="badge bg-primary-subtle text-primary ms-1">{{ $productStats['total'] }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold" id="chat-tab" data-bs-toggle="tab" data-bs-target="#chatPane" type="button" role="tab" aria-controls="chatPane" aria-selected="false">
                                    <i class="ri-message-3-line me-1"></i> Chat Conversations
                                    <span class="badge bg-info-subtle text-info ms-1">{{ count($contacts) }}</span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body flex-grow-1 d-flex flex-column">
                        <div class="tab-content flex-grow-1 d-flex flex-column" id="customerDetailTabsContent">
                            <!-- Tab 1: Listed Machines -->
                            <div class="tab-pane fade show active" id="machinesPane" role="tabpanel" aria-labelledby="machines-tab">
                                @if($products->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle m-0">
                                            <thead>
                                                <tr>
                                                    <th>Machine</th>
                                                    <th>Price</th>
                                                    <th>Status</th>
                                                    <th>Sold</th>
                                                    <th class="text-end">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($products as $product)
                                                    @php
                                                        $thumb = $product->pimages->first();
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-2">
                                                                @if($thumb)
                                                                    <img src="{{ asset('uploads/product/' . $thumb->pimage_image) }}"
                                                                         alt=""
                                                                         class="rounded border flex-shrink-0"
                                                                         style="width: 46px; height: 36px; object-fit: cover;"
                                                                         onerror="this.style.display='none'">
                                                                @else
                                                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center flex-shrink-0" style="width: 46px; height: 36px;">
                                                                        <i class="ri-image-line text-muted"></i>
                                                                    </div>
                                                                @endif
                                                                <div>
                                                                    <div class="fw-semibold text-truncate" style="max-width: 240px;" title="{{ $product->product_title }}">
                                                                        {{ $product->product_title }}
                                                                    </div>
                                                                    <small class="text-muted">
                                                                        {{ $product->category->category_title ?? 'Uncategorized' }}
                                                                        @if($product->city) &bull; {{ $product->city->city_name }} @endif
                                                                        &bull; {{ $product->created_at ? date('d M Y', strtotime($product->created_at)) : '--' }}
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="fw-semibold text-nowrap">&#8377; {{ \App\Helpers\FormatHelper::formatIndianPrice($product->product_price) }}</td>
                                                        <td>
                                                            @if($product->product_status == '1')
                                                                <span class="badge bg-success">Active</span>
                                                            @else
                                                                <span class="badge badge-warning-light-bg">Pending</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($product->product_is_sold == '1')
                                                                <span class="badge badge-danger-bg">Sold</span>
                                                            @else
                                                                <span class="badge badge-success-light-bg">Available</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-end text-nowrap">
                                                            @if(!empty($product->product_slug))
                                                                <a href="{{ url('machines/' . $product->product_slug) }}" target="_blank" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-title="View on Website">
                                                                    <i class="ri-external-link-line"></i>
                                                                </a>
                                                            @endif
                                                            @can('product-edit')
                                                                <a href="{{ route('product-edit', ['id' => $product->product_id]) }}" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-title="Edit Product">
                                                                    <i class="ri-edit-box-line"></i>
                                                                </a>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5 text-muted">
                                        <i class="ri-inbox-line fs-1 d-block mb-2 opacity-50"></i>
                                        <p class="mb-0">This user has not listed any machines yet.</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Tab 2: Chat Conversations -->
                            <div class="tab-pane fade" id="chatPane" role="tabpanel" aria-labelledby="chat-tab">
                                @if(count($contacts) > 0)
                                    <div class="chat-admin-box">
                                        <!-- Left: Conversation Contacts -->
                                        <div class="chat-contacts-pane">
                                            <div class="chat-contacts-search-header">
                                                <div class="chat-search-box">
                                                    <i class="ri-search-line search-icon"></i>
                                                    <input type="text" id="chatContactSearch" placeholder="Search conversations..." autocomplete="off">
                                                    <button type="button" id="clearChatSearchBtn" class="clear-search-btn" title="Clear search">
                                                        <i class="ri-close-line"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="chat-contacts-list" id="chatContactsList">
                                                @foreach($contacts as $otherId => $contact)
                                                    @php
                                                        $cUser = $contact['user'];
                                                        $cInitials = collect(explode(' ', trim($cUser->customer_name ?? 'U')))
                                                            ->filter()
                                                            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                                            ->take(2)
                                                            ->implode('');
                                                    @endphp
                                                    <div class="chat-contact-item {{ $activeOtherId == $otherId ? 'active' : '' }}"
                                                         data-other-id="{{ $otherId }}"
                                                         data-name="{{ strtolower($cUser->customer_name ?? '') }}"
                                                         data-email="{{ strtolower($cUser->customer_email ?? '') }}">
                                                        <div class="d-flex align-items-center gap-2">
                                                            @if(!empty($cUser->customer_image))
                                                                <img src="{{ asset('/uploads/customer/' . $cUser->customer_image) }}"
                                                                     alt=""
                                                                     class="rounded-circle border flex-shrink-0"
                                                                     style="width: 38px; height: 38px; object-fit: cover;"
                                                                     onerror="this.style.display='none';this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-inline-flex');">
                                                                <div class="avatar-initials d-none" style="width: 38px; height: 38px; font-size: 13px;">{{ $cInitials }}</div>
                                                            @else
                                                                <div class="avatar-initials" style="width: 38px; height: 38px; font-size: 13px;">{{ $cInitials }}</div>
                                                            @endif
                                                            <div class="flex-grow-1 overflow-hidden">
                                                                <div class="d-flex justify-content-between align-items-center gap-1">
                                                                    <span class="fw-semibold text-dark text-truncate" style="font-size: 13.5px;">{{ $cUser->customer_name }}</span>
                                                                    <span class="badge bg-light text-muted border" style="font-size: 10px;">{{ $contact['message_count'] }}</span>
                                                                </div>
                                                                <div class="d-flex justify-content-between align-items-center gap-1 mt-1">
                                                                    <small class="text-muted text-truncate">{{ $contact['last_message'] }}</small>
                                                                    <small class="text-muted flex-shrink-0" style="font-size: 10px;">
                                                                        {{ $contact['last_message_at'] ? \Carbon\Carbon::parse($contact['last_message_at'])->diffForHumans(null, true) : '' }}
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Right: Thread Viewer -->
                                        <div class="chat-thread-pane">
                                            <div class="chat-thread-header">
                                                <div class="overflow-hidden">
                                                    <div class="fw-bold text-dark text-truncate" id="activeChatPartnerName">
                                                        {{ $activeOtherUser->customer_name ?? '' }}
                                                    </div>
                                                    <small class="text-muted text-truncate d-block" id="activeChatPartnerEmail">
                                                        {{ $activeOtherUser->customer_email ?? '' }}
                                                    </small>
                                                </div>
                                                @if($activeOtherId)
                                                    <a href="{{ route('customer-detail', ['id' => $activeOtherId]) }}"
                                                       id="activeChatPartnerLink"
                                                       class="btn btn-outline-primary btn-sm flex-shrink-0">
                                                        <i class="ri-user-line me-1"></i> View Partner
                                                    </a>
                                                @endif
                                            </div>

                                            <div class="chat-messages-scroll" id="chatMessagesScroll">
                                                @php $lastDateKey = ''; @endphp
                                                @foreach($initialMessages as $msg)
                                                    @php
                                                        $isSender = ($msg->sender_id == $customer->customer_id);
                                                        $msgDateKey = $msg->date_key ?? '';
                                                        $dateLabel = ($msgDateKey && $msgDateKey !== $lastDateKey) ? $msg->date_label : null;
                                                        $lastDateKey = $msgDateKey;
                                                    @endphp
                                                    @if($dateLabel)
                                                        <div class="chat-date-divider"><span>{{ $dateLabel }}</span></div>
                                                    @endif
                                                    <div class="chat-row {{ $isSender ? 'chat-row-sent' : 'chat-row-received' }}">
                                                        <div class="chat-bubble {{ $isSender ? 'chat-bubble-sent' : 'chat-bubble-received' }}">
                                                            @if($msg->product)
                                                                <div class="mb-1">
                                                                    <a href="{{ url('machines/' . $msg->product->product_slug) }}" target="_blank"
                                                                       class="badge {{ $isSender ? 'bg-white text-primary' : 'bg-primary-subtle text-primary' }} text-decoration-none">
                                                                        <i class="ri-links-line me-1"></i>{{ \Illuminate\Support\Str::limit($msg->product->product_title, 40) }}
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            <div>{{ $msg->message }}</div>
                                                        </div>
                                                        <small class="text-muted mt-1 px-1" style="font-size: 10.5px;">
                                                            {{ $isSender ? $customer->customer_name : ($activeOtherUser->customer_name ?? 'User') }}
                                                            &bull; {{ $msg->created_at ? date('h:i A', strtotime($msg->created_at)) : '' }}
                                                            @if($isSender)
                                                                <i class="ri-check-double-line ms-1 {{ $msg->is_read ? 'text-primary' : 'text-muted' }}"></i>
                                                            @endif
                                                        </small>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <div class="chat-thread-footer d-flex justify-content-between align-items-center">
                                                <span><i class="ri-shield-check-line text-primary me-1"></i>Showing buyer-seller conversation history ({{ $totalMessages }} total messages across {{ count($contacts) }} conversations)</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-5 text-muted">
                                        <i class="ri-message-3-line fs-1 d-block mb-2 opacity-50"></i>
                                        <p class="mb-0">No chat conversations found for this user yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- App body ends -->
@endsection

@section('page-js')
    <script type="text/javascript">
        var customerId = {{ (int) $customer->customer_id }};
        var customerName = @json($customer->customer_name);

        function escapeHtml(text) {
            var div = document.createElement('div');
            div.textContent = text == null ? '' : String(text);
            return div.innerHTML;
        }

        function scrollChatToBottom() {
            var el = document.getElementById('chatMessagesScroll');
            if (el) {
                el.scrollTop = el.scrollHeight;
            }
        }

        // Scroll chat bottom when switching to Chat tab
        $('#chat-tab').on('shown.bs.tab', function () {
            scrollChatToBottom();
        });

        // Filter contacts list
        $('#chatContactSearch').on('input', function () {
            var q = $(this).val().toLowerCase().trim();
            $('#clearChatSearchBtn').toggle(q.length > 0);
            $('.chat-contact-item').each(function () {
                var name = ($(this).data('name') || '').toString();
                var email = ($(this).data('email') || '').toString();
                if (!q || name.indexOf(q) !== -1 || email.indexOf(q) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        $('#clearChatSearchBtn').on('click', function () {
            $('#chatContactSearch').val('').trigger('input').focus();
        });

        // Switch conversation thread via AJAX
        $(document).on('click', '.chat-contact-item', function () {
            var $item = $(this);
            var otherId = $item.data('other-id');
            if (!otherId) return;

            $('.chat-contact-item').removeClass('active');
            $item.addClass('active');

            $('#chatMessagesScroll').html('<div class="text-center py-5 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Loading conversation...</div>');

            $.get("{{ url('/admin/customer-detail') }}/" + customerId + "/chat/" + otherId, function (res) {
                if (res.status !== 'success') {
                    $('#chatMessagesScroll').html('<div class="alert alert-danger m-3">Unable to load messages.</div>');
                    return;
                }

                $('#activeChatPartnerName').text(res.other.name || '');
                $('#activeChatPartnerEmail').text(res.other.email || '');
                $('#activeChatPartnerLink').attr('href', res.other.detail_url || '#');

                var html = '';
                var lastDateKey = '';
                if (!res.messages || res.messages.length === 0) {
                    html = '<div class="text-center py-5 text-muted">No messages in this conversation.</div>';
                } else {
                    res.messages.forEach(function (msg) {
                        if (msg.date_key && msg.date_key !== lastDateKey && msg.date_label) {
                            html += '<div class="chat-date-divider"><span>' + escapeHtml(msg.date_label) + '</span></div>';
                            lastDateKey = msg.date_key;
                        }

                        var rowClass = msg.is_customer_sender ? 'chat-row-sent' : 'chat-row-received';
                        var bubbleClass = msg.is_customer_sender ? 'chat-bubble-sent' : 'chat-bubble-received';
                        var senderLabel = msg.is_customer_sender ? customerName : (res.other.name || 'User');

                        var productHtml = '';
                        if (msg.product_title && msg.product_url) {
                            var badgeClass = msg.is_customer_sender ? 'bg-white text-primary' : 'bg-primary-subtle text-primary';
                            productHtml = '<div class="mb-1"><a href="' + escapeHtml(msg.product_url) + '" target="_blank" class="badge ' + badgeClass + ' text-decoration-none"><i class="ri-links-line me-1"></i>' + escapeHtml(msg.product_title) + '</a></div>';
                        }

                        var readIcon = msg.is_customer_sender
                            ? '<i class="ri-check-double-line ms-1 ' + (msg.is_read ? 'text-primary' : 'text-muted') + '"></i>'
                            : '';

                        html += '<div class="chat-row ' + rowClass + '">' +
                            '<div class="chat-bubble ' + bubbleClass + '">' +
                                productHtml +
                                '<div>' + escapeHtml(msg.message) + '</div>' +
                            '</div>' +
                            '<small class="text-muted mt-1 px-1" style="font-size: 10.5px;">' +
                                escapeHtml(senderLabel) + ' &bull; ' + escapeHtml(msg.time) + readIcon +
                            '</small>' +
                        '</div>';
                    });
                }

                $('#chatMessagesScroll').html(html);
                scrollChatToBottom();
            }).fail(function () {
                $('#chatMessagesScroll').html('<div class="alert alert-danger m-3">Failed to load messages.</div>');
            });
        });

        function toggleCustomerStatus() {
            var $btn = $('#toggleStatusBtn');
            var currentStatus = $btn.data('status').toString();
            var nextStatus = currentStatus === '1' ? '0' : '1';

            $btn.prop('disabled', true);
            $.ajax({
                url: "{{ route('customer-change-status') }}",
                method: "POST",
                data: {
                    customer_id: customerId,
                    status: nextStatus,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    adminToast(response);
                    $btn.data('status', nextStatus);

                    if (nextStatus === '1') {
                        $('#profileStatusBadge').removeClass('bg-danger').addClass('bg-success').text('Active');
                        $btn.removeClass('btn-outline-success').addClass('btn-outline-danger')
                            .html('<i class="ri-forbid-line me-1"></i> Deactivate Account');
                    } else {
                        $('#profileStatusBadge').removeClass('bg-success').addClass('bg-danger').text('Inactive');
                        $btn.removeClass('btn-outline-danger').addClass('btn-outline-success')
                            .html('<i class="ri-check-line me-1"></i> Activate Account');
                    }
                },
                error: function () {
                    adminToast('Failed to update user status.', 'error');
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        }
    </script>
@endsection
