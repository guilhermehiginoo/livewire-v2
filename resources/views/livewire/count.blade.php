<div>
    <h1>Livewire count component</h1>
    <div>
        <x-text-input wire:model.live="name" />
        {{ $name }}
    </div>

    <div>
        <x-primary-button wire:click="toggle">Toggle Case</x-primary-button>
    </div>
</div>
