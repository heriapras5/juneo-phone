@php
    // Satu path dipakai semua layer -> garis, glow, fill, flow, dan dot
    // selalu menempel di geometri yang sama (tidak mungkin terputus).
    $d          = $spark['d'];
    $endX       = $spark['endX'];
    $endY       = $spark['endY'];
    $lineId     = 'sparkLine' . ucfirst($id);
    $fillId     = 'sparkFill' . ucfirst($id);
    $blurId     = 'sparkBlur' . ucfirst($id);
    $flowPathId = 'sparkPath' . ucfirst($id);

    // Warna highlight = tint terang dari warna garis (bukan putih polos),
    // supaya kilau terbaca sebagai bagian dari garis yang sama.
    $hex = ltrim($color, '#');
    $tint = fn (int $c) => (int) round($c + (255 - $c) * 0.55);
    $flow = $flow ?? sprintf(
        '#%02X%02X%02X',
        $tint(hexdec(substr($hex, 0, 2))),
        $tint(hexdec(substr($hex, 2, 2))),
        $tint(hexdec(substr($hex, 4, 2)))
    );
@endphp
<svg class="kpi-spark w-full h-10" viewBox="0 0 200 40" preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="{{ $lineId }}" x1="0" y1="0" x2="200" y2="0" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="{{ $color }}" stop-opacity="0.95"/>
            <stop offset="100%" stop-color="{{ $color }}" stop-opacity="1"/>
        </linearGradient>
        <linearGradient id="{{ $fillId }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="{{ $color }}" stop-opacity="0.26"/>
            <stop offset="70%" stop-color="{{ $color }}" stop-opacity="0.06"/>
            <stop offset="100%" stop-color="{{ $color }}" stop-opacity="0"/>
        </linearGradient>
        <filter id="{{ $blurId }}" x="-10%" y="-40%" width="120%" height="180%">
            <feGaussianBlur stdDeviation="2.2"/>
        </filter>
    </defs>

    <g class="spark-wave">
        <path class="spark-fill" d="{{ $d }} L200,40 L0,40 Z" fill="url(#{{ $fillId }})"/>
        <path class="spark-glow" d="{{ $d }}" fill="none" stroke="{{ $color }}" stroke-width="5" stroke-opacity="0.34" filter="url(#{{ $blurId }})"/>
        <path class="spark-line" pathLength="100" d="{{ $d }}" fill="none" stroke="url(#{{ $lineId }})" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        <path class="spark-flow-glow" pathLength="100" d="{{ $d }}" fill="none" stroke="{{ $flow }}" stroke-width="6.5" stroke-opacity="0.7" stroke-linecap="round" filter="url(#{{ $blurId }})"/>
        <path id="{{ $flowPathId }}" class="spark-flow" pathLength="100" d="{{ $d }}" fill="none" stroke="{{ $flow }}" stroke-width="3.2" stroke-opacity="0.95" stroke-linecap="round"/>
        <circle class="spark-dot" cx="{{ $endX }}" cy="{{ $endY }}" r="2.8" fill="{{ $color }}"/>
        <circle class="spark-ping" cx="{{ $endX }}" cy="{{ $endY }}" r="2.8" fill="none" stroke="{{ $color }}" stroke-width="1.5"/>
        <g class="spark-comet">
            <circle r="5" fill="{{ $flow }}" opacity="0.5" filter="url(#{{ $blurId }})"/>
            <circle r="2.3" fill="{{ $flow }}"/>
            <animateMotion dur="3.2s" repeatCount="indefinite" begin="1.25s" calcMode="linear" keyPoints="0;0.7353" keyTimes="0;1">
                <mpath href="#{{ $flowPathId }}"/>
            </animateMotion>
        </g>
    </g>
</svg>
