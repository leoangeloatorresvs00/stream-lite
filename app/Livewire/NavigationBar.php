<?php

namespace App\Livewire;

use Livewire\Component;

class NavigationBar extends Component
{   
    public $isDarkMode = false;

    public function toggleDarkMode()
    {
        $this->isDarkMode = !$this->isDarkMode;
    }

    public function render()
    {
        return view('livewire.navigation-bar');
    }
}
