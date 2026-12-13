@props(['start', 'end'])

@php
    $startI = Carbon::parse($start);
    $endI = Carbon::parse($end);
@endphp

<p class="text-orange-600 text-sm font-bold">Time: {{ $startI->diff($endI) }}</p>
