<div class="relative rrounded-xl">
    <flux:card size="lg" icon="folder-open" icon:variant="solid" class="border dark:border-zinc-700 bg-[var(--color-accent-contrast)]">
        <flux:dropdown position="bottom" align="end" class="absolute top-2 right-2 z-20">
            <flux:button size="sm" variant="subtle" icon:trailing="ellipsis-vertical" class="text-[var(--color-zinc-500)] hover:text-[var(--color-zinc-800)] dark:text-[var(--color-white)]/80 hover:dark:text-[var(--color-white)] rounded-full!"></flux:button>
            <flux:navmenu>
                <flux:navmenu.item href="#" icon="user">Account</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="building-storefront">Profile</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="credit-card">Billing</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="arrow-right-start-on-rectangle">Logout</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="trash" variant="danger">Delete</flux:navmenu.item>
            </flux:navmenu>
        </flux:dropdown>
        <a href="#" >
            <flux:heading level="2" class="text-[var(--color-zinc-500)] hover:text-[var(--color-zinc-800)] dark:text-[var(--color-white)]/80 hover:dark:text-[var(--color-white)]">Titulo del proyecto</flux:heading>
        </a>
    </flux:card>
</div>