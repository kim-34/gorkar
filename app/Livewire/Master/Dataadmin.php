<?php

namespace App\Livewire\Master;

use App\Models\Modeldataadmin;
use App\Models\Modeldatakaryawan;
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

    public ?Modeldataadmin $detail=null;

    public array $datarole=[
        ['kode'=>'admin','nama'=>'Admin'],
        ['kode'=>'superadmin','nama'=>'SuperAdmin'],
    ];
    public ?string $pilihrole=null;

    public function resetForm(): void
    {
        $this->reset([
            'nama',
            'kata_sandi',
            'ref_mkaryawan',
            'pilihrole'
        ]);
        $this->resetValidation();
        $this->detail=null;
        $this->pilihrole=null;
        $this->kode=null;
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
            'ref_mkaryawan' => ['required', 'string', 'max:255'],
            'pilihrole' => ['required', 'string'],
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
    public function viewmodaladd(): void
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
            'nama'=>$valid['nama'],
            'role'=>$valid['pilihrole'],
            'ref_mkaryawan'=>$valid['ref_mkaryawan'],
        ];
        if ($this->kode) {
            if (filled($valid['kata_sandi'])) {
                $data['kata_sandi'] = Hash::make($valid['kata_sandi']);
            }
            $res = Modeldataadmin::where('kode', $this->kode);
            $res->update($data);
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

    public function edit(string $kode):void
    {
        $data=Modeldataadmin::where('kode',$kode)->firstOrFail();
        $this->kode=$kode;
        $this->nama=$data->nama;
        $this->ref_mkaryawan=$data->ref_mkaryawan;
        $this->pilihrole=$data->role;
        $this->dispatch('show-admin-modal');
    }
    public function detaildata(string $kode):void{
        $this->detail=Modeldataadmin::where('kode',$kode)->firstOrFail();
        $this->dispatch('show-detail-modal');
    }

    public function updatedSearch():void{
        $this->resetPage();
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
            [
                'dataadmin' => $dataadmin,
                'datakaryawan'=>Modeldatakaryawan::where(function ($q) {
                    $q->where('void', false)
                        ->orWhere('void', null);
                })->get()
            ]
        )->layout('layouts.app');
    }
}
