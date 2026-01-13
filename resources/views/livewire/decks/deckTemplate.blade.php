<?php

use App\Models\Mazo;
use App\Models\Proyecto;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

new class extends Component
{
    public Mazo $mazo;
    public array $schema = [];
    public ?string $selectedFieldKey = null;

    public float $bleedPx = 35;
    public int $viewportWidth = 0;

    public float $baseZoom = 1.0;
    public float $userZoom = 1.0;
    public float $cardHeightScaled = 0;

    
    public function mount(Mazo $mazo): void
    {
        $this->mazo = $mazo;

        // Cargar schema tal cual viene de BD
        $this->schema = $mazo->schema ?? [];

        // Normalizar (estructura + contrato)
        $this->normalizeSchema();
    }



    protected function normalizeSchema(): void
    {
        $fieldTypes = config('fieldTypes');

        // Asegurar estructura base
        $this->schema['fields'] ??= [];

        foreach ($this->schema['fields'] as $i => $field) {

            /* ======================================================
             |  FASE 1: NORMALIZACIÓN ESTRUCTURAL (BASE)
             |======================================================*/

            // key
            $this->schema['fields'][$i]['key'] ??= null;

            // type
            $this->schema['fields'][$i]['type'] ??= null;

            // label
            if (
                ! isset($field['label']) ||
                ! is_string($field['label']) ||
                trim($field['label']) === ''
            ) {
                $this->schema['fields'][$i]['label'] =
                    ucfirst($field['type'] ?? 'Field');
            }

            // visible (nuevo)
            if (! isset($field['visible']) || ! is_bool($field['visible'])) {
                $this->schema['fields'][$i]['visible'] = true;
            }

            // style (layout base)
            if (! isset($field['style']) || ! is_array($field['style'])) {
                $this->schema['fields'][$i]['style'] = [
                    'x' => 40,
                    'y' => 40,
                    'w' => 200,
                    'h' => 32,
                    'z' => 0,
                ];
            } else {
                $this->schema['fields'][$i]['style'] = [
                    'x' => is_numeric($field['style']['x'] ?? null) ? (int) $field['style']['x'] : 40,
                    'y' => is_numeric($field['style']['y'] ?? null) ? (int) $field['style']['y'] : 40,
                    'w' => is_numeric($field['style']['w'] ?? null) ? (int) $field['style']['w'] : 200,
                    'h' => is_numeric($field['style']['h'] ?? null) ? (int) $field['style']['h'] : 32,
                    'z' => is_numeric($field['style']['z'] ?? null) ? (int) $field['style']['z'] : 0,
                ];
            }

            // options (estructura mínima)
            if (! isset($field['options']) || ! is_array($field['options'])) {
                $this->schema['fields'][$i]['options'] = [];
            }

            /* ======================================================
             |  FASE 2: NORMALIZACIÓN SEGÚN CONTRATO (POR TIPO)
             |======================================================*/

            $type = $this->schema['fields'][$i]['type'];

            // Si el tipo no existe en el contrato, no tocamos (lo validará validateSchema)
            if (! $type || ! isset($fieldTypes[$type])) {
                continue;
            }

            // Rellenar defaults de options desde el contrato
            foreach ($fieldTypes[$type]['options'] as $key => $def) {
                if (! array_key_exists($key, $this->schema['fields'][$i]['options'])) {
                    $this->schema['fields'][$i]['options'][$key] = $def['default'];
                }
            }
        }
    }


    protected function validateSchema(): void
    {
        $schema = $this->schema;
        $fieldTypes = config('fieldTypes'); // Cargar el contrato de los tipos de campo

        /* ===============================
         |  FIELDS
         |===============================*/
        if (! isset($schema['fields']) || ! is_array($schema['fields'])) {
            throw ValidationException::withMessages([
                'schema' => 'El mazo no tiene campos definidos.',
            ]);
        }

        $keys = [];

        foreach ($schema['fields'] as $index => $field) {

            /* ---------- key ---------- */
            if (empty($field['key']) || ! is_string($field['key'])) {
                throw ValidationException::withMessages([
                    'schema' => "El campo #{$index} no tiene key válida.",
                ]);
            }

            if (in_array($field['key'], $keys, true)) {
                throw ValidationException::withMessages([
                    'schema' => "La key '{$field['key']}' está duplicada.",
                ]);
            }
            $keys[] = $field['key'];

            /* ---------- label ---------- */
            if (empty($field['label']) || ! is_string($field['label'])) {
                throw ValidationException::withMessages([
                    'schema' => "El campo '{$field['key']}' no tiene label.",
                ]);
            }

            /* ---------- type ---------- */
            if (
                empty($field['type']) ||
                ! isset($fieldTypes[$field['type']])
            ) {
                throw ValidationException::withMessages([
                    'schema' => "El campo '{$field['key']}' tiene un tipo inválido.",
                ]);
            }

            /* ---------- visible ---------- */
            if (! array_key_exists('visible', $field) || ! is_bool($field['visible'])) {
                throw ValidationException::withMessages([
                    'schema' => "El campo '{$field['key']}' tiene visible inválido.",
                ]);
            }

            /* ---------- style ---------- */
            foreach (['x', 'y', 'w', 'h', 'z'] as $prop) {
                if (
                    ! isset($field['style'][$prop]) ||
                    ! is_numeric($field['style'][$prop]) ||
                    $field['style'][$prop] < 0
                ) {
                    throw ValidationException::withMessages([
                        'schema' => "El campo '{$field['label']}' tiene un style inválido (propiedad: {$prop}).",
                    ]);
                }
            }

            /* ---------- options ---------- */
            if (! isset($field['options']) || ! is_array($field['options'])) {
                throw ValidationException::withMessages([
                    'schema' => "El campo '{$field['key']}' no tiene options válidas.",
                ]);
            }

            // Validar options según contrato
            foreach ($field['options'] as $optKey => $value) {
                if (! isset($fieldTypes[$field['type']]['options'][$optKey])) {
                    throw ValidationException::withMessages([
                        'schema' => "El campo '{$field['key']}' tiene una opción inválida: {$optKey}.",
                    ]);
                }

                // Validar que el valor esté dentro del rango permitido (si aplica)
                $definition = $fieldTypes[$field['type']]['options'][$optKey];

                if (isset($definition['min']) && $value < $definition['min']) {
                    throw ValidationException::withMessages([
                        'schema' => "La opción '{$optKey}' del campo '{$field['key']}' es menor que el mínimo permitido.",
                    ]);
                }

                if (isset($definition['max']) && $value > $definition['max']) {
                    throw ValidationException::withMessages([
                        'schema' => "La opción '{$optKey}' del campo '{$field['key']}' supera el máximo permitido.",
                    ]);
                }

                // Validar valores de `enum` si existen
                if (isset($definition['enum']) && ! in_array($value, $definition['enum'], true)) {
                    throw ValidationException::withMessages([
                        'schema' => "La opción '{$optKey}' del campo '{$field['key']}' tiene un valor inválido: {$value}.",
                    ]);
                }
            }
        }
    }


    public function addField(string $type): void
    {
        $fieldTypes = config('fieldTypes');

        // 1️⃣ Validar tipo contra el contrato
        if (! isset($fieldTypes[$type])) {
            throw ValidationException::withMessages([
                'schema' => "El tipo de campo '{$type}' no está definido.",
            ]);
        }

        // 2️⃣ Generar key única
        $key = $type . '_' . Str::uuid();

        // 3️⃣ Crear field MINIMAL (el resto lo normaliza el sistema)
        $field = [
            'key'     => $key,
            'type'    => $type,
            'label'   => ucfirst($type),
            'visible' => true,
            // style y options se normalizan automáticamente
        ];

        // 4️⃣ Añadir al schema
        $this->schema['fields'][] = $field;

        // 5️⃣ Normalizar inmediatamente (para que la UI no rompa)
        $this->normalizeSchema();

        // 6️⃣ Seleccionar automáticamente
        $this->selectedFieldKey = $key;

        // 7️⃣ Recalcular preview si procede
        $this->recalculateCardHeight();
    }


    public function deleteFieldOld(string $key): void
    {
        $index = collect($this->schema['fields'])
            ->search(fn ($field) => $field['key'] === $key);

        if ($index === false) {
            return; // no existe, no hacemos nada
        }

        unset($this->schema['fields'][$index]);

        // Reindexar array
        $this->schema['fields'] = array_values($this->schema['fields']);

        // Si el borrado era el seleccionado, limpiar selección
        if ($this->selectedFieldKey === $key) {
            $this->selectedFieldKey = null;
        }

        // Normalizar por si acaso (opcional pero seguro)
        $this->normalizeSchema();

        // Recalcular preview
        $this->recalculateCardHeight();
    }

    public function deleteField(string $key): void
    {
        $this->schema['fields'] = array_values(
            array_filter(
                $this->schema['fields'],
                fn ($field) => $field['key'] !== $key
            )
        );

        // limpiar selección si era el borrado
        if ($this->selectedFieldKey === $key) {
            $this->selectedFieldKey = null;
        }

        // Normalizar por si acaso (opcional pero seguro)
        $this->normalizeSchema();

        // recalcular preview si procede
        $this->recalculateCardHeight();
    }



    public function selectField(string $key): void
    {
        $this->selectedFieldKey = $key;
    }


    public function setViewportWidth(int $width): void
    {
        $this->viewportWidth = $width;

        $cardWidth = $this->schema['canvas']['width'] ?? 1;

        // Auto-fit
        $this->baseZoom = min(1, $width / ($cardWidth + $this->bleedPx * 2));

        // Altura escalada BASE (no manual)
        $this->recalculateCardHeight();
    }


    protected function recalculateCardHeight(): void
    {
        $height = $this->schema['canvas']['height'] ?? 0;

        $this->cardHeightScaled = ($height + ($this->bleedPx * 2)) * $this->baseZoom * $this->userZoom;
    }


    public function finalZoom(): float
    {
        return round($this->baseZoom * $this->userZoom, 4);
    }
    

    public function zoomIn(): void
    {
        $final = $this->finalZoom();
        $final = min($final + 0.1, 3);
        $this->userZoom = $final / max($this->baseZoom, 0.0001);
        //$this->userZoom = min($this->userZoom + 0.1, 3);
        $this->recalculateCardHeight();
    }


    public function zoomOut(): void
    {
        $final = $this->finalZoom();
        $final = max($final - 0.1, 0.2);
        $this->userZoom = $final / max($this->baseZoom, 0.0001);
        //$this->userZoom = max($this->userZoom - 0.1, 0.2);
        $this->recalculateCardHeight();
    }


    public function zoomFit(): void
    {
        $this->userZoom = 1.0;
        $this->recalculateCardHeight();
    }


    public function zoomOriginal(): void
    {
        if ($this->baseZoom <= 0) {
            return;
        }

        $this->userZoom = 1 / $this->baseZoom;
        $this->recalculateCardHeight();
    }


    public function updateFieldPosition(string $key, float $x, float $y): void
    {
        foreach ($this->schema['fields'] as &$field) {
            if ($field['key'] === $key) {
                $field['style']['x'] = round($x);
                $field['style']['y'] = round($y);
                break;
            }
        }
    }


    public function commitFieldPosition(string $key, int $x, int $y): void
    {
        foreach ($this->schema['fields'] as &$field) {
            if ($field['key'] === $key) {
                $field['style']['x'] = $x;
                $field['style']['y'] = $y;
                break;
            }
        }
    }

    
    public function saveOld2(): void
    {
        // 1️⃣ Normalizar SIEMPRE antes de tocar nada
        $this->normalizeSchema();

        // 2️⃣ Validar estructura y contrato
        $this->validateSchema();

        // 3️⃣ Guardar de forma explícita (sin fillable)
        $this->mazo->schema = $this->schema;
        $this->mazo->save();

        // 4️⃣ Feedback UI
        $this->dispatch('notify', 'Configuración del mazo guardada');

        if ($errors) {
            Flux::modal('schema-errors')->show();
        }
    }


    public function save(): void
    {
        try {
            $this->normalizeSchema();
            $this->validateSchema();

            $this->mazo->schema = $this->schema;
            $this->mazo->save();

            $this->dispatch('notify', 'Configuración del mazo guardada');

        } catch (ValidationException $e) {

            // Inyectar errores en Livewire
            $this->setErrorBag($e->validator->errors());

            // 🔥 ABRIR MODAL FLUX CORRECTAMENTE
            $this->modal('schema-errors')->show();
        }
    }


    public function saveOld(): void
    {
        try {
            // 1️⃣ Normalizar
            $this->normalizeSchema();

            // 2️⃣ Validar
            $this->validateSchema();

            // 3️⃣ Guardar
            $this->mazo->schema = $this->schema;
            $this->mazo->save();

            $this->dispatch('notify', 'Configuración del mazo guardada');
        } catch (ValidationException $e) {

            // 🔥 ESTA LÍNEA ES LA CLAVE
            $this->setErrorBag($e->validator->errors());

            // Abrir modal explícitamente
            $this->dispatch('open-modal', name: 'schema-errors');
        }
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
        <flux:heading size="xl" level="1">Template</flux:heading>
        <flux:button 
            href="{{ route('mazos.show', [$mazo->proyecto->user->username, $mazo->proyecto->slug, $mazo->slug]) }}"
             size="sm" class="ms-4">View deck</flux:button>
        <flux:spacer />
        <flux:button  size="sm" variant="primary"
            wire:click="save"
        >
            Guardar diseño
        </flux:button>
    </div>
    <flux:separator variant="subtle" class="mb-6" />

</section>


<section class="space-y-6 lg:px-8">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">  

        {{-- columna 1 --}}
        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-900">
            <x-deckTemplate.addFields
                :schema="$schema"
                :selectedFieldKey="$selectedFieldKey"
            />
        </div>{{-- columna 1 --}}

        {{-- columna 2-3 --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <x-deckTemplate.previewDeck 
                :schema="$schema"
                :selectedFieldKey="$selectedFieldKey"
            />
        </div>{{-- columna 2-3 --}}  

        {{--columna 4 --}}
        <div class="rounded-lg border border-zinc-200 bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-900">
            <x-deckTemplate.propertiesFields
                :schema="$schema"
                :selectedFieldKey="$selectedFieldKey"
            />
        </div>{{--columna 4 --}}
        
    </div>{{--grid --}}

</section>


<flux:modal name="schema-errors">
        <flux:heading size="sm">
            Errores en la configuración del mazo
        </flux:heading>

        <flux:text class="mt-2">
            <ul class="space-y-2 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </flux:text>
</flux:modal>

</div>
