<?php

namespace App\Livewire\Master;

use Livewire\Attributes\Locked;
use Livewire\Component;

class Databarang extends Component
{
    #[Locked]
    public ?string $kode = null;
    
    public function render()
    {
        return view('livewire.master.databarang');
    }
}
