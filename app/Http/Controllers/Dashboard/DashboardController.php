<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard with marketplace KPIs, 30-day trends, and recent activity.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $today = Carbon::today();
        $startDate = $today->copy()->subDays(29);
        $fetchStartDate = $startDate->copy()->subDays(6);

        $dateRange = [
            $fetchStartDate->format('Y-m-d 00:00:00'),
            $today->format('Y-m-d 23:59:59'),
        ];

        $customersRaw = Customer::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total')
        )
            ->whereBetween('created_at', $dateRange)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'date')
            ->toArray();

        $productsRaw = Product::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total')
        )
            ->whereBetween('created_at', $dateRange)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'date')
            ->toArray();

        $customerLabels = [];
        $customerDaily = [];
        $movingAverage = [];
        $productDaily = [];
        $productMovingAverage = [];

        // Last 30 days ending today
        for ($i = 29; $i >= 0; $i--) {
            $currentDate = $today->copy()->subDays($i);
            $dateStr = $currentDate->format('Y-m-d');

            $customerLabels[] = $i === 0 ? 'Today' : $currentDate->format('d M');
            $customerDaily[] = (int) ($customersRaw[$dateStr] ?? 0);
            $productDaily[] = (int) ($productsRaw[$dateStr] ?? 0);

            $custSum = 0;
            $prodSum = 0;
            for ($j = 0; $j < 7; $j++) {
                $checkDate = $currentDate->copy()->subDays($j)->format('Y-m-d');
                $custSum += $customersRaw[$checkDate] ?? 0;
                $prodSum += $productsRaw[$checkDate] ?? 0;
            }
            $movingAverage[] = round($custSum / 7, 2);
            $productMovingAverage[] = round($prodSum / 7, 2);
        }

        // Single aggregate query for product KPIs
        $productStats = Product::selectRaw("
            COUNT(*) as total_products,
            SUM(CASE WHEN product_status = '0' THEN 1 ELSE 0 END) as pending_products,
            SUM(CASE WHEN product_status = '1' THEN 1 ELSE 0 END) as active_products,
            SUM(CASE WHEN product_is_sold = '1' THEN 1 ELSE 0 END) as sold_products
        ")->first();

        $totalProducts = (int) ($productStats->total_products ?? 0);
        $pendingProducts = (int) ($productStats->pending_products ?? 0);
        $activeProducts = (int) ($productStats->active_products ?? 0);
        $soldProducts = (int) ($productStats->sold_products ?? 0);

        $totalCustomers = Customer::count();
        $totalContact = Contact::count();
        $totalBlog = Blog::count();

        $recentProducts = Product::select('product_id', 'category_id', 'customer_id', 'product_title', 'product_price', 'product_status', 'product_is_sold', 'created_at')
            ->with(['category:category_id,category_title', 'customer:customer_id,customer_name'])
            ->orderBy('product_id', 'DESC')
            ->limit(5)
            ->get();

        $recentContacts = Contact::select('contact_id', 'contact_name', 'contact_email', 'contact_mobile', 'contact_message', 'created_at')
            ->orderBy('contact_id', 'DESC')
            ->limit(5)
            ->get();

        return view('admin.dashboard.dashboard', compact(
            'customerDaily',
            'movingAverage',
            'productDaily',
            'productMovingAverage',
            'customerLabels',
            'totalProducts',
            'pendingProducts',
            'activeProducts',
            'soldProducts',
            'totalCustomers',
            'totalContact',
            'totalBlog',
            'recentProducts',
            'recentContacts'
        ));
    }
}
