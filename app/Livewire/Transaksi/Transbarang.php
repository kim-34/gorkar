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

    public $search = '';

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
    }
    public function refreshdata(): void
    {
        $this->resetPage();
    }


    public function resetForm(): void
    {
        $this->reset([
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
    // public function updatedSearch(): void
    // {
    //     $this->resetPage();
    // }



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
        ->leftJoin($varianTable, "{$varianTable}.kode_barang_sewa", '=', 'barang_sewa.kode')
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

    public function addchart(string $kode): void
    {
        $barang = Modeldatabarang::where('kode', $kode)->firstOrFail();

        $this->pesanan[$kode] = [
            'kode' => $barang->kode,
            'nama' => $barang->nama,
            'qty'  => ($this->pesanan[$kode]['qty'] ?? 0) + 1,
            'harga' => $barang->harga_sewa,
            'punya_varian' => $barang->punya_varian,
            'varian_kode' => $barang->punya_varian ? null : null
        ];

        $this->dispatch('hide-barang-modal');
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
            ->latest()
            ->paginate(10);
        return view(
            'livewire.transaksi.transbarang',
            [
                'transbarang' => $datapesanan,
                'member' => Modeldatamember::query()
                    ->select('kode', 'nama')
                    ->where('validasi', true)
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
