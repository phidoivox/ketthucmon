<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Deposit;
use App\Models\Blog;
use App\Models\Contact;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Basic Stats
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total');

        // 2. Comparison Stats (Current Month vs Last Month)
        $currentMonthRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');
        $lastMonthRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total');
        
        $revenueChange = $lastMonthRevenue > 0 
            ? (($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 
            : ($currentMonthRevenue > 0 ? 100 : 0);

        // 3. Inventory & Order Insights
        $lowStockCount = Product::where('quantity', '<=', 5)->count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // 4. Best Selling Products (Extract from JSON items)
        $bestSellers = [];
        $ordersWithItems = Order::where('status', 'completed')->get();
        foreach($ordersWithItems as $order) {
            $items = is_array($order->items) ? $order->items : [];
            foreach($items as $item) {
                $pid = $item['id'] ?? null;
                if($pid) {
                    if(!isset($bestSellers[$pid])) {
                        $bestSellers[$pid] = [
                            'name' => $item['name'] ?? 'Unknown',
                            'image' => $item['image'] ?? null,
                            'qty' => 0,
                            'total' => 0
                        ];
                    }
                    $bestSellers[$pid]['qty'] += ($item['qty'] ?? 1);
                    $bestSellers[$pid]['total'] += (($item['price'] ?? 0) * ($item['qty'] ?? 1));
                }
            }
        }
        uasort($bestSellers, fn($a, $b) => $b['qty'] <=> $a['qty']);
        $bestSellers = array_slice($bestSellers, 0, 5, true);

        // 5. Lists for Dashboard
        $recentOrders = Order::latest()->take(8)->get();
        $recentUsers = User::latest()->take(5)->get();

        // 6. Revenue Chart (Last 15 days for more detail)
        $revenueData = [];
        $revenueLabels = [];
        for ($i = 14; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $sum = Order::where('status', 'completed')->whereDate('created_at', $date)->sum('total');
            $revenueData[] = (float)$sum;
            $revenueLabels[] = now()->subDays($i)->format('d/m');
        }

        // 7. Order Status Distribution
        $statusCounts = Order::select('status', \DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // 8. Payment Method Distribution
        $paymentMethodCounts = Order::select('payment_method', \DB::raw('count(*) as count'))
            ->groupBy('payment_method')
            ->get()
            ->pluck('count', 'payment_method')
            ->toArray();

        // 9. Monthly Revenue (Last 6 months)
        $monthlyRevenueData = [];
        $monthlyRevenueLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $sum = Order::where('status', 'completed')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total');
            $monthlyRevenueData[] = (float)$sum;
            $monthlyRevenueLabels[] = 'Tháng ' . $month->format('m/Y');
        }

        // 10. Top 5 Customers by Spend
        $topCustomers = Order::where('status', 'completed')
            ->select('user_id', \DB::raw('sum(total) as total_spend'), \DB::raw('count(*) as order_count'))
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total_spend')
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalUsers', 'totalOrders', 'totalProducts', 'totalRevenue',
            'currentMonthRevenue', 'revenueChange', 'lowStockCount', 
            'pendingOrdersCount', 'avgOrderValue', 'bestSellers',
            'recentOrders', 'recentUsers', 'revenueData', 'revenueLabels', 
            'statusCounts', 'paymentMethodCounts', 'monthlyRevenueData', 
            'monthlyRevenueLabels', 'topCustomers'
        ));
    }
}
