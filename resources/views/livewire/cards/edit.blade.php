<?php

use App\Models\User;
use App\Models\Mazo;
use App\Models\Proyecto;
use App\Models\Carta;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    //public User $user;
    public Mazo $mazo;
    public Proyecto $proyecto;
    public Carta $carta;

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


    public function mount(Mazo $mazo, Proyecto $proyecto, Carta $carta): void
    {

        $this->mazo = $mazo;
        $this->proyecto = $proyecto;
        //$this->carta = $carta;
        $this->cardName = $carta->name ?? '';

        // Cargar snapshot de la carta
        $this->cardData = $carta->data ?? [];

        // Seguridad: normalizar si el mazo cambió
        $this->normalizeCardData();
    }


    protected function normalizeCardData(): void
    {
        $schema = $this->mazo->schema;
        $fields = [];

        foreach ($schema['fields'] as $templateField) {

            $existing = collect($this->cardData['fields'] ?? [])
                ->firstWhere('key', $templateField['key']);

            $fields[] = array_merge(
                $templateField,
                [
                    'value'     => $existing['value'] ?? null,
                    'overrides' => $existing['overrides'] ?? [],
                ]
            );
        }

        $this->cardData['canvas'] = $schema['canvas'];
        $this->cardData['fields'] = $fields;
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



    public function save(): void
    {
        $this->validate([
            'cardName' => ['required', 'string', 'max:255'],
        ]);

        $slug = Str::slug($this->cardName);

        $exists = Carta::where('deck_id', $this->mazo->id)
            ->where('slug', $slug)
            ->where('id', '!=', $this->carta->id) // <-- excluye la carta actual
            ->exists();

        if ($exists) {
            $this->addError(
                'cardName',
                __('Ya existe otra carta con este nombre en este mazo.')
            );
            return;
        }


        // Slug NO cambia
        $this->carta->update([
            'name' => $this->cardName,
            'slug' => $slug,
            'data' => $this->cardData,
        ]);

        $this->redirectRoute(
            'mazos.show',
            [
                $this->proyecto->user->username,
                $this->proyecto->slug,
                $this->mazo->slug,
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
            <flux:input wire:model="cardName" required type="text" size="sm" placeholder="Name of card" class="w-xs mx-2" />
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