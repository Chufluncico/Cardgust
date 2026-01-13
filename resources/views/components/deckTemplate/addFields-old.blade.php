<div x-data="{ tab: 'elements' }">

<div class="flex flex-row mb-2 border-zinc-200 dark:border-zinc-700">
    <div 
        class="cursor-pointer rounded-tl-lg basis-1/2 py-2 px-6 text-xs font-bold border-e border-zinc-200 dark:border-zinc-700 uppercase"
        :class="tab === 'format' ? ' ' : 'border-b text-zinc-500 bg-zinc-50 dark:bg-zinc-800'"
        @click="tab = 'format'"
    >
        Card format
    </div>
    <div 
        class="cursor-pointer rounded-tr-lg basis-1/2 py-2 px-6 text-xs font-bold  border-zinc-200 dark:border-zinc-700  uppercase"
        class="ppx-3 ppy-2"
        :class="tab === 'elements' ? ' ' : 'border-b text-zinc-500 bg-zinc-50 dark:bg-zinc-800'"
        @click="tab = 'elements'"
    >
        Add elements
    </div>
</div>


{{-- CARD FORMAT --}}
<div x-show="tab === 'format'" class="p-2">
    <div class="ww-full space-y-4 p-2 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700">
        {{-- esta pestaña ya no se usa --}}
    </div>
</div>


{{-- ADD ELEMENTS --}}
<div x-show="tab === 'elements'" >
    <div class="grid grid-cols-2 gap-2 p-2">
        <flux:button 
            size="xs" 
            icon="arrow-down-tray" 
            iconClass="size-8" 
            class="flex-col py-8" 
            wire:click="addField('text')"
        >
            Text
        </flux:button>
        <flux:button
            size="xs" 
            icon="arrow-down-tray" 
            iconClass="size-8" 
            class="flex-col py-8" 
            wire:click="addField('number')"
        >
            Number
        </flux:button>
        <flux:button
            size="xs" 
            icon="arrow-down-tray" 
            iconClass="size-8" 
            class="flex-col py-8" 
            wire:click="addField('image')"
        >
            Image
        </flux:button>
    </div>

    <flux:separator variant="subtle" class="my-2" />

    <div class="p-2 ww-full">
        <div class="mb-2 px-2 text-xs text-zinc-400 font-medium leading-none">Added</div>
        <div class="w-full flex flex-col mt-4">

            @foreach ($schema['fields'] as $field)
                @php
                    $isSelected = $selectedFieldKey === $field['key'];
                @endphp

                @php
                    $icon = match ($field['type'] ?? 'text') {
                        'text'  => 'type',
                        'image' => 'photo',
                        default => 'square',
                    };
                @endphp

                <flux:button size="xs" 
                    :variant="$isSelected ? 'primary' : null"
                    wire:key="field-list-{{ $field['key'] }}"
                    wire:click="selectField('{{ $field['key'] }}')"
                    class="w-full mb-1"
                    :icon="$icon"
                >
                    <span class="truncate">
                        {{ $field['label'] ?? $field['key'] }}
                    </span>
                </flux:button>
            @endforeach

        </div>
    </div>
</div>





</div>