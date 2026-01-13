@props([
    'field',
])

@php
    $options = $field['options'] ?? [];
    $css = [];

    // Font size
    if (isset($options['z-index'])) {
        $css[] = 'z-index: ' . (int) $options['z-index'];
    }

    // Font size
    if (isset($options['fontSize'])) {
        $css[] = 'font-size: ' . (int) $options['fontSize'] . 'px';
    }

    // Text align
    if (isset($options['align'])) {
        $css[] = 'text-align: ' . $options['align'];
    }

    // Text color
    if (isset($options['color'])) {
        $css[] = 'color: ' . $options['color'];
    }

    // Font weight
    if (isset($options['fontWeight'])) {
        $css[] = 'font-weight: ' . $options['fontWeight'];
    }

    // Line height (opcional)
    if (isset($options['lineHeight'])) {
        $css[] = 'line-height: ' . $options['lineHeight'];
    }

@endphp

{{ implode('; ', $css) }}
