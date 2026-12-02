@if (session('ok'))<div class="kp-flash ok">{{ session('ok') }}</div>@endif
@if (session('error'))<div class="kp-flash er">{{ session('error') }}</div>@endif
@if ($errors->any())
    <div class="kp-flash er"><b>Periksa kembali isian kamu:</b><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
