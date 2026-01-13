@props([
    //'schema',
    'cardData',
    'selectedFieldKey' => null,
])

@php
    $fields = $cardData['fields'] ?? [];

    $selectedIndex = collect($fields)
        ->search(fn ($f) => $f['key'] === $selectedFieldKey);

    $field = $selectedIndex !== false
        ? $fields[$selectedIndex]
        : null;
@endphp

<div x-data="{ tab: 'fielddata' }">

    <div class="flex flex-row mb-2 border-zinc-200 dark:border-zinc-700">
        <div 
            class="cursor-pointer rounded-tl-lg basis-1/2 py-2 px-6 text-xs font-bold border-e border-zinc-200 dark:border-zinc-700 uppercase"
            :class="tab === 'fielddata' ? ' ' : 'border-b text-zinc-500 bg-zinc-50 dark:bg-zinc-800'"
            @click="tab = 'fielddata'"
        >
            Field data
        </div>
        <div 
            class="cursor-pointer rounded-tr-lg basis-1/2 py-2 px-6 text-xs font-bold  border-zinc-200 dark:border-zinc-700  uppercase"
            class="ppx-3 ppy-2"
            :class="tab === 'fieldstyle' ? ' ' : 'border-b text-zinc-500 bg-zinc-50 dark:bg-zinc-800'"
            @click="tab = 'fieldstyle'"
        >
            Style
        </div>
    </div>


    <div x-show="tab === 'fielddata'" class="p-2">

        @if ($field && $selectedIndex !== false)

            <flux:field wire:key="field-card-{{ $field['key'] }}">
                <flux:label class="mb-2 px-2 text-xs text-zinc-400 font-medium leading-none">{{$field['label']}}</flux:label>
                <flux:input size="sm"
                    wire:model.change="cardData.fields.{{ $selectedIndex }}.value"
                />
            </flux:field>

            <flux:separator variant="subtle" class="my-2" />

            <div class="p-4 space-y-4">
                <flux:heading size="sm">
                    {{ $field['label'] ?? $field['key'] }}
                </flux:heading>

                {{-- input según tipo --}}
                @switch($field['type'])
                    @case('text')
                        <flux:input
                            label="Texto"
                            wire:key="field-card-{{ $field['key'] }}"
                            wire:model.defer="cardData.fields.{{ $selectedIndex }}.value"
                        />
                        @break

                    @case('number')
                        <flux:input
                            type="number"
                            label="Valor"
                            wire:model.defer="cardData.fields.{{ $selectedIndex }}.value"
                        />
                        @break

                    @case('textarea')
                        <flux:textarea
                            label="Texto"
                            wire:model.defer="cardData.fields.{{ $selectedIndex }}.value"
                        />
                        @break

                    @case('image')
                        <flux:input
                            label="Image URL"
                            placeholder="https://…"
                            wire:model.defer="cardData.fields.{{ $selectedIndex }}.value"
                        />
                        @break

                    @default
                        <p class="text-xs text-zinc-400">
                            Este tipo de campo no es editable.
                        </p>

                @endswitch
            </div>
        @else
            <div class="p-4 text-sm text-zinc-500">
                Seleccione un campo para editar
            </div>
        @endif

            

    </div>


    <div x-show="tab === 'fieldstyle'" class="p-2">

        @if ($field !== null && $selectedIndex !== false)

            <div class="space-y-4 p-4"
                wire:key="properties-{{ $selectedFieldKey }}"
            >

                <p>{{ $selectedFieldKey}}</p>

                <h3 class="text-sm font-semibold text-zinc-700">
                    Posición y tamaño
                </h3>

                <div class="grid grid-cols-2 gap-2 text-xs">

                    <label>
                        X
                        <input type="number"
                            class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.x">
                    </label>

                    <label>
                        Y
                        <input type="number"
                            class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.y">
                    </label>

                    <label>
                        Ancho
                        <input type="number"
                            class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.w">
                    </label>

                    <label>
                        Alto
                        <input type="number"
                            class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.h">
                    </label>

                </div>
            </div>
        @else
            <div class="p-4 text-sm text-zinc-400">
                Selecciona un campo para editar su posición
            </div>
        @endif

    </div>


</div>