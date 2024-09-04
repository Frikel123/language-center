<?php

namespace App\Livewire;

use Livewire\Component;

class Search extends Component
{
    public $route;
    public $data;
    public function render()
    {
        return view('livewire.search');
    }
}
