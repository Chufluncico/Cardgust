@props([
    'schema',
    'selectedFieldKey' => null,
])

@php
    $field = collect($schema['fields'] ?? [])->firstWhere('key', $selectedFieldKey);

    $selectedIndex = collect($schema['fields'] ?? [])->search(fn ($f) => $f['key'] === $selectedFieldKey);

    $fieldTypes = config('fieldTypes');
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

    {{-- FIELD DATA --}}
    <div x-show="tab === 'fielddata'" class="p-2">

        @if ($field && $selectedIndex !== false)

            <flux:field wire:key="field-editor-{{ $field['key'] }}">
                <flux:label class="mb-2 px-2 text-xs text-zinc-400 font-medium leading-none">Label</flux:label>
                <flux:input size="sm"
                    wire:model.change="schema.fields.{{ $selectedIndex }}.label"
                />
            </flux:field>

            <flux:separator variant="subtle" class="my-2" />

            <div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <flux:field wire:key="field-editor-{{ $field['key'] }}">
                        <div class="px-2 text-xs text-zinc-400 font-medium leading-none">Pos X</div>
                        <flux:input type="number" size="sm" class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.x" />
                    </flux:field>

                    <flux:field wire:key="field-editor-{{ $field['key'] }}">
                        <div class="px-2 text-xs text-zinc-400 font-medium leading-none">Pos Y</div>                        
                        <flux:input type="number" size="sm" class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.y" />
                    </flux:field>

                    <flux:field wire:key="field-editor-{{ $field['key'] }}">
                        <div class="px-2 text-xs text-zinc-400 font-medium leading-none">Width</div>                        
                        <flux:input type="number" size="sm" class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.w" />
                    </flux:field>

                    <flux:field wire:key="field-editor-{{ $field['key'] }}">
                        <div class="px-2 text-xs text-zinc-400 font-medium leading-none">Height</div>                        
                        <flux:input type="number" size="sm" class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.h" />
                    </flux:field>

                    <flux:field wire:key="field-editor-{{ $field['key'] }}">
                        <div class="px-2 text-xs text-zinc-400 font-medium leading-none">Z</div>                        
                        <flux:input type="number" size="sm" class="w-full"
                            wire:model.change="schema.fields.{{ $selectedIndex }}.style.z" />
                    </flux:field>
                </div>
            </div>

            <flux:separator variant="subtle" class="my-2" />

            <flux:modal.trigger name="delete-field-{{ $field['key'] }}">
                <flux:button size="xs" variant="danger">
                    Delete field
                </flux:button>
            </flux:modal.trigger>
            <flux:modal name="delete-field-{{ $field['key'] }}" class="min-w-[22rem]"
                wire:key="delete-modal-{{ $field['key'] }}">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg">Eliminar campo: {{ $field['label'] }}</flux:heading>

                        <flux:text class="mt-2">
                            Estás a punto de eliminar el campo "{{ $field['label'] }}".<br>
                            Esta acción no se puede deshacer.
                        </flux:text>
                    </div>

                    <div class="flex gap-2">
                        <flux:spacer />

                        <!-- Cerrar el modal -->
                        <flux:modal.close>
                            <flux:button variant="ghost">Cancelar</flux:button>
                        </flux:modal.close>

                        <!-- Confirmar la eliminación -->
                        <flux:button
                            variant="danger"
                            wire:click="deleteField('{{ $field['key'] }}')"
                        >
                            Eliminar campo
                        </flux:button>
                    </div>
                </div>
            </flux:modal>


        @else
            <p class="text-sm text-zinc-500">
                Seleccione un campo para editar
            </p>
        @endif
            
    </div>


    {{-- STYLE --}}
    <div x-show="tab === 'fieldstyle'" class="p-2">

        @if ($field && isset($fieldTypes[$field['type']]))

            <div wire:key="field-style-{{ $field['key'] }}">

                @foreach ($fieldTypes[$field['type']]['options'] as $optionKey => $definition)

                    @php
                        $current =
                            $schema['fields'][$selectedIndex]['options'][$optionKey]
                            ?? $definition['default']
                            ?? null;
                    @endphp

                    <div
                        class="mb-2"
                        wire:key="field-style-{{ $field['key'] }}-{{ $optionKey }}"
                    >

                        {{-- ENUM --}}
                        @if (isset($definition['enum']))
                            <flux:label class="mb-2 px-2 text-xs text-zinc-400 font-medium leading-none">{{ ucfirst($optionKey) }}</flux:label>
                            <flux:select
                                size="sm"
                                class="w-full mt-1"
                                wire:model.change="schema.fields.{{ $selectedIndex }}.options.{{ $optionKey }}"
                            >
                                @foreach ($definition['enum'] as $value)
                                    <flux:select.option value="{{ $value }}">
                                        {{ ucfirst($value) }}
                                    </flux:select.option>
                                @endforeach
                            </flux:select>

                        {{-- COLOR --}}
                        @elseif (($definition['type'] ?? null) === 'color')
                            <flux:label class="mb-2 px-2 text-xs text-zinc-400 font-medium leading-none">{{ ucfirst($optionKey) }}</flux:label>
                            <flux:input
                                type="color"
                                size="sm"
                                class="w-full mt-1"
                                wire:model.change="schema.fields.{{ $selectedIndex }}.options.{{ $optionKey }}"
                            />

                        {{-- URL --}}
                        @elseif (($definition['type'] ?? null) === 'url')
                            <flux:label class="mb-2 px-2 text-xs text-zinc-400 font-medium leading-none">{{ ucfirst($optionKey) }}</flux:label>
                            <flux:input
                                type="url"
                                size="sm"
                                class="w-full mt-1"
                                placeholder="https://..."
                                wire:model.live="schema.fields.{{ $selectedIndex }}.options.{{ $optionKey }}"
                            />

                        {{-- NUMBER / DEFAULT --}}
                        @else
                            <flux:label class="mb-2 px-2 text-xs text-zinc-400 font-medium leading-none">{{ ucfirst($optionKey) }}</flux:label>
                            <flux:input
                                type="number"
                                size="sm"
                                class="w-full mt-1"
                                min="{{ $definition['min'] ?? null }}"
                                max="{{ $definition['max'] ?? null }}"
                                wire:model.change="schema.fields.{{ $selectedIndex }}.options.{{ $optionKey }}"
                            />
                        @endif

                    </div>

                @endforeach

            </div>

        @else
            <p class="text-sm text-zinc-500">
                Este tipo de campo no tiene opciones configurables.
            </p>
        @endif

    </div>


</div>