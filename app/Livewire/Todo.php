<?php

namespace App\Livewire;

use Livewire\Component;

class Todo extends Component
{
    public string $name = '';

    protected $listeners = [
        'changeName' => 'handleChangeName',
    ];

    public function render()
    {
        return view('livewire.todo');
    }

    public function handleChangeName($name)
    {
        $this->name = $name;
    }
}
