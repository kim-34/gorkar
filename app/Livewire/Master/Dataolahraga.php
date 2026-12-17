<?php

namespace App\Livewire\Master;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Dataolahraga extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $dataId = null;


    public $search = '';
    public $perPage = 10;
    public int $formKey = 0;


    public string $kode = '';
    public string $nama = '';
    public ?string $ikon = '';


    public string $defaultIcon = 'bi-trophy-fill';


    //reset data input
    public function resetForm(): void
    {
        $this->reset([
            'kode',
            'nama',
            'ikon',
        ]);
        $this->resetValidation();
        $this->formKey++;
    }

    //dialog modal
    public function createdata(): void
    {

        $this->resetForm();
        $this->dispatch('show-dataolahraga-modal');
    }
    

    public function updateSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.master.dataolahraga');
    }
}
