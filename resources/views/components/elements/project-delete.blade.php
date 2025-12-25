<div>
	<flux:modal.trigger name="delete-profile">
		<flux:navmenu.item href="#" icon="trash" variant="danger">Delete</flux:navmenu.item>
	</flux:modal.trigger>

	<flux:modal name="delete-profile" class="min-w-[22rem]">
	    <div class="space-y-6">
	        <div>
	            <flux:heading size="lg">Delete project?</flux:heading>

	            <flux:text class="mt-2">
	                You're about to delete this project.<br>
	                This action will send this project and all its contents to the trash.
	            </flux:text>
	        </div>

	        <div class="flex gap-2">
	            <flux:spacer />

	            <form
                    method="POST"
                    action="{{ route('proyectos.destroy', [$proyecto->user->username, $proyecto->slug]) }}"
                >
                    @csrf
                    @method('DELETE')

		            <flux:modal.close>
		                <flux:button size="sm" variant="ghost">Cancel</flux:button>
		            </flux:modal.close>

		            <flux:button type="submit" size="sm" variant="danger">Delete project</flux:button>
	            </form>
	        </div>
	    </div>
	</flux:modal>
</div>