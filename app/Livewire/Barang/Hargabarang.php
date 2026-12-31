<?php

namespace App\Livewire\Barang;

use App\Models\Barang\ModelMbarang;
use App\Models\Barang\ModelMjenisharga as BarangModelMjenisharga;
use App\Models\Barang\ModelMsatbrg;
use App\Models\Customer\ModelMjeniscustomer;
use App\Models\Customer\ModelMjenisharga;
use App\Models\ModelMagen;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class Hargabarang extends Component
{
        use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Sesuaikan dengan kolom di msatbrg yang merujuk ke mbarang.kode
    private const SATUAN_REF_BARANG = 'ref_mbarang';

    public string $search = '';
    public string $cariBarang = '';

    #[Locked]
    public ?string $refBarang = null;

    #[Locked]
    public bool $isEdit = false;

    #[Locked]
    public ?string $kodeHapus = null;

    public array $items = [];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function refreshdata(): void
    {
        $this->reset('search');
        $this->resetPage();
    }

    /* ---------- Data pilihan ---------- */

    #[Computed()]
    public function barangTerpilih()
    {
        return $this->refBarang
            ? ModelMbarang::where('kode', $this->refBarang)->first()
            : null;
    }

    #[Computed]
    public function hasilBarang()
    {
        return ModelMbarang::when($this->cariBarang !== '', fn ($q) => $q->where('nama', 'ilike', "%{$this->cariBarang}%"))
            ->orderBy('nama')
            ->limit(8)
            ->get(['kode', 'nama']);
    }

    #[Computed]
    public function datasatuan()
    {
        return ModelMsatbrg::where(self::SATUAN_REF_BARANG, $this->refBarang)
            ->orderBy('nama')
            ->get(['kode', 'nama']);
    }

    #[Computed]
    public function datajeniscustomer()
    {
        return ModelMjeniscustomer::orderBy('nama')->get(['kode', 'nama']);
    }

    #[Computed]
    public function dataagen()
    {
        return ModelMagen::orderBy('nama')->get(['kode', 'nama']);
    }

    /* ---------- Form ---------- */

    public function viewmodaladd(): void
    {
        $this->resetForm();
        $this->dispatch('show-harga-modal');
    }

    public function edit(string $kodeBarang): void
    {
        $this->resetForm();
        $this->muatBarang($kodeBarang);
        $this->isEdit = true;
        $this->dispatch('show-harga-modal');
    }

    public function pilihBarang(string $kodeBarang): void
    {
        abort_unless(ModelMbarang::where('kode', $kodeBarang)->exists(), 404);
        $this->muatBarang($kodeBarang);
    }

    public function gantiBarang(): void
    {
        if (! $this->isEdit) {
            $this->resetForm();
        }
    }

    // Jika barang sudah punya harga, baris lama ikut dimuat agar tidak dobel
    private function muatBarang(string $kodeBarang): void
    {
        $this->refBarang = $kodeBarang;

        $this->items = BarangModelMjenisharga::where('ref_mbarang', $kodeBarang)
            ->orderBy('id')
            ->get()
            ->map(fn ($r) => [
                'key' => (string) Str::uuid(),
                'id' => $r->id,
                'ref_msatbrg' => $r->ref_msatbrg ?? '',
                'ref_mjeniscustomer' => $r->ref_mjeniscustomer ?? '',
                'ref_magen' => $r->ref_magen ?? '',
                'harga' => $r->harga,
                'ket' => $r->ket ?? '',
            ])
            ->all();

        if (empty($this->items)) {
            $this->addItem();
        }
    }

    public function addItem(): void
    {
        $this->items[] = [
            'key' => (string) Str::uuid(),
            'id' => null,
            'ref_msatbrg' => '',
            'ref_mjeniscustomer' => '',
            'ref_magen' => '',
            'harga' => '',
            'ket' => '',
        ];
    }

    public function salinItem(string $key): void
    {
        $item = collect($this->items)->firstWhere('key', $key);

        if ($item) {
            $this->items[] = array_merge($item, ['key' => (string) Str::uuid(), 'id' => null]);
        }
    }

    public function hapusItem(string $key): void
    {
        $this->items = array_values(array_filter($this->items, fn ($i) => $i['key'] !== $key));
    }

    private function resetForm(): void
    {
        $this->reset('refBarang', 'isEdit', 'items', 'cariBarang');
        $this->resetValidation();
    }

    /* ---------- Simpan ---------- */

    public function save(): void
    {
        $this->validate([
            'refBarang' => ['required', Rule::exists('mbarang', 'kode')],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ref_msatbrg' => [
                'required',
                Rule::exists('msatbrg', 'kode')->where(self::SATUAN_REF_BARANG, $this->refBarang),
            ],
            'items.*.ref_mjeniscustomer' => ['nullable', Rule::exists('m_mjeniscustomer', 'kode')],
            'items.*.ref_magen' => ['nullable', Rule::exists('magen', 'kode')],
            'items.*.harga' => ['required', 'numeric', 'min:0'],
            'items.*.ket' => ['nullable', 'string', 'max:500'],
        ], [
            'refBarang.required' => 'Pilih barang terlebih dahulu.',
            'items.required' => 'Minimal satu baris harga.',
            'items.*.ref_msatbrg.required' => 'Satuan wajib dipilih.',
            'items.*.ref_msatbrg.exists' => 'Satuan tidak sesuai dengan barang.',
            'items.*.harga.required' => 'Harga wajib diisi.',
            'items.*.harga.numeric' => 'Harga harus berupa angka.',
            'items.*.harga.min' => 'Harga tidak boleh minus.',
        ]);

        // Kombinasi satuan + jenis customer + agen tidak boleh kembar
        $sudah = [];
        foreach ($this->items as $i => $item) {
            $kombinasi = implode('|', [$item['ref_msatbrg'], $item['ref_mjeniscustomer'], $item['ref_magen']]);

            if (isset($sudah[$kombinasi])) {
                $this->addError("items.$i.ref_msatbrg", 'Kombinasi sama dengan baris ' . $sudah[$kombinasi] . '.');
                return;
            }
            $sudah[$kombinasi] = $i + 1;
        }

        DB::transaction(function () {
            $user = Str::limit((string) (auth('admin')->user()?->nama ?? 'system'), 50, '');

            // Hapus baris yang dibuang dari form
            BarangModelMjenisharga::where('ref_mbarang', $this->refBarang)
                ->whereNotIn('id', collect($this->items)->pluck('id')->filter()->values()->all())
                ->delete();

            foreach ($this->items as $item) {
                $harga = ($item['id']
                    ? BarangModelMjenisharga::where('ref_mbarang', $this->refBarang)->find($item['id'])
                    : null) ?? new BarangModelMjenisharga([
                        'kode' => 'JH' . now()->format('ymd') . Str::upper(Str::random(8)),
                    ]);

                $harga->fill([
                    'ref_mbarang' => $this->refBarang,
                    'ref_msatbrg' => $item['ref_msatbrg'],
                    'ref_mjeniscustomer' => $item['ref_mjeniscustomer'] ?: null,
                    'ref_magen' => $item['ref_magen'] ?: null,
                    'harga' => (float) $item['harga'],
                    'ket' => $item['ket'] ?: null,
                    ($harga->exists ? 'useru' : 'useri') => $user,
                ])->save();
            }
        });

        session()->flash('success', 'Harga barang berhasil disimpan.');
        $this->dispatch('hide-harga-modal');
        $this->resetForm();
    }

    /* ---------- Hapus ---------- */

    public function konfirmasiHapus(string $kodeBarang): void
    {
        $this->kodeHapus = $kodeBarang;
        $this->dispatch('show-hapus-modal');
    }

    public function hapus(): void
    {
        if ($this->kodeHapus) {
        //     $data=BarangModelMjenisharga::where('ref_mbarang', $this->kodeHapus)->firstOrFail();
        //     $data->update(['void' => true,
        // 'useru' => Str::limit((string) (auth('admin')->user()?->nama ?? 'system'), 50, ''),]);
        BarangModelMjenisharga::where('ref_mbarang', $this->kodeHapus)->delete();
            session()->flash('success', 'Semua harga barang tersebut sudah dihapus.');
        }

        $this->reset('kodeHapus');
        $this->dispatch('hide-hapus-modal');
    }
    public function render()
    {
        $jenishargabarang = ModelMbarang::with(['hargaList.satuan', 'hargaList.customer', 'hargaList.agen'])
            ->whereHas('hargaList')
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'ilike', "%{$this->search}%")
                ->orWhere('kode', 'ilike', "%{$this->search}%")))
            ->orderBy('nama')
            ->paginate(10);

        // return view('livewire.harga-barang', compact('barang'));
        return view('livewire.barang.hargabarang',compact('jenishargabarang'));
    }
}
