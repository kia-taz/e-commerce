<div class="pg"><span>Menampilkan {{ $p->firstItem() ?? 0 }} - {{ $p->lastItem() ?? 0 }} dari {{ $p->total() }} data</span>{{ $p->links('vendor.pagination.admin') }}</div>
