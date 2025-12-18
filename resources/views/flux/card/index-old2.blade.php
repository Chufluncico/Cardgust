@blaze

@php $iconVariant ??= $attributes->pluck('icon:variant'); @endphp

@props([
		'icon' => null,
   	'size' => null,
])

@php
$classes = Flux::classes()
    ->add('rounded-xl')
    ->add('bg-white dark:bg-white/10')
    ->add('border border-zinc-200 dark:border-white/10')
    ->add(match ($size) {
        'lg' => 'text-sm p-8 rounded-xl',
        default => 'text-sm py-1',
        'sm' => 'text-xs py-1 rounded-lg',
    })
@endphp

@php
	$classes = Flux::classes()->add('rounded-lg p-2 sm:p-4');
@endphp

<div {{ $attributes->class($classes) }}>

	<?php if ($icon): ?>
		<span class="inline-block text-white">
			<flux:icon :$icon :variant="$iconVariant" class="size-8 text-[var(--color-zinc-500)] dark:text-[var(--color-white)]/80"/>
		</span>
	<?php endif; ?>

		{{ $slot }}

</div>