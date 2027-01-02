<?php

namespace App\Livewire\Transaksi;

use App\Models\Modeldatabarang;
use App\Models\Modeldatagor;
use App\Models\Modeldatalapangan;
use App\Models\Modeldatamember;
use App\Models\Modelpesanbarang;
use App\Models\Modelvarianbarang;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Modeldetailpesanbarang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Transbarang extends Component
{
    use WithPagination;
    #[Locked]
    public ?string $kode = null;


    public ?string $tanggal_pesanan = '';
    public ?string $kode_pengguna = '';
    public ?string $kodegor = null;
    public ?string $kodeolahraga = null;
    public ?string $total_harga = '';

    public ?string $kode_pesanan_barang = '';
    public ?string $kode_barang_sewa = '';
    public ?string $kode_varian_barang_sewa = '';
    public ?string $jenis_transaksi = '';
    public ?string $nama_barang = '';
    public int $harga_satuan = 0;
    public int $jumlah = 0;
    public int $subtotal = 0;

    public array $pesanan = [];
    public string $cariBarang = '';
    public array $status = [
        ['kode' => 'pending', 'nama' => 'Pending'],
        ['kode' => 'cancelled', 'nama' => 'Batal'],
        ['kode' => 'completed', 'nama' => 'Berhasil'],
    ];
    public ?string $kodestatus = '';

    public int $formkey = 0;

    public ?string $voiddata = null;
    public ?string $validasiData = null;
    public ?string $detailKode = null;

    public $search = '';
    public $caritanggal = null;

    public const SATUAN_SEWA = [
        'BRG001-PCS'  => 'jam',
        'BRG002-PCS' => 'hari',
        'BRG003-PCS'  => 'minggu',
    ];

    #[Computed]
    public function datagor()
    {
        return Modeldatagor::query()
            ->select('kode', 'nama')
            ->where('aktif', true)
            ->where(function ($q) {
                $q->where('void', false)
                    ->orWhereNull('void');
            })
            ->get();
    }
    #[Computed]
    public function lapangan()
    {
        if (!$this->kodegor) {
            return collect();
        }

        return Modeldatalapangan::where('aktif', true)
            ->where(function ($q) {
                $q->where('void', false)
                    ->orWhereNull('void');
            })
            ->where('kode_gor', $this->kodegor)
            ->get();
    }

    //reset data gor
    public function updatedKodegor()
    {
        $this->kodeolahraga;
        $this->kodegor;
        $this->pesanan = [];
    }
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function resetTanggal(): void
    {
        $this->caritanggal = null;
    }
    public function updatedCaritanggal(): void
    {
        $this->resetPage();
    }

    public function refreshdata(): void
    {
        $this->resetPage();
    }


    public function resetForm(): void
    {
        $this->reset([
            'kode',
            'kode_pengguna',
            'kodegor',
            'kodeolahraga',
            'total_harga',
            'kode_pesanan_barang',
            'kode_barang_sewa',
            'kode_varian_barang_sewa',
            'jenis_transaksi',
            'nama_barang',
            'harga_satuan',
            'jumlah',
            'subtotal',
        ]);
        $this->pesanan = [];
        $this->resetValidation();
        $this->formkey++;
    }




    //view modal
    public function viewmodaladd(): void
    {
        $this->resetForm();
        $this->dispatch('show-transbarang-modal');
    }
    public function viewdetail(string $kode): void
    {
        $this->dispatch('show-detail-modal');
    }


    public function voidmodal(string $kode): void
    {
        $this->reset('validasiData');
        $this->voiddata = $kode;
        $this->dispatch('show-status-modal');
    }
    public function prosesvoid(): void
    {
        if (!$this->voiddata) {
            return;
        }
        $data = Modelpesanbarang::where('kode', $this->voiddata)->firstOrFail();
        $data->update(['void' => true]);
        $this->reset('voiddata');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di void');
    }

    public function viewdatabarang(): void
    {
        $this->reset('cariBarang');
        $this->dispatch('show-barang-modal');
    }

    #[Computed]
    public function databarang()
    {

        return DB::table('m_mjeniscustomer as ms')
            ->leftJoin('m_mjenisharga as mh', 'ms.kode', '=', 'mh.ref_mjeniscustomer')
            ->join('mbarang as mb', 'mb.kode', '=', 'mh.ref_mbarang')
            ->join('msatbrg', 'msatbrg.kode', '=', 'mh.ref_msatbrg')
            // ->where('ms.kode', $this->kode_pengguna)
            ->where('mh.ref_magen', $this->kodegor)
            ->select(
                'mh.ref_mbarang as kode',
                'mb.nama',
                'msatbrg.kode as kode_satuan',
                'msatbrg.nama as satuan',
                'mh.harga'
            )
            ->orderBy('mb.nama')
            ->orderBy('mh.ref_msatbrg')
            ->paginate(10, pageName: 'caribarangPage');
    }
    private function stokCukup(string $kodeBarang, ?string $kodeVarian): bool
    {
        $stok = (int) ($kodeVarian
            ? Modelvarianbarang::where('kode', $kodeVarian)->value('stok')
            : Modeldatabarang::where('kode', $kodeBarang)->value('stok'));

        // dijumlahkan dari semua baris barang yang sama
        $dipilih = collect($this->pesanan)
            ->where('kode_barang_sewa', $kodeBarang)
            ->where('kode_varian_barang_sewa', $kodeVarian)
            ->sum('jumlah');

        return $dipilih + 1 <= $stok;
    }

    private function hitung(string $key): void
    {
        $item = $this->pesanan[$key];
        $lama = max(1, (int) $item['lama']);

        $this->pesanan[$key]['lama'] = $lama;
        $this->pesanan[$key]['subtotal'] = $item['jumlah'] * $item['harga_satuan'] * $lama;
    }
    // jalan saat input "lama" diubah, $path = "{key}.lama"
    public function updatedPesanan($value, $path): void
    {
        [$key, $field] = array_pad(explode('.', $path), 2, null);

        if ($field === 'lama' && isset($this->pesanan[$key])) {
            $this->hitung($key);
        }
    }

    private function queryHarga()
    {
        return DB::table('m_mjenisharga as mh')
            ->join('mbarang as mb', 'mb.kode', '=', 'mh.ref_mbarang')
            ->join('msatbrg as ms', 'ms.kode', '=', 'mh.ref_msatbrg')
            ->where('mh.ref_magen', $this->kodegor)
            // ->where('mh.ref_mjeniscustomer', $this->jenisCustomer())
            ->select(
                'mh.ref_mbarang as kode',
                'mh.ref_msatbrg as kode_satuan',
                'mb.nama',
                'ms.nama as satuan',
                'mh.harga'
            );
    }
    public function updatingCariBarang(): void
    {
        $this->resetPage(pageName: 'caribarangPage');
    }


    public function addchart(string $kodeBarang, string $kodeSatuan): void
    {
        $this->resetErrorBag('stok');

        $barang = $this->queryHarga()
            ->where('mh.ref_mbarang', $kodeBarang)
            ->where('mh.ref_msatbrg', $kodeSatuan)
            ->first();

        if (! $barang || $barang->harga <= 0) {
            $this->addError('stok', 'Harga barang tidak tersedia.');
            return;
        }

        // if (! $this->stokCukup($barang->kode, null)) {
        //     $this->addError('stok', "Stok {$barang->nama} tidak cukup.");
        //     return;
        // }

        $key = Str::random(10); // selalu baris baru

        $this->pesanan[$key] = [
            'key'                     => $key,
            'kode_barang_sewa'        => $barang->kode,
            'kode_varian_barang_sewa' => null,
            'kode_satuan'             => $barang->kode_satuan,
            'jenis_transaksi'         => isset(self::SATUAN_SEWA[$barang->kode_satuan]) ? 'rent' : 'purchase',
            'nama_barang'             => "{$barang->nama} ({$barang->satuan})",
            'harga_satuan'            => (int) $barang->harga,
            'jumlah'                  => 1,
            'lama'                    => 1,
            'subtotal'                => (int) $barang->harga,
        ];

        $this->dispatch('hide-barang-modal');
    }
    public function hapusItem(string $key): void
    {
        unset($this->pesanan[$key]);
    }


    //edit jumlah
    public function tambahQty(string $key): void
    {
        $this->resetErrorBag('pesanan');

        if (! isset($this->pesanan[$key])) {
            return;
        }

        $item = $this->pesanan[$key];

        // if (! $this->stokCukup($item['kode_barang_sewa'], $item['kode_varian_barang_sewa'])) {
        //     $this->addError('pesanan', "Stok {$item['nama_barang']} tidak cukup.");
        //     return;
        // }

        $this->ubahJumlah($key, $item['jumlah'] + 1);
    }

    public function kurangiQty(string $key): void
    {
        $this->resetErrorBag('pesanan');

        // minimal 1, untuk membuang barang pakai tombol Hapus
        if (!isset($this->pesanan[$key]) || $this->pesanan[$key]['jumlah'] <= 1) {
            return;
        }

        $this->ubahJumlah($key, $this->pesanan[$key]['jumlah'] - 1);
    }

    private function ubahJumlah(string $key, int $jumlah): void
    {
        $this->pesanan[$key]['jumlah'] = $jumlah;
        $this->hitung($key);
    }

    //tutp edit jumlah

    public function save(): void
    {
        $this->validate([
            'kode_pengguna' => 'required|exists:pengguna,kode',
            'kodegor' => 'required|exists:gor,kode',
            'pesanan' => 'required|array|min:1',
            'pesanan.*.jenis_transaksi' => 'required|in:rent,purchase',
            'pesanan.*.jumlah' => 'required|integer|min:1',
            'pesanan.*.kode_satuan' => 'required',
            'pesanan.*.lama' => 'required|integer|min:1',
        ], [
            'pesanan.required' => 'Pilih minimal satu barang.',
        ]);


        DB::transaction(function () {
            // $user = auth()->user()?->kode;
            $details = [];
            $dipakai = [];

            foreach ($this->pesanan as $item) {
                $barang = $this->queryHarga()
                    ->where('mh.ref_mbarang', $item['kode_barang_sewa'])
                    ->where('mh.ref_msatbrg', $item['kode_satuan'] ?? null)
                    ->first();

                if (! $barang || $barang->harga <= 0) {
                    throw ValidationException::withMessages([
                        'pesanan' => "{$item['nama_barang']} tidak punya harga untuk GOR/member ini.",
                    ]);
                }

                $harga  = (int) $barang->harga;
                $jumlah = (int) $item['jumlah'];
                $sewa   = isset(self::SATUAN_SEWA[$barang->kode_satuan]);
                $lama   = $sewa ? (int) $item['lama'] : 1;

                $details[] = [
                    'kode_barang_sewa'        => $barang->kode,
                    'kode_varian_barang_sewa' => null,
                    'kode_satuan'             => $barang->kode_satuan,
                    'jenis_transaksi'         => $sewa ? 'rent' : 'purchase',
                    'nama_barang'             => $barang->nama,
                    'harga_satuan'            => $harga,
                    'ref_msatbrg'             => $barang->kode_satuan,
                    'jumlah'                  => $jumlah,
                    'lama'                    => $lama,
                    'subtotal'                => $harga * $jumlah * $lama,
                ];
            }

            $dataHeader = [
                'kode_pengguna' => $this->kode_pengguna,
                'kode_gor' => $this->kodegor,
                'total_harga' => collect($details)->sum('subtotal'),
            ];

            if ($this->kode) {
                $header = Modelpesanbarang::where('kode', $this->kode)->lockForUpdate()->firstOrFail();
                abort_unless($this->bisaDiedit($header), 403);

                $header->update($dataHeader);
                $header->detail_pesanan()->delete(); // diisi ulang oleh foreach di bawah
            } else {
                $header = Modelpesanbarang::create($dataHeader + [
                    'kode' => 'TMP-' . Str::random(20),
                    'tanggal_pesanan' => now()->toDateString(),
                    'status' => 'pending',
                    'void' => false,
                ]);
                $header->update(['kode' => 'PSB-' . str_pad($header->id, 4, '0', STR_PAD_LEFT)]);
            }

            foreach ($details as $detail) {
                $row = Modeldetailpesanbarang::create($detail + [
                    'kode' => 'TMP-' . Str::random(20),
                    'kode_pesanan_barang' => $header->kode,
                ]);
                $row->update(['kode' => 'DPB-' . str_pad($row->id, 4, '0', STR_PAD_LEFT)]);
            }
        });

        $this->resetForm();
        $this->dispatch('hide-transbarang-modal');
        session()->flash('success', 'Pesanan berhasil disimpan');
    }
    //edit data yang tersimpan
    private function bisaDiedit(Modelpesanbarang $data): bool
    {
        return !$data->void && in_array($data->status, ['pending', 'ready'], true);
    }

    public function edit(string $kode): void
    {
        $data = Modelpesanbarang::with('detail_pesanan')->where('kode', $kode)->firstOrFail();
        abort_unless($this->bisaDiedit($data), 403);

        $this->resetForm();
        $this->kode = $data->kode;
        $this->kode_pengguna = $data->kode_pengguna;
        $this->kodegor = $data->kode_gor;

        foreach ($data->detail_pesanan as $d) {
            $key = Str::random(10);

            $this->pesanan[$key] = [
                'key'                     => $key,
                'kode_barang_sewa'        => $d->kode_barang_sewa,
                'kode_varian_barang_sewa' => $d->kode_varian_barang_sewa,
                'kode_satuan'             => $d->ref_msatbrg,
                'jenis_transaksi'         => $d->jenis_transaksi,
                'nama_barang'             => $d->nama_barang,
                'harga_satuan'            => (int) $d->harga_satuan,
                'jumlah'                  => (int) $d->jumlah,
                'lama'                    => (int) ($d->lama ?? 1),
                'subtotal'                => (int) $d->subtotal,
            ];
        }

        $this->dispatch('show-transbarang-modal');
    }
    //tutup edit data tersimpna


    //view detaildata
    #[Computed]
    public function detail()
    {
        if (!$this->detailKode) {
            return null;
        }

        return Modelpesanbarang::with(['gor', 'users', 'detail_pesanan'])
            ->where('kode', $this->detailKode)
            ->first();
    }

    public function detaildata(string $kode): void
    {
        $this->detailKode = $kode;
        $this->dispatch('show-detail-modal');
    }
    //end view detaildata

    public function validasimodal(string $kode): void
    {
        $this->validasiData = $kode;
        $this->dispatch('show-status-modal');
    }
    public function prosesvalidasi(): void
    {
        if (!$this->validasiData) {
            return;
        }
        $data = Modelpesanbarang::where('kode', $this->validasiData)->firstOrFail();
        $data->update(['status' => 'completed']);
        $this->reset('validasiData');
        $this->dispatch('hide-status-modal');
        session()->flash('success', 'Data berhasil di validasi');
    }
    public function render()
    {
        $datapesanan = Modelpesanbarang::with(['gor', 'olahraga', 'users', 'detail_pesanan'])
            ->where(function ($q) {
                $q->where('void', false)
                    ->orWhereNull('void');
            })
            ->when($this->kodestatus, function ($q) {
                $q->where('status', $this->kodestatus);
            })
            ->when($this->search, function ($q) {
                $q->where(function ($s) {
                    $s->where('kode', 'ilike', "%{$this->search}%")
                        ->orWhereHas('users', fn($u) => $u->where('nama', 'ilike', "%{$this->search}%"))
                        ->orWhereHas('gor', fn($g) => $g->where('nama', 'ilike', "%{$this->search}%"));
                });
            })
            ->when($this->caritanggal, function ($q) {
                $q->whereDate('tanggal_pesanan', $this->caritanggal);
            })
            ->latest()
            ->paginate(10);
        return view(
            'livewire.transaksi.transbarang',
            [
                'transbarang' => $datapesanan,
                'member' => Modeldatamember::query()
                    ->select('kode', 'nama')
                    // ->where('validasi', true)
                    ->get(),
                // 'gor' => Modeldatagor::query()
                //     ->select('kode', 'nama')
                //     ->where('validasi', true)
                //     ->where('aktif', true)
                //     ->where(function ($q) {
                //         $q->where('void', false)
                //             ->orWhereNull('void');
                //     })
                // ->get()
            ]

        )
            ->layout('layouts.app');
    }
}
