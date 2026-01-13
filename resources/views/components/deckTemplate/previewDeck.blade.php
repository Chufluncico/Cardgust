@props([
    'schema',
    'selectedFieldKey' => null,
])

@php
    //$cardHeightPx = $this->schema['canvas']['height'];
    //$cardWidthPx = $this->schema['canvas']['width'];

    $cardHeightPx = $schema['canvas']['height'];
    $cardWidthPx  = $schema['canvas']['width'];

    $canvasHeightPx = $schema['canvas']['height'] + ($this->bleedPx * 2);
    $canvasWidthPx  = $schema['canvas']['width'] + ($this->bleedPx * 2);
@endphp

<div class="w-full flex flex-col items-start justify-center">


    {{-- CONTROLES DE ZOOM --}}
    <div class="flex w-full mb-4 items-center justify-center gap-2 text-xs">
        <flux:button size="xs" wire:click="zoomOut">
            −
        </flux:button>

        <span class="w-12 text-center">
            {{ round($this->finalZoom() * 100) }}%
        </span>

        <flux:button size="xs" wire:click="zoomIn">
            +
        </flux:button>

        <flux:button icon="fullscreen" size="xs" wire:click="zoomFit"></flux:button>

        <flux:button size="xs" wire:click="zoomOriginal">
            100%
        </flux:button>
    </div>{{-- /CONTROLES DE ZOOM --}}
    


    {{-- VIEWPORT --}}
    <div
        x-data="{
            observe() {
                let ro = new ResizeObserver(entries => {
                    for (let entry of entries) {
                        $wire.setViewportWidth(entry.contentRect.width);
                    }
                });
                ro.observe($el);
            }
        }"
        x-init="observe()"
        data-viewport
        class="w-full flex place-items-start items-startx justify-centerx overflow-scroll"
        style="
            height: {{ $this->cardHeightScaled }}px;
            
        "
    >


        {{-- ESPACIADOR --}}
        <div
            class="flex shrink-0 place-items-start justify-centerx items-startx m-auto border-1 border-dashed"
            style="
                width: {{ $canvasWidthPx * $this->finalZoom() }}px;
                height: {{ $canvasHeightPx * $this->finalZoom() }}px;
                background-color: {{ $schema['canvas']['background'] }};
            "
        >

            {{-- CONTENEDOR ESCALADO --}}
            <div
                style="
                    transform: scale({{ $this->finalZoom() }});
                    transform-origin: top left;

                "
            >

                {{-- WRAPPER CARTA --}}
                <div 
                    class="absolute m-auto border border-rose-600" 
                    style="
                        top: {{ $this->bleedPx }}px;
                        left: {{ $this->bleedPx }}px;
                        width: {{ $cardWidthPx }}px; 
                        height: {{ $cardHeightPx }}px;
                        
                    "
                    x-data="{
                        dragging: false,
                        targetEl: null,
                        fieldKey: null,
                        startX: 0,
                        startY: 0,
                        originX: 0,
                        originY: 0,

                        startDrag(e, key, x, y) {
                            console.log('startDrag', key);

                            this.dragging = true;
                            this.targetEl = e.currentTarget;
                            this.fieldKey = key;

                            this.startX = e.clientX;
                            this.startY = e.clientY;
                            this.originX = x;
                            this.originY = y;

                            const move = (ev) => this.onMove(ev);
                            const up   = (ev) => this.onUp(ev, move, up);

                            document.addEventListener('mousemove', move);
                            document.addEventListener('mouseup', up);
                        },

                        onMove(e) {
                            if (!this.dragging) return;

                            console.log('moving');

                            const zoom = {{ $this->finalZoom() }};
                            const dx = (e.clientX - this.startX) / zoom;
                            const dy = (e.clientY - this.startY) / zoom;

                            this.targetEl.style.transform =
                                `translate(${dx}px, ${dy}px)`;
                        },

                        onUp(e, move, up) {
                            if (!this.dragging) return;

                            const zoom = {{ $this->finalZoom() }};
                            const dx = (e.clientX - this.startX) / zoom;
                            const dy = (e.clientY - this.startY) / zoom;

                            const finalX = Math.round(this.originX + dx);
                            const finalY = Math.round(this.originY + dy);

                            this.targetEl.style.transform = '';

                            $wire.commitFieldPosition(
                                this.fieldKey,
                                finalX,
                                finalY
                            );

                            this.dragging = false;
                            this.targetEl = null;
                            this.fieldKey = null;

                            document.removeEventListener('mousemove', move);
                            document.removeEventListener('mouseup', up);
                        }
                    }"
                >

                    {{-- CARTA (SOLO VISUAL, SE ESCALA) --}}
                    <div class="w-full h-full">

                        {{-- PLACEHOLDER --}}
                        @if (empty($schema['fields']))
                            <div class="relative flex items-center justify-center text-lg text-zinc-400 m-auto my-6">
                                No elements
                            </div>
                        @endif

                        {{-- CAMPOS --}}
                        @foreach ($schema['fields'] as $field)
                            @php
                                $isSelected = $selectedFieldKey === $field['key'];
                                $options = $field['options'] ?? [];
                            @endphp

                            <div
                                wire:key="field-{{ $field['key'] }}"
                                wire:click.stop="selectField('{{ $field['key'] }}')"
                                @mousedown.stop="
                                    startDrag(
                                        $event,
                                        '{{ $field['key'] }}',
                                        {{ $field['style']['x'] }},
                                        {{ $field['style']['y'] }}
                                    )
                                "
                                class="
                                    absolute cursor-move border overflow-hidden
                                    {{ $isSelected
                                        ? 'z-10 border-blue-500 ring-2 ring-blue-300'
                                        : 'z-0 border-dashed border-zinc-400'
                                    }}
                                "
                                style="
                                    left: {{ $field['style']['x'] }}px;
                                    top: {{ $field['style']['y'] }}px;
                                    width: {{ $field['style']['w'] }}px;
                                    height: {{ $field['style']['h'] }}px;
                                    z-index: {{ $field['style']['z'] }};
                                    <x-helpers.field-style :field="$field" />
                                "
                            >

                                @switch($field['type'])

                                    {{-- TEXTO --}}
                                    @case('text')
                                    @case('textarea')
                                        <div class="w-full h-full pointer-events-none">
                                            {{ $field['label'] ?? $field['key'] }}
                                        </div>
                                        @break

                                    {{-- IMAGEN --}}
                                    @case('image')
                                        @php
                                            $src = $options['src'] ?? null;
                                            $fit = $options['fit'] ?? 'contain';
                                        @endphp

                                        @if ($src)
                                            <img
                                                src="{{ $src }}"
                                                alt=""
                                                class="w-full h-full pointer-events-none"
                                                style="object-fit: {{ $fit }};"
                                            />
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-xs text-zinc-400 pointer-events-none">
                                                Image
                                            </div>
                                        @endif
                                        @break

                                    {{-- FALLBACK --}}
                                    @default
                                        <div class="w-full h-full flex items-center justify-center text-xs text-zinc-400 pointer-events-none">
                                            {{ $field['type'] }}
                                        </div>

                                @endswitch
                            </div>
                        @endforeach


                    </div>{{-- /CARTA --}}
                </div>{{-- /WRAPPER CARTA --}}
            </div>{{-- /CONTENEDOR ESCALADO --}}
        </div>{{-- /ESPACIADOR --}}
    </div>{{-- /VIEWPORT --}}

    <div class="w-full mt-6">
        <flux:separator variant="subtle" class="mb-2" />
        <div class="w-full flex text-xs gap-2">
            <flux:badge color="zinc" size="sm" class="flex text-xs">w: {{$cardWidthPx}} px</flux:badge>
            <flux:badge color="zinc" size="sm" class="flex text-xs">h: {{$cardHeightPx}} px</flux:badge>
            <flux:spacer />
            <flux:modal.trigger name="deck-data">
                <flux:badge color="zinc" size="sm">data</flux:badge>
            </flux:modal.trigger>
            <flux:modal name="deck-data" flyout>
               <pre class="text-xs bg-zinc-100">
                    {{ json_encode($schema, JSON_PRETTY_PRINT) }}
                </pre>
            </flux:modal>
        </div>
    </div>
    
</div>





