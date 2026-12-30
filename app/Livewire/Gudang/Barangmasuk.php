<?php

namespace App\Livewire\Gudang;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
class Barangmasuk extends Component

{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $caritanggal = '';
    public $kodestatus = '';
    public $cariBarang = '';

    public $kode = null;
    public $kodegor = '';
    public $kodegudang = '';
    public $items = [];

    public $aksi = null;      // 'validasi' | 'void'
    public $kodeAksi = null;
    public $kodeDetail = null;

    public function updated($property)
    {
        if (in_array($property, ['search', 'caritanggal', 'kodestatus'])) {
            $this->resetPage();
        }
        if ($property === 'cariBarang') {
            $this->resetPage('barangPage');
        }
    }

    public function refreshdata()
    {
        $this->reset('search', 'caritanggal', 'kodestatus');
        $this->resetPage();
    }

    public function resetTanggal()
    {
        $this->reset('caritanggal');
        $this->resetPage();
    }

    private function resetInput()
    {
        $this->reset('kode', 'kodegor', 'kodegudang', 'items', 'cariBarang');
        $this->resetValidation();
    }

    public function viewmodaladd()
    {
        $this->resetInput();
        $this->dispatch('show-gudangin-modal');
    }

    public function viewdatabarang()
    {
        $this->reset('cariBarang');
        $this->resetPage('barangPage');
        $this->dispatch('show-barang-modal');
    }

    #[Computed]
    public function datagor()
    {
        return DB::table('gor')->orderBy('nama')->get(['kode', 'nama']);
    }

    #[Computed]
    public function datagudang()
    {
        return DB::table('m_mgudang')->orderBy('nama')->get(['kode', 'nama']);
    }

    #[Computed]
    public function databarang()
    {
        return DB::table('mbarang')
            ->when($this->cariBarang, fn ($q) => $q->where('nama', 'like', "%{$this->cariBarang}%"))
            ->orderBy('nama')
            ->paginate(8, ['*'], 'barangPage');
    }

    // pilihan satuan untuk barang yang ada di form, dikelompokkan per kode barang
    #[Computed]
    public function datasatuan()
    {
        return DB::table('msatbrg')
            ->whereIn('ref_mbarang', array_column($this->items, 'ref_brg'))
            ->orderBy('urutan')
            ->get(['kode', 'nama', 'ref_mbarang'])
            ->groupBy('ref_mbarang');
    }

    public function addItem($kodeBarang)
    {
        $this->resetValidation();

        $barang = DB::table('mbarang')->where('kode', $kodeBarang)->first();
        if (! $barang) {
            return;
        }

        // satuan default, kalau tidak ada ambil urutan pertama
        $satuan = DB::table('msatbrg')
            ->where('ref_mbarang', $barang->kode)
            ->orderByDesc('def')
            ->orderBy('urutan')
            ->value('kode');

        if (! $satuan) {
            $this->addError('mbarang', "Satuan untuk {$barang->nama} belum ada.");
            return;
        }

        foreach ($this->items as $i => $item) {
            if ($item['ref_brg'] === $barang->kode && $item['ref_satbrg'] === $satuan) {
                $this->items[$i]['jumlah'] = (int) $item['jumlah'] + 1;
                return;
            }
        }

        $this->items[] = [
            'key' => uniqid(),
            'id' => null,
            'ref_brg' => $barang->kode,
            'nama' => $barang->nama,
            'ref_satbrg' => $satuan,
            'jumlah' => 1,
        ];
    }

