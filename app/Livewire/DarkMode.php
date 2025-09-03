<?php

namespace App\Livewire;

use Livewire\Component;

class DarkMode extends Component
{
    public $isDarkMode = false;

    public function toggleDarkMode()
    {
        $this->isDarkMode = !$this->isDarkMode;
        $this->dispatch('isDarkModeChanged', $this->isDarkMode);
    }

    public function render()
    {
        return view('livewire.dark-mode');
    }
}
