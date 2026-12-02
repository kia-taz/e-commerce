@extends('layouts.app')
@section('title', 'Refund')
@section('par', 'Refund')
@section('sub', '')

@section('content')
@include('admin.partials.kp-style')
@php
    $tabs = ['requested' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua'];
    $badge = ['requested' => ['#fff4d6', '#8a6a00', 'Menunggu'], 'approved' => ['#e3f6ea', '#1b7a3d', 'Disetujui'], 'rejected' => ['#fdecea', '#c62828', 'Ditolak']];
@endphp
<div class="kp" data-page="refunds">
@include('admin.partials.flash')
<div class="hd">
    <div><h1>Refund</h1><p class="sub2">Aturan: refund bisa diajukan pelanggan kalau barang <b>belum dikirim</b>, atau masih dalam <b>{{ config('refund.window_hours') }} jam</b> sejak pembayaran.</p></div>
</div>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
    @foreach ($tabs as $key => $label)
        @php($n = $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0))
        <a href="{{ route('admin.refunds.index', ['status' => $key]) }}" style="padding:8px 16px;border-radius:999px;border:1px solid {{ $status === $key ? '#2b6cf0' : '#e2e8f0' }};background:{{ $status === $key ? '#eaf1ff' : '#fff' }};font-weight:600;text-decoration:none;color:#1e293b">{{ $label }} <span style="color:#64748b;font-weight:400">({{ $n }})</span></a>
    @endforeach
</div>

<div class="c">
    @if ($refunds->isEmpty())
        <p class="sub2" style="margin:0">Tidak ada permintaan refund di kategori ini.</p>
    @else
    <div class="tw"><table>
        <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Jumlah</th><th>Alasan</th><th>Kondisi barang</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($refunds as $rf)
            @php($b = $badge[$rf->status] ?? ['#eee', '#333', $rf->status])
            @php($shipped = $rf->order ? $service->isShipped($rf->order) : false)
            <tr>
                <td>
                    @if ($rf->order)<a href="{{ route('admin.orders.show', $rf->order->id) }}">#{{ $rf->order->order_number }}</a>@else - @endif
                    <div style="font-size:12px;color:#64748b">{{ $rf->created_at->format('d/m/Y H:i') }}</div>
                </td>
                <td>{{ $rf->user->username ?? '-' }}<div style="font-size:12px;color:#64748b">{{ $rf->user->email ?? '' }}</div></td>
                <td>Rp{{ number_format((int) $rf->amount, 0, ',', '.') }}</td>
                <td>{{ $rf->reason }}@if ($rf->note)<div style="font-size:12px;color:#64748b">{{ $rf->note }}</div>@endif</td>
                <td>{{ $shipped ? 'Sudah dikirim' : 'Belum dikirim' }}</td>
                <td><span style="background:{{ $b[0] }};color:{{ $b[1] }};padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700">{{ $b[2] }}</span>
                    @if ($rf->status !== 'requested' && $rf->admin_note)<div style="font-size:12px;color:#64748b;margin-top:4px">{{ $rf->admin_note }}</div>@endif</td>
                <td style="min-width:220px">
                    @if ($rf->status === 'requested')
                        <details>
                            <summary class="btn" style="display:inline-block;cursor:pointer;list-style:none">Proses</summary>
                            <form method="post" action="{{ route('admin.refunds.process', $rf->id) }}" style="margin-top:8px">
                                @csrf @method('PATCH')
                                <textarea name="admin_note" rows="2" placeholder="Catatan untuk pelanggan (wajib jika ditolak)" style="width:100%"></textarea>
                                @if ($shipped)<p style="font-size:12px;color:#8a6a00;margin:4px 0">Barang sudah dikirim: stok tidak otomatis kembali.</p>@endif
                                <div style="display:flex;gap:8px;margin-top:6px">
                                    <button type="submit" name="action" value="approve" class="btn" onclick="return confirm('Setujui refund? Pesanan akan dibatalkan dan pembayaran ditandai refunded.')">Setujui</button>
                                    <button type="submit" name="action" value="reject" class="btn" style="background:#fdecea;color:#c62828">Tolak</button>
                                </div>
                            </form>
                        </details>
                    @else
                        <span style="font-size:12px;color:#64748b">{{ $rf->processed_at?->format('d/m/Y H:i') }}</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    @endif
</div>
<p class="sub2">Catatan: menyetujui refund menandai pembayaran sebagai <b>refunded</b> dan membatalkan pesanan. Pengembalian uang sungguhan ke pelanggan dilakukan lewat penyedia pembayaran atau transfer manual.</p>
</div>
@endsection
