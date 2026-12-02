{{-- Refund. Butuh: $order, $refund, $eligibility --}}
@if ($refund)
    @php($rs = ['requested' => ['Menunggu diproses', 'status-pending'], 'approved' => ['Disetujui', 'status-completed'], 'rejected' => ['Ditolak', 'status-cancelled']][$refund->status] ?? [$refund->status, ''])
    <div class="panel">
        <div class="track-head">
            <h2 class="panel-title" style="margin:0">Refund</h2>
            <span class="status {{ $rs[1] }}">{{ $rs[0] }}</span>
        </div>
        <p class="hint">Diajukan {{ $refund->created_at->format('d/m/Y H:i') }} · Rp{{ number_format((int) $refund->amount, 0, ',', '.') }}<br>Alasan: {{ $refund->reason }}@if ($refund->note) ({{ $refund->note }})@endif</p>
        @if ($refund->status === 'approved')
            <p class="hint" style="margin-top:8px">Refund disetujui. Dana dikembalikan sesuai metode pembayaranmu.@if ($refund->admin_note) Catatan toko: {{ $refund->admin_note }}@endif</p>
        @elseif ($refund->status === 'rejected')
            <p class="hint" style="margin-top:8px">Refund ditolak. @if ($refund->admin_note)Alasan dari toko: {{ $refund->admin_note }}@endif</p>
        @else
            <p class="hint" style="margin-top:8px">Permintaanmu sedang ditinjau oleh toko.</p>
        @endif
    </div>
@elseif ($eligibility['ok'])
    <div class="panel">
        <h2 class="panel-title">Ajukan refund</h2>
        <p class="hint" style="margin-bottom:12px">{{ $eligibility['info'] }}</p>
        @error('refund')<p class="error" role="alert" style="margin-bottom:10px">{{ $message }}</p>@enderror
        <form method="POST" action="{{ route('refunds.store', $order->order_number) }}" class="form" onsubmit="return confirm('Ajukan refund untuk pesanan ini? Pesanan akan dibatalkan kalau refund disetujui.')">
            @csrf
            <div class="field">
                <label for="reason">Alasan</label>
                <select id="reason" name="reason" class="select-full @error('reason') has-error @enderror" required>
                    <option value="">Pilih alasan</option>
                    @foreach (config('refund.reasons') as $r)<option value="{{ $r }}" @selected(old('reason') === $r)>{{ $r }}</option>@endforeach
                </select>
                @error('reason')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="note">Catatan <span class="opt">(boleh dikosongkan)</span></label>
                <textarea id="note" name="note" rows="2" maxlength="500">{{ old('note') }}</textarea>
            </div>
            <button type="submit" class="btn btn-soft">Ajukan refund</button>
        </form>
    </div>
@elseif ($eligibility['paid'] && $eligibility['reason'])
    <p class="hint" style="margin-bottom:18px">Refund tidak tersedia: {{ $eligibility['reason'] }}</p>
@endif
