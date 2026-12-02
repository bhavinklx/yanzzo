@php
    $loggedCustomerId = session()->has('customer_id') ? (int) session('customer_id') : 0;
    $unreadDashboard = \App\Helpers\SiteHelper::getUnreadChatCount($loggedCustomerId);
@endphp
<div class="dashboard-section coach-dash-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="dashboard-menu coaurt-menu-dash text-center">
                    <ul>
                        <li>
                            <a href="{{ url('/my-account') }}" class="{{ ($activeTab ?? '') === 'profile' ? 'active ' : '' }}d-inline-flex align-items-center justify-content-center" style="min-width: auto; padding: 15px 25px;">
                                <img src="{{ asset('image/profile-icon.svg') }}" alt="Profile Setting" style="margin-bottom: 0; margin-right: 10px; width: 20px;">
                                <span style="display: inline-block; font-weight: 600;">Profile Setting</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/seller-inquiry') }}" class="{{ ($activeTab ?? '') === 'sell' ? 'active ' : '' }}d-inline-flex align-items-center justify-content-center" style="min-width: auto; padding: 15px 25px;">
                                <img src="{{ asset('image/u_plus-square.svg') }}" alt="Sell Your Machine" style="margin-bottom: 0; margin-right: 10px; width: 22px;">
                                <span style="display: inline-block; font-weight: 600;">Sell Your Machine</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/my-listing') }}" class="{{ ($activeTab ?? '') === 'listings' ? 'active ' : '' }}d-inline-flex align-items-center justify-content-center" style="min-width: auto; padding: 15px 25px;">
                                <i class="feather-list" style="margin-right: 10px; font-size: 20px;"></i>
                                <span style="display: inline-block; font-weight: 600;">My Machines</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/chat') }}" class="{{ ($activeTab ?? '') === 'chat' ? 'active ' : '' }}d-inline-flex align-items-center justify-content-center" style="min-width: auto; padding: 15px 25px;">
                                <i class="feather-message-square" style="margin-right: 10px; font-size: 20px;"></i>
                                <span style="display: inline-block; font-weight: 600;">Messages</span>
                                @if($unreadDashboard > 0)
                                    <span class="badge badge-danger rounded-circle ms-2" style="background: #ff4d4d; font-size: 10px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">{{ $unreadDashboard }}</span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a href="javascript: void (0)" onclick="return logout()" class="d-inline-flex align-items-center justify-content-center" style="min-width: auto; padding: 15px 25px;">
                                <img src="{{ asset('image/wallet-icon.svg') }}" alt="Logout" style="margin-bottom: 0; margin-right: 10px; width: 20px;">
                                <span style="display: inline-block; font-weight: 600;">Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