    public function hapusItem($key)
    {
        $this->items = array_values(array_filter($this->items, fn ($i) => $i['key'] !== $key));
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate([
            'kodegor' => 'required|exists:gor,kode',
            'kodegudang' => 'required|exists:m_mgudang,kode',
            'items' => 'required|array|min:1',
            'items.*.ref_brg' => 'required|exists:mbarang,kode',
            'items.*.ref_satbrg' => ['required', function ($attribute, $value, $fail) {
                $i = explode('.', $attribute)[1];
                $brg = $this->items[$i]['ref_brg'];

                $cocok = DB::table('msatbrg')
                    ->where('kode', $value)
                    ->where('ref_mbarang', $brg)
                    ->exists();

                if (! $cocok) {
                    $fail('Satuan tidak sesuai dengan barang.');
                    return;
                }

                $sama = collect($this->items)
                    ->where('ref_brg', $brg)
                    ->where('ref_satbrg', $value);

                if ($sama->count() > 1) {
                    $fail('Barang dengan satuan ini sudah ada.');
                }
            }],
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            'kodegor.required' => 'GOR wajib dipilih.',
            'kodegudang.required' => 'Gudang wajib dipilih.',
            'items.required' => 'Tambahkan minimal satu barang.',
            'items.*.ref_satbrg.required' => 'Satuan wajib dipilih.',
            'items.*.jumlah.required' => 'Jumlah wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah harus berupa angka.',
            'items.*.jumlah.min' => 'Jumlah minimal 1.',
        ]);

        $user = auth('admin')->user()?->kode;

        DB::transaction(function () use ($user) {
            if ($this->kode) {
                // kunci data, pastikan masih boleh diedit
                $header = $this->terbuka($this->kode)->lockForUpdate()->first();
                abort_if(! $header, 403, 'Data sudah divalidasi atau di-void.');

                $kode = $this->kode;
                DB::table('m_xgudangin')->where('kode', $kode)->update([
                    'ref_magen' => $this->kodegor,
                    'ref_gudang' => $this->kodegudang,
                    'useru' => $user,
                    'updated_at' => now(),
                ]);
            } else {
                $kode = $this->buatKode();
                DB::table('m_xgudangin')->insert([
                    'kode' => $kode,
                    'tgl' => today(),
                    'ref_magen' => $this->kodegor,
                    'ref_gudang' => $this->kodegudang,
                    'validasi' => false,
                    'void' => false,
                    'useri' => $user,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // hapus baris yang dibuang dari form
            DB::table('m_xgudangind')
                ->where('ref_gudangin', $kode)
                ->whereNotIn('id', array_filter(array_column($this->items, 'id')))
                ->delete();

            foreach ($this->items as $item) {
                $data = [
                    'ref_brg' => $item['ref_brg'],
                    'ref_satbrg' => $item['ref_satbrg'],
                    'jumlah' => $item['jumlah'],
                    'updated_at' => now(),
                ];

                if ($item['id']) {
                    DB::table('m_xgudangind')
                        ->where('id', $item['id'])
                        ->where('ref_gudangin', $kode)
                        ->update($data + ['useru' => $user]);
                } else {
                    DB::table('m_xgudangind')->insert($data + [
                        'ref_gudangin' => $kode,
                        'useri' => $user,
                        'created_at' => now(),
                    ]);
                }
            }
        });

        session()->flash('success', 'Data berhasil disimpan.');
        $this->dispatch('hide-gudangin-modal');
        $this->resetInput();
    }

    private function buatKode()
    {
        $prefix = 'GIN-'.Str::random(6);

        return $prefix ;
    }

    // data yang belum divalidasi dan belum di-void
    private function terbuka($kode)
    {
        return DB::table('m_xgudangin')
            ->where('kode', $kode)
            ->where(fn ($q) => $q->where('validasi', false)->orWhereNull('validasi'))
            ->where(fn ($q) => $q->where('void', false)->orWhereNull('void'));
    }

    private function detailItems($kode)
    {
        return DB::table('m_xgudangind as d')
            ->leftJoin('mbarang as b', 'b.kode', '=', 'd.ref_brg')
            ->leftJoin('msatbrg as s', 's.kode', '=', 'd.ref_satbrg')
            ->where('d.ref_gudangin', $kode)
            ->orderBy('d.id')
            ->get(['d.id', 'd.ref_brg', 'd.ref_satbrg', 'd.jumlah', 'b.nama', 's.nama as nama_satuan']);
    }

    public function edit($kode)
    {
        $header = $this->terbuka($kode)->first();
        if (! $header) {
            return;
        }

        $this->resetInput();
        $this->kode = $header->kode;
        $this->kodegor = $header->ref_magen;
        $this->kodegudang = $header->ref_gudang ?? '';
        $this->items = $this->detailItems($kode)->map(fn ($d) => [
            'key' => uniqid(),
            'id' => $d->id,
            'ref_brg' => $d->ref_brg,
            'nama' => $d->nama ?? $d->ref_brg,
            'ref_satbrg' => $d->ref_satbrg,
            'jumlah' => $d->jumlah,
        ])->all();

        $this->dispatch('show-gudangin-modal');
    }

    public function konfirmasi($aksi, $kode)
    {
        $this->aksi = $aksi;
        $this->kodeAksi = $kode;
        $this->dispatch('show-status-modal');
    }

    public function proses()
    {
        $user = auth('admin')->user()?->kode;

        if ($this->aksi === 'validasi') {
            $hasil = $this->terbuka($this->kodeAksi)->update([
                'validasi' => true,
                'tglvalid' => today(),
                'useru' => $user,
                'updated_at' => now(),
            ]);
            $pesan = 'Data berhasil divalidasi.';
        } elseif ($this->aksi === 'void') {
            $hasil = DB::table('m_xgudangin')
                ->where('kode', $this->kodeAksi)
                ->where(fn ($q) => $q->where('void', false)->orWhereNull('void'))
                ->update([
                    'void' => true,
                    'tglvoid' => today(),
                    'useru' => $user,
                    'updated_at' => now(),
                ]);
            $pesan = 'Data berhasil di-void.';
        } else {
            return;
        }

        if ($hasil) {
            session()->flash('success', $pesan);
        }
        $this->dispatch('hide-status-modal');
        $this->reset('aksi', 'kodeAksi');
    }

    public function detaildata($kode)
    {
        $this->kodeDetail = $kode;
        $this->dispatch('show-detail-modal');
    }

    #[Computed]
    public function detail()
    {
        if (! $this->kodeDetail) {
            return null;
        }

        $header = DB::table('m_xgudangin as h')
            ->leftJoin('gor as g', 'g.kode', '=', 'h.ref_magen')
            ->leftJoin('m_mgudang as gd', 'gd.kode', '=', 'h.ref_gudang')
            ->where('h.kode', $this->kodeDetail)
            ->first(['h.*', 'g.nama as nama_gor', 'gd.nama as nama_gudang']);

        if ($header) {
            $header->items = $this->detailItems($header->kode);
        }

        return $header;
    }

    public function render()
    {
        $barangmasuk = DB::table('m_xgudangin as h')
            ->leftJoin('gor as g', 'g.kode', '=', 'h.ref_magen')
            ->leftJoin('m_mgudang as gd', 'gd.kode', '=', 'h.ref_gudang')
            ->select('h.*', 'g.nama as nama_gor', 'gd.nama as nama_gudang')
            ->selectSub(
                DB::table('m_xgudangind')
                    ->selectRaw('COALESCE(SUM(jumlah), 0)')
                    ->whereColumn('ref_gudangin', 'h.kode'),
                'total_qty'
            )
            ->when($this->search, fn ($q) => $q->where(fn ($w) => $w
                ->where('h.kode', 'like', "%{$this->search}%")
                ->orWhere('g.nama', 'like', "%{$this->search}%")
                ->orWhere('gd.nama', 'like', "%{$this->search}%")))
            ->when($this->caritanggal, fn ($q) => $q->whereDate('h.tgl', $this->caritanggal))
            ->when($this->kodestatus === 'void', fn ($q) => $q->where('h.void', true))
            ->when($this->kodestatus === 'valid', fn ($q) => $q->where('h.validasi', true)
                ->where(fn ($w) => $w->where('h.void', false)->orWhereNull('h.void')))
            ->when($this->kodestatus === 'pending', fn ($q) => $q
                ->where(fn ($w) => $w->where('h.validasi', false)->orWhereNull('h.validasi'))
                ->where(fn ($w) => $w->where('h.void', false)->orWhereNull('h.void')))
            ->orderByDesc('h.id')
            ->paginate(10);
        return view('livewire.gudang.barangmasuk',compact('barangmasuk'));
    }
}
