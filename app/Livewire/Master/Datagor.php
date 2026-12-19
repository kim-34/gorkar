<?php

namespace App\Livewire\Master;

use App\Models\Modeldatagor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Datagor extends Component
{
    use WithFileUploads, WithPagination;
    #[Locked]
    public ?int $userId = null;
    public int $formKey = 0;

    #[Locked]
    public ?int $gorId = null;

    #[Locked]
    public ?string $oldPhoto = null;

    public string $kode = '';
    public string $nama = '';
    public ?string $slogan = '';
    public ?string $alamat = '';
    public ?string $jam_operasional = '';
    public ?string $whatsapp = '';
    public ?string $url = '';
    public $gambar_utama = null;

    public $voiddata = null;
    public $validasi = null;

    public $search = '';
    public $perPage = 10;

    public ?Modeldatagor $detail = null;

    //tampil modal
    public function createdata(): void
    {
        $this->resetForm();
        $this->dispatch('show-gor-modal');
    }
    private function resetForm(): void
    {
        $this->reset([
            'gorId',
            'oldPhoto',
            'kode',
            'nama',
            'slogan',
            'alamat',
            'jam_operasional',
            'whatsapp',
            'url',
            'gambar_utama',
        ]);
        $this->resetValidation();
        $this->formKey++;
    }
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    //rules
    protected function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique(Modeldatagor::class, 'kode')->ignore($this->gorId)],
            'nama' => ['required', 'string', 'max:255'],
            'slogan' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'jam_operasional' => ['nullable', 'string', 'max:100'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'url' => ['nullable', 'url', 'max:255'],
            'gambar_utama' => ['nullable', 'image', 'max:2048'], // maks. 2 MB
        ];
    }
    public function updatedPhoto(): void
    {
        $this->validateOnly('gambar_utama');
    }

    //save data
    public function save(): void
    {
        $data = $this->validate();
        unset($data['gambar_utama']);
        if ($this->gambar_utama) {
            $data['gambar_utama'] = $this->gambar_utama->store('gor', 'public');
        }
        // dd($this->gambar_utama, $data);
        if ($this->gorId) {
            $gor = Modeldatagor::findOrFail($this->gorId);
            if ($this->gambar_utama && $this->oldPhoto) {
                Storage::disk('public')->delete($this->oldPhoto);
            }
            $gor->update($data);
        } else {
            Modeldatagor::create($data);
        }
        $this->dispatch('hide-gor-modal');
        $this->resetForm();
        session()->flash('success', 'Data berhasil disimpan.');
    }

    //edit data
    public function edit(int $id): void
    {
        $gor = Modeldatagor::findOrFail($id);
        $this->gorId = $gor->id;
        $this->oldPhoto = $gor->gambar_utama;
        $this->kode = $gor->kode;
        $this->nama = $gor->nama;
        $this->slogan = $gor->slogan;
        $this->alamat = $gor->alamat;
        $this->jam_operasional = $gor->jam_operasional;
        $this->whatsapp = $gor->whatsapp;
        $this->url = $gor->url;

        $this->dispatch('show-gor-modal');
    }

    //informasi
    public function voiddatamodal($id): void
    {
        $this->reset('validasi');
        $this->voiddata = $id;

        $this->dispatch('show-status-modal');
    }
    public function validasidatamodal($id): void
    {
        $this->reset('voiddata');
        $this->validasi = $id;

        $this->dispatch('show-status-modal');
    }
    //delete data
    public function prosesdelete(): void
    {
        $gor = Modeldatagor::findOrFail($this->voiddata);

        $gor->update([
            'void' => true
        ]);

        $this->reset('voiddata');

        $this->dispatch('hide-status-modal');

        session()->flash('success', 'Data berhasil di void.');
    }
    public function prosesValidasi(): void
    {
        $gor = Modeldatagor::findOrFail($this->validasi);
        $gor->update(['validasi' => true]);
        $this->reset('validasi');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di validasi.');
    }

    public function showdata($id): void
    {
        $this->detail = Modeldatagor::findOrFail($id);
        $this->dispatch('show-detail-modal');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    //refresh
    public function refreshdata(): void
    {
        $this->resetPage();
    }
    public function updatePerPage()
    {
        if (!in_array($this->perPage, [10, 25, 50, 100], true)) {
            $this->perPage = 10;
        }
        $this->resetPage();
    }

    //view
    public function render()
    {
        $datagor = Modeldatagor::where('void', false)
            ->when($this->search, function ($query) {
                $query->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('kode', 'like', '%' . $this->search . '%');
            })
            ->latest()->paginate($this->perPage);
        return view('livewire.master.datagor', [
            'datagor' => $datagor
        ])->layout('layouts.app');
    }
}
