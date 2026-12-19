<?php

namespace App\Livewire\Master;

use App\Models\Modeldatabarang;
use App\Models\Modeldatagor;
use App\Models\Modeldataolahraga;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Databarang extends Component
{
    use WithPagination;
    #[Locked]
    public ?string $kode = null;

    public int $formkey = 0;

    public ?string $kode_gor = null;
    public ?string $kode_olahraga = null;
    public ?string $nama = null;
    public ?string $satuan = null;
    public ?string $harga_sewa = null;
    public ?string $harga_beli = null;
    public ?string $stok = null;
    public ?string $punya_varian = null;
    public $aktif = false;

    public ?string $pilkodeolahraga = null;
    public ?string $pilkodegor = null;

    public ?string $voiddata = null;
    public ?string $validasidata = null;

    public $search = '';
    public ?string $kodeolahraga = null;

    public function resetForm(): void
    {
        $this->reset([
            'kode_gor',
            'kode_olahraga',
            'nama',
            'satuan',
            'harga_sewa',
            'harga_beli',
            'stok',
            'punya_varian',
        ]);
        $this->pilkodeolahraga = null;
        $this->pilkodegor = null;
        $this->resetValidation();
        $this->formkey++;
    }

    protected function rules(): array
    {
        return [
            'pilkodegor'      => ['required', 'string', 'max:30'],
            'pilkodeolahraga' => ['required', 'string', 'max:30'],
            'nama' => ['required', 'string', 'max:255'],
            'harga_sewa' => ['nullable', 'integer', 'min:0'],
            'harga_beli' => ['nullable', 'integer', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'punya_varian' => ['nullable', 'boolean'],
            'satuan' => ['nullable', 'string', 'max:255'],
        ];
    }
    public function viewmodaladd(): void
    {
        $this->resetForm();
        $this->dispatch('show-barang-modal');
    }

    public function save(): void
    {
        $validate = $this->validate();
        $data = [
            'kode_gor' => $validate['pilkodegor'],
            'kode_olahraga'  => $validate['pilkodeolahraga'],
            'nama'           => $validate['nama'],
            'harga_sewa'           => $validate['harga_sewa'] ?? null,
            'harga_beli'           => $validate['harga_beli'] ?? null,
            'stok' => $validate['stok'] ?? null,
            'punya_varian' => (bool)$validate['punya_varian'] ?? false,
            'satuan' => $validate['satuan']
        ];
        if ($this->kode) {
            Modeldatabarang::where('kode', $this->kode)->update($data);
        } else {
            $data['kode'] = 'BRG-' . strtoupper(Str::random(6));
            Modeldatabarang::create($data);
        }
        $this->dispatch('hide-barang-modal');
        $this->resetForm();
        session()->flash('success', 'Data Berhasil Disimpan');
    }
    public function edit(string $kode): void
    {
        $data = Modeldatabarang::where('kode', $kode)->firstOrFail();
        $this->kode = $kode;
        $this->pilkodegor      = $data->kode_gor;
        $this->pilkodeolahraga = $data->kode_olahraga;
        $this->nama = $data->nama;
        $this->harga_sewa = $data->harga_sewa ?? 0;
        $this->harga_beli = $data->harga_beli ?? 0;
        $this->stok = $data->stok ?? 0;
        $this->punya_varian = $data->punya_varian;
        $this->satuan = $data->satuan;
        $this->dispatch('show-barang-modal');
    }
    public function detaildata($kode): void
    {
        $data = Modeldatabarang::where('kode', $kode)->firstOrFail();
        $this->kode = $kode;
        $this->pilkodegor      = $data->gor->nama ?? '-';
        $this->pilkodeolahraga = $data->olahraga->nama ?? '-';
        $this->nama = $data->nama;
        $this->harga_sewa = $data->harga_sewa;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;
        $this->punya_varian = $data->punya_varian;
        $this->satuan = $data->satuan;
        $this->dispatch('show-detail-modal');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }
    public function refreshdata(): void
    {
        $this->resetPage();
    }

    public function validasimodal($kode): void
    {
        $this->reset('voiddata');
        $this->validasidata = $kode;
        $this->dispatch('show-status-modal');
    }
    public function voidmodal($kode): void
    {
        $this->reset('validasidata');
        $this->voiddata = $kode;
        $this->dispatch('show-status-modal');
    }
    public function prosesvalidasi(): void
    {
        $data = Modeldatabarang::where('kode', $this->validasidata);
        $data->update(['validasi' => true]);
        $this->reset('validasidata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di validasi');
    }
    public function prosesvoid(): void
    {
        $data = Modeldatabarang::where('kode', $this->voiddata);
        $data->update(['void' => true]);
        $this->reset('voiddata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di void');
    }
    public function render()
    {
        $databarang = Modeldatabarang::with(['gor', 'olahraga'])
            ->where('void', 'false')
            ->when(filled($this->kodeolahraga), function ($q,) {
                $q->where('kode_olahraga', $this->kodeolahraga);
            })
            ->when($this->search, function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('kode', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);
        return view('livewire.master.databarang', [
            'databarang' => $databarang,
            'datalapangan' => Modeldataolahraga::where('aktif', true)->get(),
            'datagor' => Modeldatagor::where('aktif', true)->get(),
        ])->layout('layouts.app');
    }
}
