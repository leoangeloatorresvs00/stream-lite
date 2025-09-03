<?php

namespace App\Livewire;

use Livewire\Component;

class Profile extends Component
{
    public $isLogin = false;

    public function mount()
    {
       $this->dispatch('isLogin', 'hey2 from mount');
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
