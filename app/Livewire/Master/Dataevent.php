<?php

namespace App\Livewire\Master;

use App\Models\Modeldataevent;
use App\Models\Modeldatagor;
use App\Models\Modeldataolahraga;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Dataevent extends Component
{
    use WithPagination, WithFileUploads;
    #[Locked]
    public ?string $kode = null;
    #[Locked]
    public ?string $foto_lama = null;

    public $gambar_poster = null;

    public int $formkey = 0;

    public ?string $kode_gor = null;
    public ?string $kode_olahraga = null;
    public ?string $judul = null;
    public ?string $tanggal_acara = null;
    public ?string $deskripsi = '';
    public int $total_hadiah = 0;
    public int $biaya_pendaftaran = 0;
    public  $diterbitkan = false;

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
            'foto_lama',
            'kode_olahraga',
            'judul',
            'tanggal_acara',
            'deskripsi',
            'gambar_poster',
            'total_hadiah',
            'biaya_pendaftaran',
            'diterbitkan',
        ]);
        $this->pilkodeolahraga = null;
        $this->pilkodegor = null;
        $this->tanggal_acara = now()->toDateString();
        $this->resetValidation();
        $this->formkey++;
    }
    public function rules(): array
    {
        return [
            'pilkodegor' => ['required', 'string'],
            'pilkodeolahraga' => ['required', 'string'],
            'judul' => ['required', 'string'],
            'tanggal_acara' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'gambar_poster' => ['nullable', 'image', 'max:2048'],
            'total_hadiah' => ['required', 'integer', 'min:0'],
            'biaya_pendaftaran' => ['required', 'integer', 'min:0'],
        ];
    }

    public function viewmodaladd(): void
    {
        $this->resetForm();
        $this->dispatch('show-event-modal');
    }

    public function save(): void
    {
        $validated = $this->validate();
        $data = [
            'kode_gor' => $validated['pilkodegor'],
            'kode_olahraga' => $validated['pilkodeolahraga'],
            'judul' => $validated['judul'],
            'tanggal_acara' => $validated['tanggal_acara'],
            'deskripsi' => $validated['deskripsi'],
            'gambar_poster' => $validated['gambar_poster'],
            'total_hadiah' => $validated['total_hadiah'],
            'biaya_pendaftaran' => $validated['biaya_pendaftaran'],
            // 'diterbitkan' => $validated['diterbitkan'],
        ];
        unset($data['gambar_poster']);
        if ($this->gambar_poster) {
            $data['gambar_poster'] = $this->gambar_poster->store('event', 'public');
        }
        if ($this->kode) {
            $update = Modeldataevent::where('kode', $this->kode);
            if ($this->gambar_poster && $this->foto_lama) {
                Storage::disk('public')->delete($this->foto_lama);
            }
            $update->update($data);
        } else {
            $data['kode'] = 'EVT-' . strtoupper(Str::random(6));
            Modeldataevent::create($data);
        }
        $this->dispatch('hide-event-modal');
        $this->resetForm();
        session()->flash('success', 'Data Berhasil Disimpan');
    }

    public function edit(String $kode): void
    {
        $data = Modeldataevent::where('kode', $kode)->firstOrFail();
        $this->kode = $kode;
        $this->pilkodegor = $data->kode_gor;
        $this->pilkodeolahraga = $data->kode_olahraga;
        $this->judul = $data->judul;
        $this->tanggal_acara = $data->tanggal_acara;
        $this->deskripsi = $data->deskripsi;
        $this->foto_lama = $data->gambar_poster;
        $this->total_hadiah = $data->total_hadiah ?? 0;
        $this->biaya_pendaftaran = $data->biaya_pendaftaran ?? 0;
        // $this->diterbitkan = $data->diterbitkan;
        $this->dispatch('show-event-modal');
    }

    public function detaildata($kode): void
    {
        $data = Modeldataevent::where('kode', $kode)->firstOrFail();
        $this->kode = $kode;
        $this->pilkodegor = $data->gor->nama ?? '-';
        $this->pilkodeolahraga = $data->olahraga->nama ?? '-';
        $this->judul = $data->judul;
        $this->tanggal_acara = $data->tanggal_acara;
        $this->deskripsi = $data->deskripsi;
        $this->foto_lama = $data->gambar_poster;
        $this->total_hadiah = $data->total_hadiah ?? 0;
        $this->biaya_pendaftaran = $data->biaya_pendaftaran ?? 0;
        $this->diterbitkan = $data->diterbitkan;
        $this->dispatch('show-detail-modal');
    }
    public function refreshdata(): void
    {
        $this->resetPage();
    }
    public function updatingSearch(): void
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
        $data = Modeldataevent::where('kode', $this->validasidata);
        $data->update(['validasi' => true]);
        $this->reset('validasidata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di validasi');
    }
    public function prosesvoid(): void
    {
        $data = Modeldataevent::where('kode', $this->voiddata);
        $data->update(['void' => true]);
        $this->reset('voiddata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di void');
    }

    public function updatedPhoto(): void
    {
        $this->validateOnly('gambar_poster');
    }

    public function render()
    {
        $dataevent = Modeldataevent::with(['gor', 'olahraga'])
            ->where('void', 'false')
            ->when(filled($this->kodeolahraga), function ($q) {
                $q->where('kode_olahraga', $this->kodeolahraga);
            })
            // ->when($this->search, function ($q) {
            //     $q->where('tanggal_acara', 'like', '%' . $this->search . '%')
            //         ->orWhere('judul', 'like', '%' . $this->search . '%')
            //         ->orWhere('deskripsi', 'like', '%' . $this->search . '%')
            //         ->orWhere('kode', 'like', '%' . $this->search . '%');
            // })
            ->when(filled($this->search), function ($qq) {
                $qq->where(function ($q) {
                    $q->where('tanggal_acara', 'like', '%' . $this->search . '%')
                        ->orWhere('judul', 'like', '%' . $this->search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $this->search . '%')
                        ->orWhere('kode', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);
        return view('livewire.master.dataevent', [
            'dataevent' => $dataevent,
            'datalapangan' => Modeldataolahraga::where('aktif', true)->get(),
            'datagor' => Modeldatagor::where('aktif', true)->get(),
        ]);
    }
}
