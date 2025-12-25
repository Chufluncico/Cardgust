<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name],
    ]"
    :proyecto="$proyecto"
>

<section class="space-y-6 lg:px-8">
    
    @if ($owner->id === $proyecto->user_id)
    @php
        $icon = "folder";
        $iconVariant = "outline";
        $iconClass = "size-10 stroke-[var(--color-accent-content)] mt-1";
    @endphp
    @else
    @php
        $icon = "folder-git-2";
        $iconVariant = "outline";
        $iconClass = "size-10 stroke-[var(--color-accent-content)]";
    @endphp
    @endif
    
    {{-- Cabecera --}}
    <header class="space-y-1 flex place-items-center">
        <flux:icon name="{{ $icon }}" variant="{{ $iconVariant }}" class="{{ $iconClass }}"/>
        <span class="ms-2">
            <flux:heading size="xl" level="1">{{ $proyecto->name }}</flux:heading>
            <flux:text class="-mt-2">{{ $owner->username }}</flux:text>
        </span>
    </header>

    <flux:separator />

    {{-- Acciones --}}
    <div class="flex gap-4 pt-4">
        @can('update', $proyecto)
            <flux:input disabled as="button" href="https://google.com" size="sm" placeholder="Search..." icon="magnifying-glass" class="w-xs" />
            <flux:dropdown>
                <flux:tooltip content="Create new..." position="bottom">
                    <flux:button icon:trailing="chevron-down" size="sm" variant="primary" class="px-1! ms-2"><flux:icon name="plus" class="size-5"/>
                    </flux:button>
                </flux:tooltip>
                <flux:menu>
                    <flux:menu.item icon="plus">New deck</flux:menu.item>
                    <flux:menu.item icon="plus">New glosary</flux:menu.item>
                    <flux:menu.item icon="plus">New gallery</flux:menu.item>
                </flux:menu>
            </flux:dropdown>
        @endcan
    </div>

    <div class="flex items-start max-md:flex-col gap-4">

        {{-- Contenido futuro --}}
        <div class="w-full">
            
            <div class="overflow-x-auto rounded-lg border border-gray-300">
                <table class="min-w-full table-auto divide-y-1">
                    <thead class="ltr:text-left rtl:text-right text-zinc-800 bg-zinc-50 text-sm">
                      <tr class="">
                        <th class="px-4 py-3 whitespace-nowrap">Element</th>
                        <th class="px-4 py-3 whitespace-nowrap text-right">Created at</th>
                      </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                      <tr class="">
                        <td class="px-4 py-2 whitespace-nowrap">Nandor the Relentless</td>
                        <td class="px-4 py-2 whitespace-nowrap text-right text-sm text-zinc-500">04/06/1262</td>
                      </tr>

                      <tr class="">
                        <td class="px-4 py-2 whitespace-nowrap">Nandor the Relentless</td>
                        <td class="px-4 py-2 whitespace-nowrap text-right text-sm text-zinc-500">04/06/1262</td>
                      </tr>
                    </tbody>
                </table>
            </div>

        </div>
        


        <div class="me-10 w-full pb-4 md:w-sm">
            {{-- Descripción --}}
            @if ($proyecto->description)
                <div class="prose max-w-none">
                    {{ $proyecto->description }}
                </div>
            @endif
            <flux:navlist>
                <flux:navlist.item :href="route('profile.edit')" wire:navigate>{{ __('Profile') }}</flux:navlist.item>
                <flux:navlist.item :href="route('user-password.edit')" wire:navigate>{{ __('Password') }}</flux:navlist.item>
                @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                    <flux:navlist.item :href="route('two-factor.show')" wire:navigate>{{ __('Two-Factor Auth') }}</flux:navlist.item>
                @endif
                <flux:navlist.item :href="route('appearance.edit')" wire:navigate>{{ __('Appearance') }}</flux:navlist.item>
            </flux:navlist>
        </div>



    </div>
</section>

</x-layouts.wide>
