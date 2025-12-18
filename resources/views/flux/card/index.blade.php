@blaze

@props([
	'icon' => null,
	'iconVariant' => null,
	'iconClass' => null,
   	'size' => null,
])

@php
    $iconVariant = $iconVariant
        ?? $attributes->pluck('icon:variant')
        ?? 'outline';

    $iconClass = $iconClass
        ?? $attributes->pluck('icon:class');
@endphp


@php
$classes = Flux::classes()
    ->add('bbg-white ddark:bg-white/10')
    ->add('border border-zinc-200 dark:border-white/10')
    ->add(match ($size) {
        'lg' => 'p-6 rounded-xl',
        'md' => 'p-4 rounded-lg',
        'sm' => 'p-3 rounded-md',
        default => 'p-4 rounded-lg',
    })
@endphp



<div {{ $attributes->class($classes) }}>

	<?php if ($icon): ?>
		<span class="inline-block text-white">
			<flux:icon name="{{ $icon }}" variant="{{ $iconVariant }}" class="{{ $iconClass }} text-[var(--color-zinc-500)] dark:text-[var(--color-white)]/80"/>
		</span>
	<?php endif; ?>

		{{ $slot }}

</div>