<?php

namespace App\Livewire\Master;

use App\Models\Masterbarang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Datambarang extends Component
{
    use WithFileUploads, WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Sesuaikan jika nama tabel referensi Anda berbeda
    private const TABEL_JENIS = 'mjenisbarang';
    private const TABEL_KATEGORI = 'mkategori';

    public string $search = '';
    public string $filterkategori = '';

    #[Locked]
    public ?string $kode = null;      // null = tambah, terisi = edit

    public string $nama = '';
    public string $ref_jenisbarang = '';
    public string $ref_mkategori = '';
    public string $ket = '';
    public bool $reguler = false;
    public bool $nonstok = false;

    public $foto = null;              // file baru yang diupload
    #[Locked]
    public string $fotolama = '';
    public int $formkey = 0;           // agar input file ikut kosong saat form direset

    #[Locked]
    public ?string $hapuskode = null;
    #[Locked]
    public ?string $detailkode = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterkategori(): void
    {
        $this->resetPage();
    }

    public function updatedFoto(): void
    {
        $this->validateOnly('foto');
    }

    protected function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'ref_jenisbarang' => ['required', Rule::exists(self::TABEL_JENIS, 'kode')],
            'ref_mkategori' => ['required', Rule::exists(self::TABEL_KATEGORI, 'kode')],
            'ket' => 'nullable|string|max:2000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'reguler' => 'boolean',
            'nonstok' => 'boolean',
        ];
    }

    protected $validationAttributes = [
        'ref_jenisbarang' => 'jenis barang',
        'ref_mkategori' => 'kategori',
        'ket' => 'keterangan',
    ];

    public function refreshdata(): void
    {
        $this->reset('search', 'filterkategori');
        $this->resetPage();
    }

    private function resetForm(): void
    {
        $this->reset('kode', 'nama', 'ref_jenisbarang', 'ref_mkategori', 'ket', 'reguler', 'nonstok', 'foto', 'fotolama');
        $this->resetValidation();
        $this->formkey++;
    }

    public function viewmodaladd(): void
    {
        $this->resetForm();
        $this->dispatch('show-barang-modal');
    }

    public function edit(string $kode): void
    {
        $this->resetForm();
        $barang = Masterbarang::where('kode', $kode)->firstOrFail();

        $this->kode = $barang->kode;
        $this->nama = $barang->Nama;
        $this->ref_jenisbarang = $barang->ref_jenisbarang;
        $this->ref_mkategori = $barang->ref_mkategori;
        $this->ket = $barang->ket;
        $this->fotolama = $barang->foto;
        $this->reguler = $barang->reguler;
        $this->nonstok = $barang->nonstok;

        $this->dispatch('show-barang-modal');
    }

    public function save(): void
    {
        $this->validate();

        // Sesuaikan jika kolom kode admin Anda berbeda
        $user = (string) auth('admin')->user()?->kode;
        $fotobaru = $this->foto?->store('barang', 'public');

        $data = [
            'Nama' => trim($this->nama),
            'ref_jenisbarang' => $this->ref_jenisbarang,
            'ref_mkategori' => $this->ref_mkategori,
            'ket' => $this->ket,                        // kolom NOT NULL, simpan '' jika kosong
            'foto' => $fotobaru ?: $this->fotolama,
            'reguler' => $this->reguler,
            'nonstok' => $this->nonstok,
            'useru' => $user,
        ];

        if ($this->kode) {
            Masterbarang::where('kode', $this->kode)->firstOrFail()->update($data);

            if ($fotobaru && $this->fotolama) {
                Storage::disk('public')->delete($this->fotolama);
            }
            $pesan = 'Data barang berhasil diubah.';
        } else {
            DB::transaction(function () use ($data, $user) {
                Masterbarang::create($data + ['kode' => $this->buatKode(), 'useri' => $user]);
            }, 3);
            $pesan = 'Data barang berhasil ditambahkan.';
        }

        $this->resetForm();
        session()->flash('success', $pesan);
        $this->dispatch('hide-barang-modal');
    }

    // Format: BRG-00001
    private function buatKode(): string
    {


        return 'BRG-' . Str::random(6);
    }

    public function detaildata(string $kode): void
    {
        $this->detailkode = $kode;
        $this->dispatch('show-detail-modal');
    }

    public function voidmodal(string $kode): void
    {
        $this->hapuskode = $kode;
        $this->dispatch('show-status-modal');
    }

    public function prosesvoid(): void
    {
        $barang = Masterbarang::where('kode', $this->hapuskode)->firstOrFail();
        // $foto = $barang->foto;
        $barang->update(['void' => true]);

        // if ($foto) {
        //     Storage::disk('public')->delete($foto);
        // }

        $this->reset('hapuskode', 'detailkode');
        session()->flash('success', 'Data barang berhasil dihapus.');
        $this->dispatch('hide-status-modal');
    }

    public function render()
    {
        $databarang = Masterbarang::query()
            ->when(function ($q) {
                $q->where('void', false)
                    ->orWherenull('void');
            })
            ->when($this->search !== '', function ($q) {
                $q->where(fn($w) => $w
                    ->where('kode', 'like', "%{$this->search}%")
                    ->orWhere('Nama', 'like', "%{$this->search}%"));
            })
            ->when($this->filterkategori !== '', fn($q) => $q->where('ref_mkategori', $this->filterkategori))
            ->orderBy('kode')
            ->paginate(10);

        return view('livewire.master.datambarang', [
            'databarang' => $databarang,
            'datajenis' => DB::table(self::TABEL_JENIS)->orderBy('nama')->pluck('nama', 'kode'),
            'datakategori' => DB::table(self::TABEL_KATEGORI)->orderBy('nama')->pluck('nama', 'kode'),
            'detail' => $this->detailkode ? Masterbarang::where('kode', $this->detailkode)->first() : null,
        ]);
    }
}
