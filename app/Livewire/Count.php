<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\View\View;
use App\Models\User;

class Count extends Component
{
    public ?string $name = 'Guilherme';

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

    public function toggle(string $type)
    {
        if($type === 'LOWER') {
            $this->name = str($this->name)->lower();
        } else {
            $this->name = str($this->name)->upper();
        }
    }   

}
