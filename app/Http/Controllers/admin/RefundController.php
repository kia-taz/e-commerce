<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Services\RefundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Admin: daftar & proses permintaan refund pelanggan. */
class RefundController extends Controller
{
    public function index(Request $r, RefundService $service)
    {
        $status = in_array($r->query('status'), ['requested', 'approved', 'rejected', 'all'], true) ? $r->query('status') : 'requested';

        $query = Refund::with(['order.shipment', 'user'])->latest('id');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('admin.refunds.index', [
            'refunds' => $query->get(),
            'status' => $status,
            'counts' => Refund::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status'),
            'service' => $service,
        ]);
    }

    public function process(Request $r, Refund $refund, RefundService $service)
    {
        $data = $r->validate([
            'action' => ['required', 'in:approve,reject'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);
        $note = trim((string) ($data['admin_note'] ?? '')) ?: null;

        if ($data['action'] === 'reject') {
            if (! $note) {
                return back()->withErrors(['admin_note' => 'Isi alasan penolakan, supaya pelanggan tahu kenapa ditolak.']);
            }
            $service->reject($refund, Auth::id(), $note);

            return back()->with('ok', 'Refund ditolak.');
        }

        $restocked = $service->approve($refund, Auth::id(), $note);

        return back()->with('ok', 'Refund disetujui. Pesanan dibatalkan'.($restocked
            ? ' dan stok dikembalikan.'
            : '. Barang sudah dikirim, jadi stok TIDAK dikembalikan otomatis. Atur manual setelah barang kembali.'));
    }
}
