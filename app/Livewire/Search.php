<?php

namespace App\Livewire;

use Livewire\Component;

class Search extends Component
{
    public $search = '';

    public function searchText($value) {
        $this->search = $value;
        $this->dispatch('search', $this->search);
    }

    public function render()
    {
        return view('livewire.search');
    }
}
