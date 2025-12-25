{{-- Credit: Lucide (https://lucide.dev) --}}

@props([
    'variant' => 'outline',
])

@php
    if ($variant === 'solid') {
        //throw new \Exception('The "solid" variant is not supported in Lucide.');
    }

    $classes = Flux::classes('shrink-0')->add(
        match ($variant) {
            'outline' => '[:where(&)]:size-6',
            'solid' => '[:where(&)]:size-6',
            'mini' => '[:where(&)]:size-5',
            'micro' => '[:where(&)]:size-4',
        },
    );

    $strokeWidth = match ($variant) {
        'outline' => 2,
        'mini' => 2.25,
        'micro' => 2.5,
        default => 2,
    };
@endphp

<svg
    {{ $attributes->class($classes) }}
    data-flux-icon
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="{{ $strokeWidth }}"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    data-slot="icon"
>
    <path transform="rotate(45, 6.6967, 17.3033)" id="svg_1" d="m6.6967,14.8033l0,5"/>
    <path transform="rotate(45, 13.7678, 10.2322)" id="svg_2" d="m10.76777,11.49223a2,2 0 0 1 -1.11,1.79l-1.78,0.9a2,2 0 0 0 -1.11,1.79l0,0.76a1,1 0 0 0 1,1l12,0a1,1 0 0 0 1,-1l0,-0.76a2,2 0 0 0 -1.11,-1.79l-1.78,-0.9a2,2 0 0 1 -1.11,-1.79l0,-3.76a1,1 0 0 1 1,-1a2,2 0 0 0 0,-4l-8,0a2,2 0 0 0 0,4a1,1 0 0 1 1,1l0,3.76z"/>
</svg>