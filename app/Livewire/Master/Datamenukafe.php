<?php

namespace App\Livewire\Master;

use App\Models\Modeldatagor;
use App\Models\Modelmenukafe;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Datamenukafe extends Component
{
     use WithFileUploads, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public int $perPage = 10;

    public ?int $menuId = null;
    public ?int $deleteId = null;
    public ?Modelmenukafe $detail = null;

    public $kode = '';
    public $kode_gor = '';
    public $nama = '';
    public $kategori = '';
    public $harga = '';
    public bool $tersedia = true;
    public $foto;
    public ?string $oldFoto = null;

    protected function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:30', Rule::unique('menu_kafe', 'kode')->ignore($this->menuId)],
            'kode_gor' => ['required', Rule::exists('gor', 'kode')],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'tersedia' => ['boolean'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function refreshdata(): void
    {
        $this->reset('search', 'perPage');
        $this->resetPage();
    }

    private function resetForm(): void
    {
        $this->reset('menuId', 'kode', 'kode_gor', 'nama', 'kategori', 'harga', 'tersedia', 'foto', 'oldFoto');
        $this->resetValidation();
    }

    public function createdata(): void
    {
        $this->resetForm();
        $this->dispatch('show-menu-modal');
    }

    public function edit(int $id): void
    {
        $this->resetForm();
        $menu = Modelmenukafe::findOrFail($id);

        $this->menuId = $menu->id;
        $this->kode = $menu->kode;
        $this->kode_gor = $menu->kode_gor;
        $this->nama = $menu->nama;
        $this->kategori = $menu->kategori;
        $this->harga = $menu->harga;
        $this->tersedia = $menu->tersedia;
        $this->oldFoto = $menu->foto;

        $this->dispatch('show-menu-modal');
    }

    public function save(): void
    {
        $data = $this->validate();
        // $pengguna = auth()->user()?->kode ?? 'SYSTEM'; // sesuaikan dengan kolom kode pengguna

        // $menu = $this->menuId ? Modelmenukafe::findOrFail($this->menuId) : new Modelmenukafe(['useri' => $pengguna]);
        $menu=Modelmenukafe::findOrFail($this->menuId);
        $fotoLama = $menu->foto;

        if ($this->foto) {
            $data['foto'] = $this->foto->store('menu-kafe', 'public');
        } else {
            unset($data['foto']);
        }

        $data['kategori'] = $data['kategori'] ?: null;
        // $data['user'] = $pengguna;

        $menu->fill($data)->save();

        if ($this->foto && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        session()->flash('success', $this->menuId ? 'Menu berhasil diubah.' : 'Menu berhasil ditambahkan.');
        $this->resetForm();
        $this->dispatch('hide-menu-modal');
    }

    public function showdata(int $id): void
    {
        $this->detail = Modelmenukafe::with('gor')->findOrFail($id);
        $this->dispatch('show-detail-modal');
    }

    public function voiddatamodal(int $id): void
    {
        $this->deleteId = $id;
        $this->resetErrorBag();
        $this->dispatch('show-status-modal');
    }

    public function prosesdelete(): void
    {
        $menu = Modelmenukafe::findOrFail($this->deleteId);

        try {
            $menu->delete();
        } catch (QueryException $e) {
            report($e);
            $this->addError('delete', 'Menu tidak bisa dihapus, kemungkinan sudah dipakai di pesanan.');

            return;
        }

        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        $this->reset('deleteId', 'detail');
        session()->flash('success', 'Menu berhasil dihapus.');
        $this->dispatch('hide-status-modal');
    }
    public function render()
    {
        $datamenu = Modelmenukafe::with('gor')
            ->when($this->search, function ($query) {
                $cari = '%' . $this->search . '%';

                $query->where(function ($q) use ($cari) {
                    $q->where('kode', 'like', $cari)
                        ->orWhere('nama', 'like', $cari)
                        ->orWhere('kategori', 'like', $cari)
                        ->orWhere('kode_gor', 'like', $cari);
                });
            })
            ->orderBy('kode')
            ->paginate($this->perPage);
        return view('livewire.master.datamenukafe',[
            'datakafe'=>$datamenu,
             'datagor' => Modeldatagor::orderBy('nama')->get(['kode', 'nama']),
        ]);
    }
}
