<div class="h-full w-full flex-1">
    <flux:button icon="plus" class="mb-4" :href="route('user.create')" wire:navigate>
        Create
    </flux:button>

    @if (session('success'))
        <flux:callout icon="check" variant="success" inline x-data="{ visible: true }" x-show="visible" class="mb-4">
            <flux:callout.heading class="flex gap-2 @max-md:flex-col items-start">
                {{ session('success') }}
            </flux:callout.heading>
            <x-slot name="controls">
                <flux:button icon="x-mark" variant="ghost" x-on:click="visible = false" />
            </x-slot>
        </flux:callout>
    @endif

    <livewire:user-table />
</div>
