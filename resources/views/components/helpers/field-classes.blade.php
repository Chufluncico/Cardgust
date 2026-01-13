@props([
    'field',
])

@php
    $options = $field['options'] ?? [];
    $classes = [];

    /*
    |--------------------------------------------------------------------------
    | FONT SIZE
    |--------------------------------------------------------------------------
    */
    // fontSize → if
    /*
    if (isset($options['fontSize'])) {
        $size = (int) $options['fontSize'];

        if ($size <= 12) {
            $classes[] = 'text-xs';
        } elseif ($size <= 14) {
            $classes[] = 'text-sm';
        } elseif ($size <= 16) {
            $classes[] = 'text-base';
        } else {
            $classes[] = 'text-lg';
        }
    }
    */
    if (isset($options['fontSize'])) {
        $classes[] = 'text-[' . (int) $options['fontSize'] . 'px]';
    }

    /*
    |--------------------------------------------------------------------------
    | TEXT ALIGN
    |--------------------------------------------------------------------------
    */
    if (isset($options['align'])) {
        $classes[] = match ($options['align']) {
            'left'   => 'text-left',
            'center' => 'text-center',
            'right'  => 'text-right',
            'justify'=> 'text-justify',
            default  => 'text-left',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | FONT WEIGHT
    |--------------------------------------------------------------------------
    */
    if (isset($options['fontWeight'])) {
        $classes[] = match ($options['fontWeight']) {
            'light'  => 'font-light',
            'normal' => 'font-normal',
            'medium' => 'font-medium',
            'bold'   => 'font-bold',
            default  => 'font-normal',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | TEXT COLOR
    |--------------------------------------------------------------------------
    | (solo colores permitidos)
    |--------------------------------------------------------------------------
    */
    /*
    if (isset($options['color'])) {
        $classes[] = match ($options['color']) {
            'black' => 'text-black',
            'white' => 'text-white',
            'gray'  => 'text-zinc-500',
            'red'   => 'text-red-500',
            'blue'  => 'text-blue-500',
            default => 'text-zinc-800',
        };
    }
    */
    if (isset($options['color'])) {
        $classes[] = 'text-[' . $options['color'] . ']';
    }
@endphp

{{ implode(' ', $classes) }}
