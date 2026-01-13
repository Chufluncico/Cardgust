<?php

use App\Models\Mazo;
use App\Models\Proyecto;
use Livewire\Volt\Component;

new class extends Component
{
    public Mazo $mazo;
    public Proyecto $proyecto;
    //public $cartas;

    public string $view = 'grid'; // grid | table

    public function mount(Mazo $mazo, Proyecto $proyecto)
    {
        $this->mazo = $mazo;
        $this->proyecto = $proyecto;
    }

    public function setView(string $view): void
    {
        $this->view = $view;
    }

    public function with(): array
    {
        return [
            // AJUSTA esta relación al nombre real en tu modelo
            'cartas' => $this->mazo->cartas()->latest()->get(),
        ];
    }
};
?>


<div>

@php
    $icon = "gallery-horizontal-end";
    $iconVariant = "outline";
    $iconClass = "size-8 stroke-[var(--color-accent-content)]";
@endphp

<section class="space-y-6 lg:px-8">  

    <div class="relative flex mb-6 w-full">
        <flux:icon name="{{ $icon }}" variant="{{ $iconVariant }}" class="{{ $iconClass }} me-2 text-[var(--color-zinc-500)] dark:text-[var(--color-white)]/80"/>
        <flux:heading size="xl" level="1" class="me-2">{{ $mazo->name }}</flux:heading>
        <flux:button href="{{ route('mazos.edit', [$proyecto->user->username, $proyecto->slug, $mazo, 'general']) }}" icon="cog-6-tooth" size="sm" variant="ghost" iconClass="size-5" class="me-2"></flux:button>
        <flux:button 
            href="{{ route('mazos.showDesign', [$proyecto->user->username, $proyecto->slug, $mazo->slug]) }}" size="sm">Template</flux:button>
        <flux:spacer />
        <flux:button href="{{ route('cartas.create', [$proyecto->user->username, $proyecto->slug, $mazo->slug]) }}" variant="primary" size="sm" class="">Add card</flux:button>
    </div>
    <flux:separator variant="subtle" class="mb-6" />

</section>

<section class="sspace-y-6 lg:px-8">

    <div class="flex justify-start gap-2 mb-4"> 
        <flux:button
            wire:click="setView('grid')"
            :variant="$view === 'grid' ? 'primary' : 'ghost'"
            icon="squares-2x2"
            size="xs"
        >
            Grid
        </flux:button>

        <flux:button
            wire:click="setView('table')"
            :variant="$view === 'table' ? 'primary' : 'ghost'"
            icon="list-bullet"
            size="xs"
        >
            Tabla
        </flux:button>

        <flux:spacer />
    </div>


    <section>
    {{-- Contenido --}}
    @if ($view === 'grid')
        {{-- Vista GRID --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse ($cartas as $carta)
                <div class="rounded-lg border p-3">
                    <div class="font-semibold">
                        {{ $carta->name ?? 'Carta sin nombre' }}
                    </div>

                    <div class="text-xs text-muted">
                        ID #{{ $carta->id }}
                    </div>

                    {{-- Placeholder visual --}}
                    <div class="mt-2 h-32 rounded bg-zinc-100 dark:bg-zinc-800
                                flex items-center justify-center text-xs">
                        Preview
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-muted">
                    No hay cartas en este mazo todavía.
                </div>
            @endforelse
        </div>
    @else
        {{-- Vista TABLA --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Carta</th>
                        <th class="text-left py-2">Estado</th>
                        <th class="text-right py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cartas as $carta)
                        <tr class="border-b">
                            <td class="py-2">
                                {{ $carta->name ?? 'Carta sin nombre' }}
                            </td>
                            <td class="py-2">
                                <span class="text-green-600">✔ Válida</span>
                            </td>
                            <td class="py-2 text-right">
                                <flux:button size="sm" variant="ghost"
                                    href="{{ route('cartas.edit', [$proyecto->user->username, $proyecto->slug, $mazo->slug, $carta]) }}"
                                >
                                    Editar
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-muted">
                                No hay cartas en este mazo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
    </section>


</section>


</div>
