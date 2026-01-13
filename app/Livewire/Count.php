<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\View\View;
use App\Models\User;
use App\Livewire\Todo;

class Count extends Component
{
    public string $name = 'Guilherme';

    public function render(): View
    {
        return view('livewire.count', [
            'users' => User::all(),
        ]);
    }

    public function submit(): void 
    {
        User::factory()->create([
            'name' => $this->name,
        ]);
    }

    public function send() 
    {
        $this->dispatch('changeName', name: $this->name)->to(Todo::class);
    }

    public function toggle(string $type)
    {
        if($type === 'LOWER') {
            $this->name = (string) str($this->name)->lower();

        } else {
            $this->name = (string) str($this->name)->upper();
        }
    }   

}
