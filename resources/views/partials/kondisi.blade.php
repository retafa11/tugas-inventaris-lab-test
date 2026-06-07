@php
    $class = match ($kondisi) {
        'Baik' => 'good',
        'Rusak' => 'bad',
        default => 'fix',
    };
@endphp
<span class="badge {{ $class }}">{{ $kondisi }}</span>
