@props(['name', 'color' => 'currentColor', 'size' => 20])
@php
$p = [
    'home' => 'M3 11l9-8 9 8v10h-6v-6H9v6H3z',
    'tag' => 'M3 12V4h8l10 10-8 8z',
    'box' => 'M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8',
    'user' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0',
    'card' => 'M3 6h18v12H3zM3 10h18',
    'truck' => 'M2 7h11v9H2zM13 10h4l4 3v3h-8zM6 19h.01M17 19h.01',
    'pin' => 'M12 21s7-6 7-11a7 7 0 10-14 0c0 5 7 11 7 11zM12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z',
    'star' => 'M12 3l2.7 5.6 6.3.9-4.5 4.4 1 6.2-5.5-2.9-5.5 2.9 1-6.2L3 9.5l6.3-.9z',
    'chart' => 'M5 20V10M11 20V4M17 20v-8M3 20h18',
    'folder' => 'M3 6h7l2 2h9v11H3z',
    'file' => 'M6 3h9l4 4v14H6zM9 12h7M9 16h7',
    'arch' => 'M3 5h18v4H3zM5 9v11h14V9M10 13h4',
    'cart' => 'M3 4h3l2 11h10l2-8H7',
    'search' => 'M11 18a7 7 0 100-14 7 7 0 000 14zM21 21l-5-5',
    'bulb' => 'M9 18h6M10 21h4M12 3a6 6 0 00-4 10c1 1 1 2 1 3h6c0-1 0-2 1-3a6 6 0 00-4-10z',
    'reset' => 'M4 12a8 8 0 108-8M4 4v5h5',
];
@endphp
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none"><path d="{{ $p[$name] ?? '' }}"/></svg>
