<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Category, Order, Payment, Product, User};
use App\Support\Fmt;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $thisMonth = now()->startOfMonth();
        $lastMonth = now()->subMonthNoOverflow()->startOfMonth();

        $monthly = fn ($query) => [
            (clone $query)->where('created_at', '>=', $thisMonth)->count(),
            (clone $query)->whereBetween('created_at', [$lastMonth, $thisMonth])->count(),
        ];

        $customers = User::where('role', 'customer');
        $revenueNow = Payment::where('status', 'paid')->where('paid_at', '>=', $thisMonth)->sum('amount');
        $revenuePrev = Payment::where('status', 'paid')->whereBetween('paid_at', [$lastMonth, $thisMonth])->sum('amount');

        // Grafik pesanan 7 hari terakhir
        $start = now()->subDays(6)->startOfDay();
        $perDay = Order::where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, count(*) as c')->groupBy('d')->pluck('c', 'd');
        $chart = collect(range(0, 6))->map(function ($i) use ($start, $perDay) {
            $day = $start->copy()->addDays($i);
            return ['label' => $day->locale('id')->translatedFormat('d M'), 'value' => (int) ($perDay[$day->toDateString()] ?? 0)];
        });

        $byCategory = DB::table('order_items')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->selectRaw('categories.name, sum(order_items.quantity) as total')
            ->groupBy('categories.name')->orderByDesc('total')->limit(7)->get();

        return view('admin.dashboard', [
            'stats' => [
                'orders' => [Order::count(), Fmt::trend(...$monthly(Order::query()))],
                'customers' => [(clone $customers)->count(), Fmt::trend(...$monthly($customers))],
                'products' => [Product::count(), Fmt::trend(...$monthly(Product::query()))],
                'revenue' => [Payment::where('status', 'paid')->sum('amount'), Fmt::trend($revenueNow, $revenuePrev)],
            ],
            'chart' => $chart,
            'statusCounts' => Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'recentProducts' => Product::with(['category', 'images'])->withMin('variants', 'price')->withSum('variants', 'stock')->latest()->take(5)->get(),
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
            'byCategory' => $byCategory,
        ]);
    }
}
