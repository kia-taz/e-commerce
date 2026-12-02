@props(['path' => null, 'size' => 48])
@if ($path)
    <img src="{{ \App\Support\Fmt::img($path) }}" alt="" style="width:{{ $size }}px;height:{{ $size }}px;border-radius:8px;object-fit:cover;flex:none">
@else
    <span style="width:{{ $size }}px;height:{{ $size }}px;border-radius:8px;background:#eaf1ff;display:inline-flex;align-items:center;justify-content:center;flex:none"><x-icon name="box" color="#8aa4d6" :size="$size / 2"/></span>
@endif
