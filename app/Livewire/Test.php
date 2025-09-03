<?php

namespace App\Livewire;

use Livewire\Component;

class Test extends Component
{
    public $slot;
    public $isDarkMode = false;

    public function toggleDarkMode()
    {
        dd("Hello World from Test");
        $this->isDarkMode = !$this->isDarkMode;
    }

    public function render()
    {
        return view('livewire.test');
    }
}
