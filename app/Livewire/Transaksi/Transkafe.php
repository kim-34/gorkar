<?php

namespace App\Livewire\Transaksi;

use App\Models\Modeldatagor;
use App\Models\Modeldatamember;
use App\Models\Modeldetailtranskafe;
use App\Models\Modelmenukafe;
use App\Models\Modeltranskafe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Transkafe extends Component
{
    use WithPagination;

    private const MAKS_JUMLAH = 99;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $filterStatus = '';

    #[Url]
    public string $filterTanggal = '';

    // State form
    public ?string $kodeEdit = null;
    public string $kodePengguna = '';
    public string $kodeGor = '';
    public string $cariMenu = '';

    /** @var array<int, array{kode_menu: string, jumlah: int}> */
    public array $keranjang = [];

    public ?string $kodeDetail = null;

    public function updated(string $name): void
    {
        if (in_array($name, ['search', 'filterStatus', 'filterTanggal'], true)) {
            $this->resetPage();
        }
    }

    public function updatedKodeGor(): void
    {
        // Menu café terikat pada GOR; keranjang dari GOR lain tidak berlaku.
        $this->keranjang = [];
        $this->cariMenu = '';
    }

    // ---------- Form ----------

    public function bukaForm(): void
    {
        $this->resetForm();
        $this->dispatch('show-transaksi-modal');
    }

    public function edit(string $kode): void
    {
        $pesanan = $this->ambilPesanan($kode, ['detail']);

        if (! $pesanan->bisaDiubah()) {
            session()->flash('error', 'Pesanan ini sudah diproses dan tidak bisa diubah.');
            return;
        }

        $this->resetForm();
        $this->kodeEdit = $pesanan->kode;
        $this->kodePengguna = (string) $pesanan->kode_pengguna;
        $this->kodeGor = (string) $pesanan->kode_gor;

        // Item tanpa referensi menu (kode_menu_kafe null) tidak bisa dimuat ulang ke keranjang.
        $this->keranjang = $pesanan->detail
            ->filter(fn($d) => $d->kode_menu_kafe !== null)
            ->map(fn($d) => ['kode_menu' => $d->kode_menu_kafe, 'jumlah' => (int) $d->jumlah])
            ->values()
            ->all();

        $this->dispatch('show-transaksi-modal');
    }

    public function tambahMenu(string $kodeMenu): void
    {
        if ($this->kodeGor === '') {
            $this->addError('kodeGor', 'Pilih GOR terlebih dahulu.');
            return;
        }

        $tersedia = Modelmenukafe::query()
            ->where('kode', $kodeMenu)
            ->where('kode_gor', $this->kodeGor)
            ->where('tersedia', true)
            ->exists();

        if (! $tersedia) {
            $this->addError('keranjang', 'Menu tidak tersedia.');
            return;
        }

        foreach ($this->keranjang as $i => $item) {
            if ($item['kode_menu'] === $kodeMenu) {
                $this->keranjang[$i]['jumlah'] = min($item['jumlah'] + 1, self::MAKS_JUMLAH);
                return;
            }
        }

        $this->keranjang[] = ['kode_menu' => $kodeMenu, 'jumlah' => 1];
        $this->resetErrorBag('keranjang');
    }

    public function ubahJumlah(int $index, int $delta): void
    {
        if (! isset($this->keranjang[$index])) {
            return;
        }

        $this->keranjang[$index]['jumlah'] = max(
            1,
            min(self::MAKS_JUMLAH, $this->keranjang[$index]['jumlah'] + $delta)
        );
    }

    public function hapusItem(int $index): void
    {
        unset($this->keranjang[$index]);
        $this->keranjang = array_values($this->keranjang);
    }

    public function simpan(): void
    {
        $this->validate([
            'kodePengguna' => ['required', Rule::exists('pengguna', 'kode')],
            'kodeGor' => ['required', Rule::exists('gor', 'kode')->where('aktif', true)],
        ], [
            'kodePengguna.required' => 'Member wajib dipilih.',
            'kodeGor.required' => 'GOR wajib dipilih.',
        ]);

        $lines = $this->lines();

        if ($lines->isEmpty()) {
            $this->addError('keranjang', 'Tambahkan minimal satu menu.');
            return;
        }

        if ($lines->contains('valid', false)) {
            $this->addError('keranjang', 'Ada menu yang sudah tidak tersedia. Hapus dari daftar lalu coba lagi.');
            return;
        }

        $operator = $this->kodeOperator();
        $total = (float) $lines->sum('subtotal');
        $pesan = $this->kodeEdit ? 'Pesanan berhasil diperbarui.' : 'Pesanan café berhasil dibuat.';

        DB::transaction(function () use ($lines, $total, $operator) {
            if ($this->kodeEdit) {
                $pesanan = Modeltranskafe::query()
                    ->where('kode', $this->kodeEdit)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $pesanan->bisaDiubah()) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Pesanan sudah diproses dan tidak bisa diubah lagi.',
                    ]);
                }

                $pesanan->update([
                    'kode_pengguna' => $this->kodePengguna,
                    'kode_gor' => $this->kodeGor,
                    'total_harga' => $total,
                    'useru' => $operator,
                ]);

                $pesanan->detail()->delete();
            } else {
                $pesanan = Modeltranskafe::create([
                    'kode' => $this->nomorPesananBerikutnya(),
                    'kode_pengguna' => $this->kodePengguna,
                    'kode_gor' => $this->kodeGor,
                    'total_harga' => $total,
                    'status' => Modeltranskafe::STATUS_PENDING,
                    'useri' => $operator,
                    'useru' => $operator,
                ]);
            }


            foreach ($lines as $i => $line) {
                Modeldetailtranskafe::create([
                    'kode' => 'DPK-' . Str::random(20),
                    'kode_pesanan_kafe' => $pesanan->kode,
                    'kode_menu_kafe' => $line['kode_menu'],
                    'nama_menu' => $line['nama'],
                    'harga_satuan' => $line['harga'],
                    'jumlah' => $line['jumlah'],
                    'subtotal' => $line['subtotal'],
                    'useri' => $operator,
                    'useru' => $operator,
                ]);
            }
        });

        $this->resetForm();
        $this->dispatch('hide-transaksi-modal');
        session()->flash('success', $pesan);
    }

    // ---------- Aksi status ----------

    public function validasi(string $kode): void
    {
        $pesanan = $this->ambilPesanan($kode);

        if (! $pesanan->bisaDivalidasi()) {
            session()->flash('error', 'Pesanan ini tidak bisa divalidasi lagi.');
            return;
        }

        $pesanan->tandaiSelesai($this->kodeOperator());
        session()->flash('success', "Pesanan {$kode} divalidasi.");
    }

    public function batalkan(string $kode): void
    {
        $pesanan = $this->ambilPesanan($kode);

        if (! $pesanan->bisaDibatalkan()) {
            session()->flash('error', 'Pesanan ini tidak bisa dibatalkan.');
            return;
        }

        $pesanan->batalkan($this->kodeOperator());
        session()->flash('success', "Pesanan {$kode} dibatalkan.");
    }

    public function lihatDetail(string $kode): void
    {
        $this->kodeDetail = $this->ambilPesanan($kode)->kode;
        $this->dispatch('show-detail-kafe-modal');
    }
    public function render()
    {
        $orders = Modeltranskafe::query()
            ->with(['pengguna', 'gor'])
            ->withCount('detail')
            ->when($this->search !== '', fn(Builder $q) => $q->cari($this->search))
            ->denganStatus($this->filterStatus ?: null)
            ->when($this->filterTanggal !== '', fn(Builder $q) => $q->whereDate('created_at', $this->filterTanggal))
            ->latest('id')
            ->paginate(10);
        $baris = $this->lines();
        return view('livewire.transaksi.transkafe', [

            'orders' => $orders,
            'members' => Modeldatamember::query()->orderBy('nama')->get(),
            'gors' => Modeldatagor::query()->where('aktif', true)->orderBy('nama')->get(),
            'menus' => $this->menus(),
            'baris' => $baris,
            'total' => (float) $baris->where('valid', true)->sum('subtotal'),
            'detail' => $this->kodeDetail
                ? $this->ambilPesanan($this->kodeDetail, ['detail', 'pengguna', 'gor'])
                : null,
            'statusOptions' => Modeltranskafe::STATUS_LABEL,

        ]);
    }

    

    // ---------- Helper ----------

    /** Menu aktif untuk GOR terpilih, sesuai pencarian. */
    private function menus(): Collection
    {
        if ($this->kodeGor === '') {
            return collect();
        }

        return Modelmenukafe::query()
            ->where('kode_gor', $this->kodeGor)
            ->where('tersedia', true)
            ->when(
                $this->cariMenu !== '',
                fn(Builder $q) => $q->where('nama', 'ilike', "%{$this->cariMenu}%")
            )
            ->orderBy('nama')
            ->limit(50)
            ->get();
    }

    /**
     * Baris keranjang dengan harga dan nama dari database.
     * Nilai harga dari browser tidak pernah dipakai.
     */
    private function lines(): Collection
    {
        if ($this->keranjang === []) {
            return collect();
        }

        $menu = Modelmenukafe::query()
            ->whereIn('kode', collect($this->keranjang)->pluck('kode_menu')->all())
            ->where('kode_gor', $this->kodeGor)
            ->where('tersedia', true)
            ->get()
            ->keyBy('kode');

        return collect($this->keranjang)->map(function (array $item) use ($menu) {
            $m = $menu->get($item['kode_menu']);
            $harga = $m ? (float) $m->harga : 0.0;

            return [
                'kode_menu' => $item['kode_menu'],
                'nama' => $m?->nama ?? '(tidak tersedia)',
                'harga' => $harga,
                'jumlah' => $item['jumlah'],
                'subtotal' => $harga * $item['jumlah'],
                'valid' => $m !== null,
            ];
        });
    }

    private function resetForm(): void
    {
        $this->reset('kodeEdit', 'kodePengguna', 'kodeGor', 'cariMenu', 'keranjang');
        $this->resetErrorBag();
        $this->resetValidation();
    }

    private function ambilPesanan(string $kode, array $with = []): Modeltranskafe
    {
        return Modeltranskafe::query()
            ->with($with)
            ->where('kode', $kode)
            ->firstOrFail();
    }

    private function nomorPesananBerikutnya(): string
    {
        // $terakhir = Modeltranskafe::query()
        //     ->orderByDesc('kode')
        //     ->lockForUpdate()
        //     ->value('kode');

        // $nomor = (int) substr((string) ($terakhir ?? 'PSK-0000'), 4);

        return 'PSK-' . Str::random(6);
    }



    private function kodeOperator(): ?string
    {

        return null;
    }
}
