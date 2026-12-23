<?php

namespace App\Livewire\Master;

use App\Models\Masterdata\Modelsatuan;
use App\Models\Modeldatabarang;
use App\Models\Modeldatagor;
use App\Models\Modeldataolahraga;
use App\Models\Modelvarianbarang;
use Illuminate\Support\Facades\DB;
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
    public ?string $kodesatuan = null;
    public ?string $harga_sewa = null;
    public ?string $harga_beli = null;
    public ?string $stok = null;
    public bool $punya_varian = false;
    public $aktif = false;
    public array $varians = [];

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
            'varians',
            'kode',
            'kodesatuan'
        ]);
        $this->pilkodeolahraga = null;
        $this->pilkodegor = null;
        $this->kodesatuan = null;
        $this->resetValidation();
        $this->formkey++;
    }

    protected function rules(): array
    {
        $rules = [
            'pilkodegor'      => ['required', 'string', 'max:30'],
            'pilkodeolahraga' => ['nullable', 'string', 'max:30'],
            'nama' => ['required', 'string', 'max:150'],
            'harga_beli' => ['nullable', 'numeric', 'min:0'],
            'punya_varian' => ['boolean'],
            'satuan' => ['nullable', 'string', 'max:255'],
            'kodesatuan' => ['nullable', 'string', 'max:255'],
        ];
        if ($this->punya_varian) {
            $rules['varians'] = ['required', 'array', 'min:1'];
            $rules['varians.*.kode'] = ['nullable', 'string', 'max:30'];
            $rules['varians.*.nama_varian'] = ['required', 'string', 'max:50'];
            $rules['varians.*.harga_sewa'] = ['required', 'numeric', 'min:0'];
            $rules['varians.*.stok'] = ['required', 'integer', 'min:0'];
        } else {
            $rules['harga_sewa'] = ['nullable', 'numeric', 'min:0'];
            // $rules['stok'] = ['nullable', 'integer', 'min:0'];
        }
        return $rules;
    }
    public function updatedKodesatuan($value): void
    {
        $this->satuan = filled($value)
            ? (Modelsatuan::where('kode', $value)->value('nama') ?? '')
            : '';
    }
    public function viewmodaladd(): void
    {
        $this->resetForm();
        $this->dispatch('show-barang-modal');
    }

    public function save(): void
    {
        $validated = $this->validate();
        $data = [
            'kode_gor' => $validated['pilkodegor'],
            'kode_olahraga' => $validated['pilkodeolahraga'],
            'nama' => $validated['nama'],
            'satuan' => $validated['satuan'] ?? null,
            'ref_satuan' => $validated['kodesatuan'] ?? null,
            'harga_sewa' => $validated['punya_varian'] ? null : ($validated['harga_sewa'] ?? null),
            'harga_beli' => $validated['harga_beli'] ?? null,
            // 'stok' => $validated['punya_varian'] ? 0 : ($validated['stok'] ?? 0),
            'punya_varian' => $validated['punya_varian'],
        ];

        $kode = $this->kode;
        DB::transaction(function () use ($data, $validated, $kode): void {
            if ($kode) {
                $barang = Modeldatabarang::where('kode', $kode)->firstOrFail();
                $barang->update($data);
            } else {
                $data['kode'] = 'BRG-' . strtoupper(Str::random(6));
                $barang = Modeldatabarang::create($data);
            }

            $this->syncVarians($barang, $validated['varians'] ?? [], $validated['punya_varian']);
        });

        $this->dispatch('hide-barang-modal');
        $this->resetForm();
        session()->flash('success', 'Data Berhasil Disimpan');
    }

    public function addVarian(): void
    {
        $this->varians[] = [
            'kode' => null,
            'nama_varian' => '',
            'harga_sewa' => '',
            'stok' => '',
        ];
    }

    public function removeVarian(int $index): void
    {
        if (isset($this->varians[$index])) {
            unset($this->varians[$index]);
            $this->varians = array_values($this->varians);
        }
    }

    private function syncVarians(Modeldatabarang $barang, array $varians, bool $punyaVarian): void
    {
        if (!$punyaVarian) {
            $barang->varians()->delete();
            return;
        }

        $existing = $barang->varians()->get()->keyBy('kode');
        $codesToKeep = [];

        foreach ($varians as $varian) {
            $attributes = [
                'nama_varian' => $varian['nama_varian'],
                'harga_sewa' => $varian['harga_sewa'],
                'stok' => $varian['stok'],
            ];
            $varianKode = $varian['kode'] ?? null;

            if ($varianKode && $existing->has($varianKode)) {
                $existing->get($varianKode)->update($attributes);
                $codesToKeep[] = $varianKode;
                continue;
            }

            $varianKode = $this->newVarianCode();
            $barang->varians()->create([
                'kode' => $varianKode,
                ...$attributes,
            ]);
            $codesToKeep[] = $varianKode;
        }

        $query = $barang->varians();
        if ($codesToKeep) {
            $query->whereNotIn('kode', $codesToKeep);
        }
        $query->delete();
    }

    private function newVarianCode(): string
    {
        do {
            $kode = 'VAR-' . strtoupper(Str::random(8));
        } while (Modelvarianbarang::where('kode', $kode)->exists());

        return $kode;
    }


    public function edit(string $kode): void
    {
        $data = Modeldatabarang::with('varians')->where('kode', $kode)->firstOrFail();
        $this->kode = $kode;
        $this->pilkodegor      = $data->kode_gor;
        $this->pilkodeolahraga = $data->kode_olahraga;
        $this->nama = $data->nama;
        $this->harga_sewa = $data->harga_sewa ?? 0;
        $this->harga_beli = $data->harga_beli ?? 0;
        // $this->stok = $data->stok ?? 0;
        $this->punya_varian = (bool) $data->punya_varian;
        $this->varians = $data->varians->map(fn(Modelvarianbarang $varian): array => [
            'kode' => $varian->kode,
            'nama_varian' => $varian->nama_varian,
            'harga_sewa' => $varian->harga_sewa,
            // 'stok' => $varian->stok,
        ])->all();
        $this->satuan = $data->satuan;
        $this->kodesatuan = $data->ref_satuan;
        $this->dispatch('show-barang-modal');
    }
    public function detaildata($kode): void
    {
        $data = Modeldatabarang::with('varians')->where('kode', $kode)->firstOrFail();
        $this->kode = $kode;
        $this->pilkodegor      = $data->gor->nama ?? '-';
        $this->pilkodeolahraga = $data->olahraga->nama ?? '-';
        $this->nama = $data->nama;
        $this->harga_sewa = $data->harga_sewa;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;
        $this->punya_varian = (bool) $data->punya_varian;
        $this->varians = $data->varians->map(fn(Modelvarianbarang $varian): array => [
            'kode' => $varian->kode,
            'nama_varian' => $varian->nama_varian,
            'harga_sewa' => $varian->harga_sewa,
            'stok' => $varian->stok,
        ])->all();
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
        $databarang = Modeldatabarang::with(['gor', 'olahraga', 'varians'])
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
            'datasatuan' => Modelsatuan::select('kode', 'nama')->get(),
        ])->layout('layouts.app');
    }
}
