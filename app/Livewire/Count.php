<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\View\View;

class Count extends Component
{
    public ?string $name = 'Guilherme';

    public function render(): View
    {
        return view('livewire.count');
    }

    public function toggle()
    {
        if($this->name[0] === str($this->name[0])->upper()->toString()) {
            $this->name = str($this->name)->lower();
        } else {
            $this->name = str($this->name)->upper();
        }
    }   

}
