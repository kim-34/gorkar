<?php

namespace App\Livewire\Master;

use App\Models\Modeldatagor;
use App\Models\Modeldataklub;

use App\Models\Modeldataolahraga;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Dataklub extends Component
{
    use WithPagination, WithFileUploads;
    #[Locked]
    public ?string $kode = null;
    #[Locked]
    public ?string $foto_lama = null;
    public $foto = null;
    public int $formkey = 0;

    public ?string $kode_gor = null;
    public ?string $kode_olahraga = null;
    public ?string $nama = '';
    public ?string $tingkat = '';
    public ?string $jadwal = '';
    public ?string $deskripsi = '';
    public int $iuran_bulanan = 0;
    public int $kuota = 0;

    public ?string $pilkodeolahraga = null;
    public ?string $pilkodegor = null;

    public ?string $voiddata = null;
    public ?string $validasidata = null;
    public $search = '';
    public ?string $kodeolahraga = null;
    public ?Modeldataklub $detail = null;

    public function resetForm(): void
    {
        $this->reset([
            'kode_gor',
            'kode_olahraga',
            'nama',
            'foto',
            'tingkat',
            'jadwal',
            'deskripsi',
            'iuran_bulanan',
            'kuota',
            'foto_lama'
        ]);
        $this->pilkodeolahraga = null;
        $this->pilkodegor = null;
        $this->resetValidation();
        $this->formkey++;
    }
    public function rules(): array
    {
        return [
            'pilkodegor' => ['required', 'string'],
            'pilkodeolahraga' => ['required', 'string'],
            'nama' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'tingkat' => ['nullable', 'string'],
            'jadwal' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'iuran_bulanan' => ['nullable', 'integer', 'min:0'],
            'kuota' => ['nullable', 'integer', 'min:0'],
            'foto_lama' => ['nullable', 'image', 'max:2048'],
        ];
    }
    public function refreshdata(): void
    {
        $this->resetPage();
    }
    public function viewmodaladd(): void
    {
        $this->resetForm();
        $this->dispatch('show-klub-modal');
    }
    public function validasimodal(string $kode): void
    {
        $this->reset('voiddata');
        $this->validasidata = $kode;
        $this->dispatch('show-status-modal');
    }
    public function voidmodal(string $kode): void
    {
        $this->reset('validasidata');
        $this->voiddata = $kode;
        $this->dispatch('show-status-modal');
    }
    public function prosesvalidasi(): void
    {
        $data = Modeldataklub::where('kode', $this->validasidata);
        $data->update(['validasi' => true]);
        $this->reset('validasidata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di validasi');
    }
    public function prosesvoid(): void
    {
        $data = Modeldataklub::where('kode', $this->voiddata);
        $data->update(['void' => true]);
        $this->reset('voiddata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di void');
    }

    public function updatedPhoto(): void
    {
        $this->validateOnly('foto');
    }
    public function updatingSearch(): void
    {
        $this->resetPage();
    }
    public function save(): void
    {
        $validated = $this->validate();
        $data = [
            'kode_gor' => $validated['pilkodegor'],
            'kode_olahraga' => $validated['pilkodeolahraga'],
            'nama' => $validated['nama'],
            'foto' => $validated['foto'],
            'tingkat' => $validated['tingkat'],
            'jadwal' => $validated['jadwal'],
            'deskripsi' => $validated['deskripsi'],
            'iuran_bulanan' => $validated['iuran_bulanan'],
            'kuota' => $validated['kuota'],
        ];
        unset($data['foto']);
        if ($this->foto) {
            $data['foto'] = $this->foto->store('klub', 'public');
        }
        if ($this->kode) {
            $update = Modeldataklub::where('kode', $this->kode);
            if ($this->foto && $this->foto_lama) {
                Storage::disk('public')->delete($this->foto_lama);
            }
            $update->update($data);
        } else {
            $data['kode'] = 'KLB-' . strtoupper(Str::random(6));
            Modeldataklub::create($data);
        }
        $this->dispatch('hide-klub-modal');
        $this->resetForm();
        session()->flash('success', 'Data Berhasil Disimpan');
    }

    public function edit(String $kode): void
    {
        $data = Modeldataklub::where('kode', $kode)->firstOrFail();
        $this->pilkodegor = $data->kode_gor;
        $this->pilkodeolahraga = $data->kode_olahraga;
        $this->nama = $data->nama;
        $this->foto_lama = $data->foto;
        $this->tingkat = $data->tingkat;
        $this->jadwal = $data->jadwal;
        $this->deskripsi = $data->deskripsi;
        $this->iuran_bulanan = $data->iuran_bulanan;
        $this->kuota = $data->kuota;
        $this->dispatch('show-klub-modal');
    }

    public function detaildata(string $kode): void
    {
        $this->detail = Modeldataklub::where('kode', $kode)->firstOrFail();
        $this->dispatch('show-detail-modal');
    }
    public function render()
    {
        $dataklub = Modeldataklub::with(['gor', 'olahraga'])
            ->where(function ($q) {
                $q->where('void', 'false')
                    ->orWhere('void', null);
            })

            ->when(filled($this->kode_gor), function ($q) {
                $q->where('kode_gor', $this->kode_gor);
            })

            ->when(filled($this->search), function ($q) {
                $q->where(function ($qq) {
                    $qq->where('kode_olahraga', 'like', '%' . $this->search . '%')
                        ->orWhere('nama', 'like', '%' . $this->search . '%')
                        ->orWhere('tingkat', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);
        return view('livewire.master.dataklub', [
            'dataklub' => $dataklub,
            'datalapangan' => Modeldataolahraga::where('aktif', true)
                ->get(),
            'datagor' => Modeldatagor::where('aktif', true)
                ->get()
        ]);
    }
}
