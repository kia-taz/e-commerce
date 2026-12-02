{{-- $placeholder: teks kolom cari, $selects: ['nama' => ['label' => '..', 'options' => [nilai => label]]] --}}
<form method="get" class="fl">
    <div class="s"><x-icon name="search" color="#5a6682" :size="16"/><input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}"></div>
    @foreach ($selects as $name => $s)
        <select name="{{ $name }}" onchange="this.form.submit()" aria-label="{{ $s['label'] }}">
            <option value="">{{ $s['label'] }}</option>
            @foreach ($s['options'] as $v => $l)
                <option value="{{ $v }}" @selected((string) request($name) === (string) $v)>{{ $l }}</option>
            @endforeach
        </select>
    @endforeach
    <button class="btn o" type="submit">Filter</button>
    <a class="rs" href="{{ url()->current() }}">Reset</a>
</form>
