@props(['icon', 'label', 'value', 'trend' => null])
<div class="c" style="margin:0">
    <div class="sh"><div class="ico"><x-icon :name="$icon" color="#2f6fed"/></div><small>{{ $label }}</small></div>
    <b class="sv">{{ $value }}</b>
    @if ($trend)<span class="stn {{ $trend[1] }}">{{ $trend[0] }}</span><span class="stn">dari bulan lalu</span>@endif
</div>
