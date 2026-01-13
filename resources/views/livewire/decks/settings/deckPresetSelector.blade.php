<?php

use Livewire\Volt\Component;

new class extends Component
{
    public const DPI = 300;

    /* =========================
     |  Estado mínimo real
     * ========================= */

    public ?string $preset = null;   // preset key o 'custom'
    public int $cardWidth;            // px (fuente de verdad)
    public int $cardHeight;           // px (fuente de verdad)

    /* =========================
     |  Proyección UI (mm)
     * ========================= */

    public float $cardWidthMm = 0;
    public float $cardHeightMm = 0;

    /* =========================
     |  Lifecycle
     * ========================= */

    public function mount(?string $preset = null): void
    {
        $this->preset = $preset ?? array_key_first($this->presets());

        if ($this->preset === 'custom') {
            $this->setCustomDefaults();
        } else {
            $this->applyPreset($this->preset);
        }
    }

    /* =========================
     |  Presets
     * ========================= */

    public function presets(): array
    {
        return config('deckPresets', []);
    }

    public function updatedPreset(string $value): void
    {
        if ($value === 'custom') {
            $this->setCustomDefaults();
            return;
        }

        $this->applyPreset($value);
    }

    protected function applyPreset(string $key): void
    {
        $preset = $this->presets()[$key] ?? null;

        if (! isset($preset['width'], $preset['height'])) {
            return;
        }

        $this->cardWidth  = (int) $preset['width'];
        $this->cardHeight = (int) $preset['height'];
        $this->preset = $key;

        $this->syncMmFromPx();
    }

    protected function setCustomDefaults(): void
    {
        // fallback seguro
        $this->cardWidth  = 744;
        $this->cardHeight = 1039;
        $this->preset = 'custom';

        $this->syncMmFromPx();
    }

    /* =========================
     |  MM → PX (custom)
     * ========================= */

    public function updatedCardWidthMm(float $value): void
    {
        if ($this->preset !== 'custom') {
            return;
        }

        $this->cardWidth = $this->mmToPx($value);
        $this->preset = $this->detectPreset();
        $this->syncMmFromPx();
    }

    public function updatedCardHeightMm(float $value): void
    {
        if ($this->preset !== 'custom') {
            return;
        }

        $this->cardHeight = $this->mmToPx($value);
        $this->preset = $this->detectPreset();
        $this->syncMmFromPx();
    }

    /* =========================
     |  Orientation (acción)
     * ========================= */

    public function setOrientation(string $value): void
    {
        if ($this->getOrientationProperty() === $value) {
            return;
        }

        [$this->cardWidth, $this->cardHeight] =
            [$this->cardHeight, $this->cardWidth];

        $this->preset = $this->detectPreset();
        $this->syncMmFromPx();
    }


    /* =========================
     |  Derivados (computed)
     * ========================= */

    public function getOrientationProperty(): string
    {
        return $this->cardHeight >= $this->cardWidth
            ? 'vertical'
            : 'horizontal';
    }

    public function getIsCustomProperty(): bool
    {
        return $this->preset === 'custom';
    }

    /* =========================
     |  Helpers
     * ========================= */

    protected function syncMmFromPx(): void
    {
        $this->cardWidthMm  = $this->pxToMm($this->cardWidth);
        $this->cardHeightMm = $this->pxToMm($this->cardHeight);
    }

    protected function detectPreset(): string
    {
        foreach ($this->presets() as $key => $preset) {
            if (
                $preset['width'] === $this->cardWidth &&
                $preset['height'] === $this->cardHeight
            ) {
                return $key;
            }

            if (
                $preset['width'] === $this->cardHeight &&
                $preset['height'] === $this->cardWidth
            ) {
                return $key;
            }
        }

        return 'custom';
    }

    public function pxToMm(int $px): float
    {
        return round($px * 25.4 / self::DPI);
    }

    public function mmToPx(float $mm): int
    {
        return (int) round($mm * self::DPI / 25.4);
    }
};



?>



<div class="space-y-6">

    <flux:field>
        <flux:label badge="required">Deck format</flux:label>

        <flux:select wire:model.change="preset" name="preset" required>
            @foreach ($this->presets() as $key => $preset)
                <option value="{{ $key }}">
                    {{ $preset['label'] }}
                </option>
            @endforeach
        </flux:select>
    </flux:field>

    <div class="grid grid-cols-2 gap-2 text-xs">
        <flux:field>
            <flux:label>Width (mm)</flux:label>
            <flux:input
                type="number"
                wire:model.change="cardWidthMm"
                :disabled="!$this->isCustom"
            />
            <input type="hidden" name="cardWidth" value="{{ $cardWidth }}">
        </flux:field>

        <flux:field>
            <flux:label>Height (mm)</flux:label>
            <flux:input
                type="number"
                wire:model.change="cardHeightMm"
                :disabled="!$this->isCustom"
            />
            <input type="hidden" name="cardHeight" value="{{ $cardHeight }}">
        </flux:field>
    </div>

    <flux:field>
        <flux:label>Orientation</flux:label>

        <div class="grid grid-cols-2 gap-2 p-1 rounded-lg bg-zinc-200">
            <flux:button
                size="sm"
                type="button"
                :variant="$this->orientation === 'vertical' ? null : 'subtle'"
                wire:click="setOrientation('vertical')"
            >
                Vertical
            </flux:button>

            <flux:button
                size="sm"
                type="button"
                :variant="$this->orientation === 'horizontal' ? null : 'subtle'"
                wire:click="setOrientation('horizontal')"
            >
                Horizontal
            </flux:button>
        </div>
    </flux:field>

</div>

