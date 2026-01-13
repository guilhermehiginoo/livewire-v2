<div>
    <h1>Livewire count component</h1>
    <div>
        <x-text-input wire:model.live="name" />
        {{ $name }}
    </div>

    <div>
        <x-primary-button wire:click="toggle('UPPER')">UPPER</x-primary-button>
        <x-primary-button wire:click="toggle('LOWER')">LOWER</x-primary-button>
        <x-primary-button wire:click="submit">CREATE NEW USER</x-primary-button>
        <x-primary-button wire:click="send">Send name</x-primary-button>
    </div>

    @foreach($users as $user)
        <div>{{ $user->name }}</div>
    @endforeach
</div>
