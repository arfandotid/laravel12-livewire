<div class="h-full w-full flex-1">
    <flux:button icon="arrow-left" wire:navigate :href="route('user.index')" class="mb-4">
        Back
    </flux:button>

    <form wire:submit="update" class="w-full max-w-lg">
        <flux:field class="mb-4">
            <flux:label>Name</flux:label>
            <flux:input wire:model="name" type="text" />
            <flux:error name="name" />
        </flux:field>
        <flux:field class="mb-4">
            <flux:label>Email</flux:label>
            <flux:input wire:model="email" type="email" />
            <flux:error name="email" />
        </flux:field>
        <flux:field class="mb-4">
            <flux:label>Password</flux:label>
            <flux:input wire:model="password" :type="$show['password'] ? 'text' : 'password'">
                <x-slot name="iconTrailing">
                    <flux:button size="sm" variant="subtle" icon="eye" class="-mr-1"
                        wire:click="toggle('password')" />
                </x-slot>
            </flux:input>
            <flux:error name="password" />
        </flux:field>
        <flux:field class="mb-4">
            <flux:label>Confirm Password</flux:label>
            <flux:input wire:model="password_confirmation" :type="$show['password_confirmation'] ? 'text' : 'password'">
                <x-slot name="iconTrailing">
                    <flux:button size="sm" variant="subtle" icon="eye" class="-mr-1"
                        wire:click="toggle('password_confirmation')" />
                </x-slot>
            </flux:input>
            <flux:error name="password_confirmation" />
        </flux:field>
        <flux:button icon="check" type="submit" variant="primary">
            Save
        </flux:button>
    </form>
</div>
