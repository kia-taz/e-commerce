@if ($paginator->hasPages())
<span class="pgs">
    @if ($paginator->onFirstPage())<i>&lsaquo;</i>@else<a href="{{ $paginator->previousPageUrl() }}"><i>&lsaquo;</i></a>@endif
    @foreach ($elements as $el)
        @if (is_string($el))<i>{{ $el }}</i>@endif
        @if (is_array($el))
            @foreach ($el as $page => $url)<a href="{{ $url }}"><i class="{{ $page == $paginator->currentPage() ? 'on' : '' }}">{{ $page }}</i></a>@endforeach
        @endif
    @endforeach
    @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}"><i>&rsaquo;</i></a>@else<i>&rsaquo;</i>@endif
</span>
@endif
