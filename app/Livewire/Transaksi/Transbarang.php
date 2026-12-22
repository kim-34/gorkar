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
    public $caritanggal=null;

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
        $this->voiddata = $kode;
        $this->dispatch('show-status-modal');
           $this->reset('voiddata');
           session()->flash('success','Data berhasil di void');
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
    $varianTable = (new Modelvarianbarang())->getTable(); // ganti Modelvarian sesuai nama class model Anda

    return Modeldatabarang::query()
        ->leftJoin($varianTable, function ($join) use ($varianTable) {
    $join->on("{$varianTable}.kode_barang_sewa", '=', 'barang_sewa.kode')
        ->where('barang_sewa.punya_varian', true);
        })
        ->select(
            'barang_sewa.kode',
            'barang_sewa.kode_gor',
            'barang_sewa.nama',
            'barang_sewa.stok',
            'barang_sewa.satuan',
            'barang_sewa.satuan',
            'barang_sewa.harga_beli',
            'barang_sewa.harga_sewa',
            "{$varianTable}.kode as varian_kode",
            "{$varianTable}.kode_barang_sewa",
            "{$varianTable}.nama_varian",
            "{$varianTable}.stok as varian_stok",
            "{$varianTable}.harga_sewa AS varian_harga_sewa",
        )
        ->where(function ($q) use ($varianTable) {
            $q->where('barang_sewa.nama', 'like', '%' . $this->cariBarang . '%')
                ->orWhere("{$varianTable}.nama_varian", 'ilike', '%' . $this->cariBarang . '%');
        })
        ->when(filled($this->kodegor), function ($q) {
            $q->where('barang_sewa.kode_gor', $this->kodegor);
        })
        ->orderBy('barang_sewa.nama')
        ->orderBy("{$varianTable}.nama_varian")
        ->paginate(10, pageName: 'caribarangPage');
}
    public function updatingCariBarang(): void
    {
        $this->resetPage(pageName:'caribarangPage');
    }


    public function addchart(string $kodeBarang, string $tipe, ?string $kodeVarian = null): void
{
    abort_unless(in_array($tipe, ['rent', 'purchase'], true), 422);
    $this->resetErrorBag('stok');

    $barang = Modeldatabarang::where('kode', $kodeBarang)->firstOrFail();

    $varian = null;
    if ($barang->punya_varian) {
        if (blank($kodeVarian)) {
            $this->addError('stok', "Varian {$barang->nama} belum tersedia.");
            return;
        }
        $varian = $barang->varians()->where('kode', $kodeVarian)->firstOrFail();
    }

    $harga = (int) ($tipe === 'purchase'
        ? $barang->harga_beli
        : ($varian?->harga_sewa ?? $barang->harga_sewa));

    if ($harga <= 0) {
        $this->addError('stok', "{$barang->nama} tidak tersedia untuk transaksi ini.");
        return;
    }

    $stok = (int) ($varian ? $varian->stok : $barang->stok);
    $sudahDipilih = collect($this->pesanan)
        ->where('kode_barang_sewa', $barang->kode)
        ->where('kode_varian_barang_sewa', $varian?->kode)
        ->sum('jumlah');

    if ($sudahDipilih + 1 > $stok) {
        $this->addError('stok', "Stok {$barang->nama} tidak cukup.");
        return;
    }

    $key = "{$barang->kode}|{$tipe}|{$varian?->kode}";
    $jumlah = ($this->pesanan[$key]['jumlah'] ?? 0) + 1;

    $this->pesanan[$key] = [
        'key'                     => $key,
        'kode_barang_sewa'        => $barang->kode,
        'kode_varian_barang_sewa' => $varian?->kode,
        'jenis_transaksi'         => $tipe,
        'nama_barang'             => $barang->nama . ($varian
            ? " ({$varian->nama_varian})"
            : ($barang->satuan ? " ({$barang->satuan})" : '')),
        'harga_satuan'            => $harga,
        'jumlah'                  => $jumlah,
        'subtotal'                => $harga * $jumlah,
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

    if (!isset($this->pesanan[$key])) {
        return;
    }

    $item = $this->pesanan[$key];
    $kodeVarian = $item['kode_varian_barang_sewa'];

    $stok = (int) ($kodeVarian
        ? Modelvarianbarang::where('kode', $kodeVarian)->value('stok')
        : Modeldatabarang::where('kode', $item['kode_barang_sewa'])->value('stok'));

    // sewa + beli barang yang sama memakai satu stok
    $sudahDipilih = collect($this->pesanan)
        ->where('kode_barang_sewa', $item['kode_barang_sewa'])
        ->where('kode_varian_barang_sewa', $kodeVarian)
        ->sum('jumlah');

    if ($sudahDipilih + 1 > $stok) {
        $this->addError('pesanan', "Stok {$item['nama_barang']} tidak cukup.");
        return;
    }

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
    $this->pesanan[$key]['subtotal'] = $this->pesanan[$key]['harga_satuan'] * $jumlah;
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
    ], [
        'pesanan.required' => 'Pilih minimal satu barang.',
    ]);


    DB::transaction(function () {
        // $user = auth()->user()?->kode;
        $details = [];
        $dipakai = [];

        foreach ($this->pesanan as $item) {
            $barang = Modeldatabarang::where('kode', $item['kode_barang_sewa'])
                ->where('kode_gor', $this->kodegor)
                ->first();

            if (!$barang) {
                throw ValidationException::withMessages([
                    'pesanan' => "{$item['nama_barang']} tidak ada di GOR ini.",
                ]);
            }

            $varian = $barang->punya_varian
                ? $barang->varians()->where('kode', $item['kode_varian_barang_sewa'])->first()
                : null;

            $tipe = $item['jenis_transaksi'];
            $jumlah = (int) $item['jumlah'];
            $harga = (int) ($tipe === 'purchase'
                ? $barang->harga_beli
                : ($varian?->harga_sewa ?? $barang->harga_sewa));

            // sewa + beli barang yang sama memakai satu stok
            $idStok = $barang->kode . '|' . $varian?->kode;
            $dipakai[$idStok] = ($dipakai[$idStok] ?? 0) + $jumlah;
            $stok = (int) ($varian ? $varian->stok : $barang->stok);

            if (($barang->punya_varian && !$varian) || $harga <= 0 || $dipakai[$idStok] > $stok) {
                throw ValidationException::withMessages([
                    'pesanan' => "{$item['nama_barang']} tidak tersedia atau stok kurang.",
                ]);
            }

            $details[] = [
                'kode_barang_sewa' => $barang->kode,
                'kode_varian_barang_sewa' => $varian?->kode,
                'jenis_transaksi' => $tipe,
                'nama_barang' => $item['nama_barang'],
                'harga_satuan' => $harga,
                'jumlah' => $jumlah,
                'subtotal' => $harga * $jumlah,
                // 'useri' => $user,
                // 'useru' => $user,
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
        $key = "{$d->kode_barang_sewa}|{$d->jenis_transaksi}|{$d->kode_varian_barang_sewa}";
        $jumlah = ($this->pesanan[$key]['jumlah'] ?? 0) + (int) $d->jumlah;

        $this->pesanan[$key] = [
            'key' => $key,
            'kode_barang_sewa' => $d->kode_barang_sewa,
            'kode_varian_barang_sewa' => $d->kode_varian_barang_sewa,
            'jenis_transaksi' => $d->jenis_transaksi,
            'nama_barang' => $d->nama_barang,
            'harga_satuan' => (int) $d->harga_satuan,
            'jumlah' => $jumlah,
            'subtotal' => (int) $d->harga_satuan * $jumlah,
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

public function validasimodal(string $kode):void{
    $this->validasiData=$kode;
$this->dispatch('show-status-modal');
}
public function prosesvalidasi():void{
    if(!$this->validasiData){
        return;
    }
    $data=Modelpesanbarang::where('kode',$this->validasiData)->firstOrFail();
    $data->update(['status'=>'completed']);
    $this->reset('validasiData');
    $this->dispatch('hide-status-modal');
    session()->flash('success','Data berhasil di validasi');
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
                $q->where('kode', 'like', '%' . $this->search . '%')
                    ->orWhereHas('users', function ($q2) {
                        $q2->where('nama', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('gor', function ($q3) {
                        $q3->where('nama', 'like', '%' . $this->search . '%');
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
