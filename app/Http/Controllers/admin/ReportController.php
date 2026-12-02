<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Order, Payment, User};
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private const RANGES = ['7' => '7 Hari Terakhir', '30' => '30 Hari Terakhir', 'month' => 'Bulan Ini'];

    private function range(Request $r): array
    {
        $key = array_key_exists($r->range, self::RANGES) ? $r->range : '7';
        $start = match ($key) {
            '30' => now()->subDays(29)->startOfDay(),
            'month' => now()->startOfMonth(),
            default => now()->subDays(6)->startOfDay(),
        };

        return [$key, $start];
    }

    private function data(Request $r): array
    {
        [$key, $start] = $this->range($r);

        $paid = Payment::where('status', 'paid')->where('paid_at', '>=', $start);
        $revenue = (int) (clone $paid)->sum('amount');
        $paidOrders = (int) (clone $paid)->distinct()->count('order_id');
        $orders = Order::where('created_at', '>=', $start);

        $perDay = (clone $paid)->selectRaw('DATE(paid_at) as d, sum(amount) as total')->groupBy('d')->pluck('total', 'd');
        $days = (int) $start->copy()->startOfDay()->diffInDays(now()->startOfDay()) + 1;
        $chart = collect(range(0, $days - 1))->map(function ($i) use ($start, $perDay) {
            $day = $start->copy()->addDays($i);
            return ['label' => $day->locale('id')->translatedFormat('d M'), 'value' => (int) ($perDay[$day->toDateString()] ?? 0)];
        });

        $top = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelled')->where('orders.created_at', '>=', $start)
            ->selectRaw('order_items.product_name, max(order_items.sku) as sku, max(order_items.image_path) as image_path, sum(order_items.quantity) as qty, sum(order_items.subtotal) as total')
            ->groupBy('order_items.product_name')->orderByDesc('qty')->limit(5)->get();

        return [
            'key' => $key,
            'ranges' => self::RANGES,
            'revenue' => $revenue,
            'orderCount' => (clone $orders)->count(),
            'average' => $paidOrders ? intdiv($revenue, $paidOrders) : 0,
            'newCustomers' => User::where('role', 'customer')->where('created_at', '>=', $start)->count(),
            'chart' => $chart,
            'top' => $top,
            'statusCounts' => (clone $orders)->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'methods' => (clone $paid)->selectRaw('payment_method, count(*) as c')->groupBy('payment_method')->orderByDesc('c')->pluck('c', 'payment_method'),
        ];
    }

    public function index(Request $r)
    {
        return view('admin.reports.index', $this->data($r));
    }

    public function export(Request $r)
    {
        $d = $this->data($r);

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Laporan', $d['ranges'][$d['key']]]);
            fputcsv($out, ['Total Penjualan', $d['revenue']]);
            fputcsv($out, ['Jumlah Pesanan', $d['orderCount']]);
            fputcsv($out, ['Rata-rata Pesanan', $d['average']]);
            fputcsv($out, ['Pelanggan Baru', $d['newCustomers']]);
            fputcsv($out, []);
            fputcsv($out, ['Tanggal', 'Penjualan']);
            foreach ($d['chart'] as $row) fputcsv($out, [$row['label'], $row['value']]);
            fputcsv($out, []);
            fputcsv($out, ['Produk Terlaris', 'SKU', 'Terjual', 'Pendapatan']);
            foreach ($d['top'] as $t) fputcsv($out, [$t->product_name, $t->sku, $t->qty, $t->total]);
            fclose($out);
        }, 'laporan-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
