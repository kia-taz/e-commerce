{{-- Satu kelompok unggah foto: pilih warna + pilih file (boleh banyak file sekaligus) --}}
<div class="pg" style="border:1px dashed #cbd5e1;border-radius:12px;padding:12px;margin-bottom:10px">
    <div style="display:flex;gap:8px;align-items:center">
        <select class="color-select" name="new_photos[{{ $i }}][color]" style="margin:0;flex:1">
            <option value="">Pilih warna</option>
            @foreach ($colorOptions as $c)<option value="{{ $c }}" @selected(old('new_photos.'.$i.'.color') === $c)>{{ $c }}</option>@endforeach
        </select>
        @if ($removable ?? false)<button type="button" data-remove-group style="border:0;background:none;color:#c62828;cursor:pointer;font-weight:600">Hapus</button>@endif
    </div>
    <input type="file" class="pg-file" name="new_photos[{{ $i }}][files][]" multiple accept="image/*" style="margin-top:8px">
    <div class="gl pg-preview" style="flex-wrap:wrap;margin-top:6px"></div>
</div>
