<?php

use App\Models\Proyecto;
use App\Models\User;
use App\Models\Mazo;
//use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\Session;
//use Illuminate\Validation\Rule;
use Livewire\Volt\Component;


new class extends Component {
    
    public Proyecto $proyecto;
    public User $user;
    public Mazo $mazo;

    public int $cardWidth;
    public int $cardHeight;
    public float $cardWidthMm;
    public float $cardHeightMm;
    public const DPI = 300;
    public string $orientation = 'vertical'; // vertical | horizontal
    public string $background = '#ffffff';


    public string $preset = 'poker';

    public array $presets = [
        'poker' => [
            'label' => 'Poker (63 × 88 mm)',
            'width' => 744,
            'height' => 1039,
        ],
        'bridge' => [
            'label' => 'Bridge (57 × 89 mm)',
            'width' => 673,
            'height' => 1051,
        ],
        'tarot' => [
            'label' => 'Tarot (70 × 120 mm)',
            'width' => 827,
            'height' => 1417,
        ],
        'mini' => [
            'label' => 'Mini (44 × 67 mm)',
            'width' => 520,
            'height' => 791,
        ],
        'square' => [
            'label' => 'Square (70 × 70 mm)',
            'width' => 827,
            'height' => 827,
        ],
        'custom' => [
            'label' => 'Custom',
            'width' => null,
            'height' => null,
        ],
    ];



    /**
     * Mount (se ejecuta al cargar la página)
     */
    public function mount(User $user, Proyecto $proyecto, Mazo $mazo): void
    {
        if ($proyecto->user_id !== $user->id || $mazo->project_id !== $proyecto->id) {
            abort(404);
        }
    
        // Policy
        $this->authorize('update', $mazo);

        $this->user = $user;
        $this->proyecto = $proyecto;
        $this->mazo = $mazo;

        $this->preset = 'custom';

        $this->cardWidth  = $this->mazo->schema['canvas']['width']  ?? 744;
        $this->cardHeight = $this->mazo->schema['canvas']['height'] ?? 1039;
        $this->cardWidthMm  = $this->pxToMm($this->cardWidth);
        $this->cardHeightMm = $this->pxToMm($this->cardHeight);

        $this->preset = $this->detectPreset(); 
        $this->orientation = $this->detectOrientation();

        $this->background = $mazo->schema['canvas']['background'] ?? '#ffffff';
    }


    public function applyPreset(string $preset): void
    {
        if (!isset($this->presets[$preset])) {
            return;
        }

        $this->cardWidth  = $this->presets[$preset]['width'];
        $this->cardHeight = $this->presets[$preset]['height'];
    }


    public function updatedPreset(string $value): void
    {
        if ($value === 'custom') {
            return;
        }

        if (!isset($this->presets[$value])) {
            return;
        }

        $this->cardWidth  = $this->presets[$value]['width'];
        $this->cardHeight = $this->presets[$value]['height'];
        $this->cardWidthMm  = $this->pxToMm($this->cardWidth);
        $this->cardHeightMm = $this->pxToMm($this->cardHeight);

        $this->orientation = $this->detectOrientation();
    }


    private function detectPreset(): string
    {
        foreach ($this->presets as $key => $preset) {
            if ($key === 'custom') {
                continue;
            }

            // Coincidencia directa (vertical)
            if (
                $preset['width'] === $this->cardWidth &&
                $preset['height'] === $this->cardHeight
            ) {
                return $key;
            }

            // Coincidencia invertida (horizontal)
            if (
                $preset['width'] === $this->cardHeight &&
                $preset['height'] === $this->cardWidth
            ) {
                return $key;
            }
        }

        return 'custom';
    }


    public function updatedCardWidth(): void
    {
        $this->preset = $this->detectPreset();
    }

    public function updatedCardHeight(): void
    {
        $this->preset = $this->detectPreset();
    }


    public function updatedCardWidthMm($value): void
    {
        $this->cardWidth = $this->mmToPx((float) $value);
        $this->preset = $this->detectPreset();
    }

    public function updatedCardHeightMm($value): void
    {
        $this->cardHeight = $this->mmToPx((float) $value);
        $this->preset = $this->detectPreset();
    }



    protected function pxToMm(int $px): float
    {
        //return round($px * 25.4 / self::DPI, 2);
        return (int) round($px * 25.4 / self::DPI);
    }

    protected function mmToPx(float $mm): int
    {
        return (int) round($mm * self::DPI / 25.4);
    }


    private function detectOrientation(): string
    {
        return $this->cardHeight >= $this->cardWidth
            ? 'vertical'
            : 'horizontal';
    }


    public function setOrientation(string $value): void
    {
        if (!in_array($value, ['vertical', 'horizontal'], true)) {
            return;
        }

        if ($this->orientation === $value) {
            return;
        }

        // Intercambiar dimensiones
        [$this->cardWidth, $this->cardHeight] = [$this->cardHeight, $this->cardWidth];
        [$this->cardWidthMm, $this->cardHeightMm] = [$this->cardHeightMm, $this->cardWidthMm];

        $this->preset = $this->detectPreset();
        $this->orientation = $value;
    }




    public function update(): void
    {
        $this->validate([
            'cardWidth'  => 'required|integer|min:10|max:10000',
            'cardHeight' => 'required|integer|min:10|max:10000',
        ]);

        $this->validate([
            'background' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $schema = $this->mazo->schema ?? [];

        $schema['canvas']['width']  = $this->cardWidth;
        $schema['canvas']['height'] = $this->cardHeight;
        $schema['canvas']['background'] = $this->background;

        $this->mazo->update([
            'schema' => $schema,
        ]);

        //$this->dispatch('notify', __('Deck format updated.'));
        $this->dispatch('deck-format-updated');
    }




};
?>



<section class="max-w-3xl m-auto flex flex-col ggap-6 space-y-6">

    @include('partials.deck-settings-heading')

    <x-settings.deckLayout
        :heading="__('Deck format')"
        :subheading="__('Modify format of cards deck')">

        <form wire:submit="update" class="space-y-6 w-full space-y-6">

            <flux:field>
                <flux:label>Card size preset</flux:label>

                <flux:select
                    wire:model.change="preset"
                >
                    @foreach ($presets as $key => $presetData)
                        <flux:select.option value="{{ $key }}">
                            {{ $presetData['label'] }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:field>

            <div class="grid grid-cols-2 gap-2 text-xs">
                <flux:field>
                    <flux:label>Width (px)</flux:label>
                    <flux:input
                        type="number"
                        min="1"
                        wire:model.defer="cardWidthMm"
                        :disabled="$preset !== 'custom'"
                    />
                </flux:field>

                <flux:field>
                    <flux:label>Height (px)</flux:label>
                    <flux:input
                        type="number"
                        min="1"
                        wire:model.defer="cardHeightMm"
                        :disabled="$preset !== 'custom'"
                    />
                </flux:field>
            </div>


            <flux:field>
                <flux:label>Orientation</flux:label>

                <div class="grid grid-cols-2 gap-2 p-1 rounded-lg bg-zinc-200">
                    <flux:button
                        size="sm"
                        :variant="$this->orientation === 'vertical' ? null : 'subtle'"
                        type="button"
                        wire:click="setOrientation('vertical')"
                    >
                        Vertical
                    </flux:button>

                    <flux:button
                        size="sm"
                        :variant="$this->orientation === 'horizontal' ? null : 'subtle'"
                        type="button"
                        wire:click="setOrientation('horizontal')"
                    >
                        Horizontal
                    </flux:button>
                </div>
            </flux:field>

            <flux:field>
                <flux:label>Background color</flux:label>
                <flux:input type="color" wire:model="background" />
                <span class="text-xs text-zinc-500">
                    {{ strtoupper($background) }}
                </span>
            </flux:field>


            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button size="sm" variant="primary" type="submit" class="w-full font-medium!" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

                <x-action-message class="me-3" on="deck-format-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

    </x-settings.deckLayout>

</section>
