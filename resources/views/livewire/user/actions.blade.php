<div class="text-center">
    <flux:button icon="pencil-square" wire:click="edit({{ $row->id }})" size="xs" class="mr-1" />
    <flux:button icon="trash" wire:click="delete({{ $row->id }})" wire:confirm="Are you sure?" size="xs"
        variant="danger" />
</div>
