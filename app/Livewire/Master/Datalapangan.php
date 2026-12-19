<?php

namespace App\Livewire\Master;

use App\Models\Modeldatagor;
use App\Models\Modeldatalapangan;
use App\Models\Modeldataolahraga;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Datalapangan extends Component

{
    use WithPagination;
    #[Locked]
    public ?string $kode = null;

    public int $formKey = 0;

    public ?string $kode_gor = null;
    public ?string $kode_olahraga = null;
    public ?string $nama = null;
    public ?string $jenis_lapangan = null;
    public ?string $kapasitas = null;
    public ?int $harga_per_jam = null;
    public  $jam_buka = '06:00';
    public  $jam_tutup = '23:00';
    public $aktif = false;

    public ?string $voiddata = null;
    public ?string $validasidata = null;

    public $search = '';
    public ?string $kodeolahraga = null;
    public ?string $kodegor = null;
    public ?string $pilkodeolahraga = null;
    public ?string $pilkodegor = null;

    private function resetForm(): void
    {
        $this->reset([
            'kode',
            'kode_gor',
            'kode_olahraga',
            'nama',
            'jenis_lapangan',
            'kapasitas',
            'harga_per_jam',
            'aktif',
        ]);

        $this->jam_buka = '06:00';
        $this->jam_tutup = '23:00';
        $this->pilkodeolahraga = null;
        $this->pilkodegor = null;
        $this->resetValidation();
        $this->formKey++;
    }
    protected function rules(): array
    {
        return [
            // Hapus 'kode' dari required saat create
            'pilkodegor'      => ['required', 'string', 'max:30'],
            'pilkodeolahraga' => ['required', 'string', 'max:30'],
            'nama'            => ['required', 'string', 'max:255'],
            // Ubah ke nullable jika memang belum ada inputnya di form
            'jenis_lapangan'  => ['nullable', 'string', 'max:100'],
            'kapasitas'       => ['nullable', 'string', 'max:50'],
            'harga_per_jam'   => ['required', 'numeric', 'min:0'],
            'jam_buka'        => ['required', 'date_format:H:i'],
            'jam_tutup'       => ['required', 'date_format:H:i'],
            'aktif'           => ['nullable', 'boolean'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }


    public function viewmodal(): void
    {
        $this->resetForm();
        $this->dispatch('show-lap-modal');
    }

    //save
    public function save(): void
    {
        $validated = $this->validate();

        // Petakan ke nama kolom database
        $data = [
            'kode_gor'       => $validated['pilkodegor'],
            'kode_olahraga'  => $validated['pilkodeolahraga'],
            'nama'           => $validated['nama'],
            'jenis_lapangan' => $validated['jenis_lapangan'] ?? null,
            'kapasitas'      => $validated['kapasitas'] ?? null,
            'harga_per_jam'  => $validated['harga_per_jam'],
            'jam_buka'       => $validated['jam_buka'],
            'jam_tutup'      => $validated['jam_tutup'],
            'aktif'          => (bool) $validated['aktif'],
        ];

        if ($this->kode) {
            Modeldatalapangan::where('kode', $this->kode)->update($data);
        } else {
            $data['kode'] = 'LAP-' . strtoupper(Str::random(6));
            Modeldatalapangan::create($data);
        }

        $this->dispatch('hide-lap-modal');
        $this->resetForm();
        session()->flash('success', 'Data Berhasil disimpan');
    }

    public function edit(String $kode): void
    {
        $data = Modeldatalapangan::where('kode', $kode)->firstOrFail();

        $this->kode = $kode;
        // $this->kode_olahraga = $data->kode_olahraga;
        $this->pilkodegor      = $data->kode_gor;
        $this->pilkodeolahraga = $data->kode_olahraga;
        $this->nama = $data->nama;
        // $this->jenis_lapangan = $data->jenis_lapangan;
        // $this->kapasitas = $data->kapasitas;
        $this->harga_per_jam = $data->harga_per_jam;
        $this->jam_buka        = $data->jam_buka ? substr($data->jam_buka, 0, 5) : null;
        $this->jam_tutup       = $data->jam_tutup ? substr($data->jam_tutup, 0, 5) : null;
        $this->aktif = $data->aktif;
        $this->dispatch('show-lap-modal');
    }

    public function detaildata(string $kode): void
    {
        $data = Modeldatalapangan::where('kode', $kode)->firstOrFail();
        $this->kode = $kode;
        // $this->kode_olahraga = $data->kode_olahraga;
        $this->pilkodegor      = $data->kode_gor;
        $this->pilkodeolahraga = $data->kode_olahraga;
        $this->nama = $data->nama;
        // $this->jenis_lapangan = $data->jenis_lapangan;
        // $this->kapasitas = $data->kapasitas;
        $this->harga_per_jam = $data->harga_per_jam;
        $this->jam_buka        = $data->jam_buka ? substr($data->jam_buka, 0, 5) : null;
        $this->jam_tutup       = $data->jam_tutup ? substr($data->jam_tutup, 0, 5) : null;
        $this->aktif = $data->aktif;
        $this->dispatch('show-detail-modal');
    }

    //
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
        $data = Modeldatalapangan::where('kode', $this->validasidata);
        $data->update(['validasi' => true]);
        $this->reset('validasidata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di validasi');
    }
    public function prosesvoid(): void
    {
        $data = Modeldatalapangan::where('kode', $this->voiddata);
        $data->update(['void' => true]);
        $this->reset('voiddata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di void');
    }

    //searchdata
    public function updatedSearch()
    {
        $this->resetPage();
    }

    //refresh
    public function refreshdata(): void
    {
        $this->resetPage();
    }
    public function updateLapangan()
    {
        $this->resetPage();
    }
    public function render()
    {
        $datalap = Modeldatalapangan::with(['gor', 'olahraga'])
            ->where('void', false)
            ->when(filled($this->kodeolahraga), function ($q) {
                $q->where('kode_olahraga', $this->kodeolahraga); //menampilkan data berdasarkan filter
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('kode', 'like', '%' . $this->search . '%')
                        ->orWhere('nama', 'like', '%' . $this->search . '%')
                        ->orWhereHas('gor', function ($gor) {
                            $gor->where('nama', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('olahraga', function ($olahraga) {
                            $olahraga->where('nama', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.master.datalapangan', [
            'datalapangan' => Modeldataolahraga::where('aktif', true)->get(),
            'datagor' => Modeldatagor::where('aktif', true)->get(),
            'datalap' => $datalap
        ])->layout('layouts.app');
    }
}
