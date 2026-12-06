@props(['rating' => 0, 'count' => null, 'size' => null, 'showEmpty' => true])
@php
    $rating = (float) $rating;
    $full = (int) floor($rating);
    $half = ($rating - $full) >= 0.5;
@endphp
@if ($count === 0 && $showEmpty)
    <span class="rating-none" {{ $attributes }}><i class="bi bi-star me-1"></i>No reviews yet</span>
@elseif ($count !== 0)
    <span class="d-inline-flex align-items-center" {{ $attributes }}>
        <span class="stars" @if ($size) style="font-size: {{ $size }}" @endif role="img" aria-label="Rated {{ number_format($rating, 1) }} out of 5">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $full)
                    <i class="bi bi-star-fill"></i>
                @elseif ($i === $full + 1 && $half)
                    <i class="bi bi-star-half"></i>
                @else
                    <i class="bi bi-star"></i>
                @endif
            @endfor
        </span>
        @if ($count !== null)
            <span class="rating-text">{{ number_format($rating, 1) }} ({{ $count }})</span>
        @endif
    </span>
@endif
