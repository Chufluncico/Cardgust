<?php

use App\Models\Mazo;
use App\Models\Proyecto;
use App\Models\Carta;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

new class extends Component
{
    public Mazo $mazo;
    public Proyecto $proyecto;
    //public Carta $carta;

    //public array $schema = [];
    public array $cardData = [];
    public ?string $selectedFieldKey = null;
    public string $cardName = '';
    //public string $cardSlug = '';


    public float $bleedPx = 35;

    /** Zoom */
    public float $baseZoom = 1.0;
    public float $userZoom = 1.0;
    public float $cardHeightScaled = 0;


    public function mount(Mazo $mazo): void
    {
        $this->mazo = $mazo;

        // Copia profunda del schema del mazo
        $this->cardData = $mazo->schema ?? ['fields' => []];

        foreach ($this->cardData['fields'] as &$field) {
            $field['value'] = null;
        }
    }

    
    public function mountOld(Mazo $mazo, Proyecto $proyecto): void
    {
        $this->mazo = $mazo;

        $this->cardName = 'Carta sin nombre';
        $this->cardSlug = Str::slug($this->cardName);
        $this->schema = $mazo->schema ?? [];

        // Inicializar datos de la carta a partir del schema del mazo
        $this->cardData = collect($this->schema['fields'] ?? [])
            ->mapWithKeys(fn ($field) => [
                $field['key'] => $field['default'] ?? '',
            ])
            ->toArray();
    }


    public function finalZoom(): float
    {
        return round($this->baseZoom * $this->userZoom, 4);
    }
    

    public function setViewportWidth(int $width): void
    {
        $this->viewportWidth = $width;

        $cardWidth = $this->cardData['canvas']['width'] ?? 1;

        // Auto-fit
        $this->baseZoom = min(1, $width / ($cardWidth + $this->bleedPx * 2));

        // Altura escalada BASE (no manual)
        $this->recalculateCardHeight();
    }


    protected function recalculateCardHeight(): void
    {
        $height = $this->cardData['canvas']['height'] ?? 0;

        $this->cardHeightScaled = ($height + ($this->bleedPx * 2)) * $this->baseZoom * $this->userZoom;
    }


    public function selectField(string $key): void
    {
        $this->selectedFieldKey = $key;
    }


    public function saveNew(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $slug = Str::slug($this->name);

        if ($this->mazo->cartas()->where('slug', $slug)->exists()) {
            throw ValidationException::withMessages([
                'name' => 'Ya existe una carta con ese nombre en este mazo.',
            ]);
        }

        $this->mazo->cartas()->create([
            'name' => $this->name,
            'slug' => $slug,
            'data' => $this->data,
        ]);

        $this->redirectRoute('mazos.show', [
            $this->mazo->proyecto->user->username,
            $this->mazo->proyecto->slug,
            $this->mazo->slug,
        ]);
    }


    public function save(): void
    {
        // 1️⃣ Validar nombre (único por mazo)
        $this->validate([
            'cardName' => ['required', 'string', 'max:255',],
        ]);

        // 2️⃣ Generar slug a partir del nombre
        $slug = Str::slug($this->cardName);

        $exists = Carta::where('deck_id', $this->mazo->id)
            ->where('slug', $slug)
            ->exists();

        if ($exists) {
            $this->addError(
                'cardName',
                __('Ya existe otra carta con este nombre en este mazo.')
            );
            return;
        }

        // 3️⃣ Crear carta
        $card = Carta::create([
            'deck_id' => $this->mazo->id,
            'name'    => $this->cardName,
            'slug'    => $slug,
            'data'    => $this->cardData,
        ]);

        // 4️⃣ Redirigir al mazo (o donde toque)
        $this->redirectRoute(
            'mazos.show', 
            [
                'user'     => $this->mazo->proyecto->user,
                'proyecto' => $this->mazo->proyecto->slug,
                'mazo'     => $this->mazo->slug,
            ],
            navigate: true
        );
    }









};
?>









<div>

@php
    $icon = "layout-template";
    $iconVariant = "outline";
    $iconClass = "size-8 stroke-[var(--color-accent-content)]";
@endphp

<section class="space-y-6 lg:px-8">  

    <div class="relative flex mb-6 w-full">
        <flux:icon name="{{ $icon }}" variant="{{ $iconVariant }}" class="{{ $iconClass }} me-2 text-[var(--color-zinc-500)] dark:text-[var(--color-white)]/80"/>
        <flux:heading size="xl" level="1">Card</flux:heading>
        <flux:field>
            <flux:input wire:model.defer="cardName" required type="text" size="sm" placeholder="Name of card" class="w-xs mx-2" />
            <flux:error name="cardName" class="mt-0!" />
        </flux:field>
        <flux:spacer />
        <flux:button  size="sm" variant="primary"
            wire:click="save"
        >
            Guardar carta
        </flux:button>
    </div>
    <flux:separator variant="subtle" class="mb-6" />

</section>


<section class="space-y-6 lg:px-8">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">  

        {{-- columna 1 --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-900">
            <x-cardCreate.fieldsList
                :cardData="$cardData"
                :selectedFieldKey="$selectedFieldKey"
            />
        </div>{{-- columna 1 --}}

        {{-- columna 2-3 --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <x-cardCreate.previewCard 
                :cardData="$cardData"
                :selectedFieldKey="$selectedFieldKey"
            />
        </div>{{-- columna 2-3 --}}  

        {{--columna 4 --}}
        <div class="rounded-lg border border-zinc-200 bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-900">
            <x-cardCreate.propertiesFields
                :cardData="$cardData"
                :selectedFieldKey="$selectedFieldKey"
            />
        </div>{{--columna 4 --}}
        
    </div>{{--grid --}}

</section>


</div>
