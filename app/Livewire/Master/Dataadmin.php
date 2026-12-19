<?php

namespace App\Livewire\Master;

use App\Models\Modeldataadmin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Dataadmin extends Component
{
    use WithPagination;
    #[Locked]
    public ?string $kode = null;

    public int $formkey = 0;

    public ?string $nama = '';
    public ?string $kata_sandi = '';
    public ?string $ref_mkaryawan = '';
    public ?string $role = '';
    public  $aktif = false;


    public ?string $voiddata = null;
    public ?string $validasidata = null;
    public $search = '';

    public function resetForm(): void
    {
        $this->reset([
            'nama',
            'kata_sandi',
            'ref_mkaryawan',
            'role',
        ]);
        $this->resetValidation();
        $this->formkey++;
    }
    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('admin', 'nama')->ignore($this->kode, 'kode')
            ],
            'kata_sandi' => [$this->kode ? 'nullable' : 'required', 'string', 'min:6'],
            'ref_mkaryawan' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string'],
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
        $this->dispatch('show-admin-modal');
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
        $data = Modeldataadmin::where('kode', $this->voiddata);
        $data->update(['void' => true]);
        $this->reset('voiddata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data Berhasil divoid');
    }

    public function save(): void
    {
        $valid = $this->validate();
        $data = [
            'nama'
        ];
        if ($this->kode) {
            if (filled($valid['kata_sandi'])) {
                $data['kata_sandi']::Hash::make($valid['kata_sandi']);
            }
            $data = Modeldataadmin::where('kode', $this->kode);
            $data->update($data);
        } else {
            $data['kode'] = 'ADM-' . strtoupper(Str::random(6));
            $data['kata_sandi'] = Hash::make($valid['kata_sandi']);
            // $data['role'] = 'admin';
            Modeldataadmin::create($data);
        }
        $this->dispatch('hide-admin-modal');
        $this->resetForm();
        session()->flash('success', 'Data Berhasil Disimpan');
    }

    public function render()
    {
        $dataadmin = Modeldataadmin::where(function ($q) {
            $q->where('void', false)
                ->orWhere('void', null);
        })
            ->when($this->search, function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('role', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);
        return view(
            'livewire.master.dataadmin',
            ['dataadmin' => $dataadmin]
        )->layout('layouts.app');
    }
}
