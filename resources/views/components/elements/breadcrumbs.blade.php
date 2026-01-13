@props([
    'breadcrumbs' => [],
])

<flux:breadcrumbs class="text-nowrapp whitespace-nowrap overflow-hidden text-ellipsis"> 
    @foreach ($breadcrumbs as $breadcrumb)
        @if (!$loop->last)
            <flux:breadcrumbs.item href="{{ $breadcrumb['url'] }}" separator="slash" class="text-sm decoration-zinc-100!">{{ $breadcrumb['label'] }}</flux:breadcrumbs.item>
        @else
        <flux:breadcrumbs.item href="{{ $breadcrumb['url'] }}" separator="slash" class="text-sm decoration-zinc-100!">{{ $breadcrumb['label'] }}</flux:breadcrumbs.item>
            <flux:breadcrumbs.item separator="slash" class="">
            </flux:breadcrumbs.item>
        @endif
    @endforeach
</flux:breadcrumbs>