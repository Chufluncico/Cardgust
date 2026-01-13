<div x-data="{ tab: 'fields' }">


<div class="flex flex-row mb-2 border-zinc-200 dark:border-zinc-700">
    <div class="py-2 px-6 text-xs font-bold uppercase">
        Fields
    </div>
</div>


{{-- ADD ELEMENTS --}}
<div x-show="tab === 'fields'" >
    
    <div class="p-2 ww-full">
        <div class="w-full flex flex-col">

            @foreach ($cardData['fields'] ?? [] as $field)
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