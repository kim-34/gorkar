<?php

namespace App\Livewire\Transaksi;

use App\Models\Modeldatabarang;
use App\Models\Modeldatagor;
use App\Models\Modeldatalapangan;
use App\Models\Modeldatamember;
use App\Models\Modelpesanbarang;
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
        return Modeldatabarang::query()
            ->select('kode', 'nama')
            ->where('nama', 'like', '%' . $this->cariBarang . '%')
            ->paginate(2);
    }

    public function addchart(string $kode): void
    {
        $barang = Modeldatabarang::where('kode', $kode)->firstOrFail();

        $this->pesanan[$kode] = [
            'kode' => $barang->kode,
            'nama' => $barang->nama,
            'qty'  => ($this->pesanan[$kode]['qty'] ?? 0) + 1,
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
