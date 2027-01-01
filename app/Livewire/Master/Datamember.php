<?php

namespace App\Livewire\Master;

use App\Models\Customer\Modeljeniscustomer;
use App\Models\Modeldatamember;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Locked;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Datamember extends Component
{
    use WithPagination;
    #[Locked]
    public ?string $kode = null;

    public int $formkey = 0;

    public ?string $nama = '';
    public ?string $email = '';
    public ?string $telepon = '';
    public ?string $kata_sandi = '';

    public ?string $voiddata = null;
    public ?string $validasidata = null;
    public ?string $ref_jeniscust = '';
    public $search = '';

    public ?Modeldatamember $detail = null;

    public function resetForm(): void
    {
        $this->reset([
            'kode',
            'nama',
            'email',
            'telepon',
            'kata_sandi',
            'ref_jeniscust'
        ]);
        $this->ref_jeniscust='';
        $this->resetValidation();
        $this->formkey++;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string'],
            'ref_jeniscust' => ['required', 'string'],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('pengguna', 'email')->ignore($this->kode, 'kode'),
            ],
            'telepon' => ['nullable', 'string', 'max:16'],
            'kata_sandi' => [$this->kode ? 'nullable' : 'required', 'string', 'min:6'],
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }
    public function refreshdata(): void
    {
        $this->resetPage();
    }
    public function viewaddmodal(): void
    {
        $this->resetForm();
        $this->dispatch('show-member-modal');
    }
    public function validasimodal(string $kode): void
    {
        // $data = Modeldatamember::where('kode', $kode)->firstOrFail();
        $this->reset('voiddata');
        $this->validasidata = $kode;
        $this->dispatch('show-status-modal');
    }
    public function prosesvalidasi(): void
    {
        $data = Modeldatamember::where('kode', $this->validasidata);
        $data->update(['validasi' => true]);
        $this->reset('validasidata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data Berhasil divalidasi');
    }
    public function voidmodal(string $kode): void
    {
        // $data = Modeldatamember::where('kode', $kode)->firstOrFail();
        $this->reset('validasidata');
        $this->voiddata = $kode;
        $this->dispatch('show-status-modal');
    }
    public function prosesvoid(): void
    {
        $data = Modeldatamember::where('kode', $this->voiddata);
        $data->update(['void' => true]);
        $this->reset('voiddata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data Berhasil divoid');
    }

    public function save(): void
    {
        $item = $this->validate();
        $data = [
            'nama' => $item['nama'],
            'email' => $item['email'],
            'telepon' => $item['telepon'],
            'ref_jeniscust' => $item['ref_jeniscust']
        ];
        if ($this->kode) {
            if (filled($item['kata_sandi'])) {
                $data['kata_sandi'] = Hash::make($item['kata_sandi']);
            }
            $data['useru']=Auth::user('admin')->nama;
            $update = Modeldatamember::where('kode', $this->kode);
            $update->update($data);
        } else {
            $data['useri']=Auth::user('admin')->nama;
            $data['kode'] = 'PGN-' . strtoupper(Str::random(6));
            $data['kata_sandi'] = Hash::make($item['kata_sandi']);
            Modeldatamember::create($data);
        }
        $this->dispatch('hide-member-modal');
        $this->resetForm();
        session()->flash('success', 'Data berhasil disimpan.');
    }
    public function edit(int $id): void
    {
        $data = Modeldatamember::findOrFail($id);
        $this->kode = $data['kode'];
        $this->nama = $data['nama'];
        $this->email = $data['email'];
        $this->telepon = $data['telepon'];
        $this->ref_jeniscust = $data['ref_jeniscust'];
        $this->dispatch('show-member-modal');
    }
    public function detaildata(int $id): void
    {
        $this->detail = Modeldatamember::findOrFail($id);
        $this->dispatch('show-detail-modal');
    }

    public function render()
    {
        return view('livewire.master.datamember', [
            'datamember' => Modeldatamember::where(function ($q) {
                $q->where('void', false)
                    ->orWhere('void', null);
            })
                ->when($this->search, function ($q) {
                    $q->where('nama', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                })
                ->latest()
                ->paginate(10),
            'jeniscust' => Modeljeniscustomer::query()
                ->select('kode', 'nama')
                ->get()
        ])->layout('layouts.app');
    }
}
