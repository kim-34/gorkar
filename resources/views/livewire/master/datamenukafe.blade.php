<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Menu Café</h3>

            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-secondary" wire:click="refreshdata"
                    wire:loading.attr="disabled" wire:target="refreshdata">
                    <span wire:loading.remove wire:target="refreshdata">
                        <i class="bi bi-arrow-clockwise"></i>
                    </span>
                    <span wire:loading wire:target="refreshdata" class="spinner-border spinner-border-sm"></span>
                    Refresh
                </button>

                <button type="button" class="btn btn-primary" wire:click="createdata">
                    <i class="bi bi-plus-lg"></i> Tambah
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @if (session()->has('success'))
            <div wire:key="flash-{{ uniqid() }}" x-data="{ show: true }" x-init="setTimeout(() => show = false, 2000)" x-show="show"
                x-transition.opacity.duration.500ms class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-2 mb-3 align-items-center justify-content-between">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Cari kode, nama, kategori, atau kode GOR..."
                        wire:model.live.debounce.300ms="search">
                </div>
            </div>

            <div class="col-md-auto">
                <div class="d-flex align-items-center gap-2">
                    <label for="perPage" class="form-label mb-0">Tampilkan</label>
                    <select id="perPage" class="form-select w-auto" wire:model.live="perPage">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span>data</span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>GOR</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datakafe as $data)
                        <tr wire:key="datakafe-{{ $data->id }}">
                            <td>{{ $datakafe->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->gor?->nama ?? $data->kode_gor }}</td>
                            <td>{{ $data->kategori ?: '-' }}</td>
                            <td class="text-end">Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $data->tersedia ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $data->tersedia ? 'Tersedia' : 'Habis' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    <button type="button" class="btn btn-sm btn-info"
                                        wire:click="showdata({{ $data->id }})"><i class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-sm btn-warning"
                                        wire:click="edit({{ $data->id }})"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        wire:click="voiddatamodal({{ $data->id }})"><i
                                            class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $datakafe->links() }}
    </div>

    {{-- Modal tambah / edit --}}
    <div class="modal fade" id="menuModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $menuId ? 'Edit Menu' : 'Tambah Menu' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kode</label>
                            <input type="text" class="form-control @error('kode') is-invalid @enderror"
                                wire:model="kode" placeholder="MNU-006">
                            @error('kode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                wire:model="nama">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">GOR</label>
                            <select class="form-select @error('kode_gor') is-invalid @enderror" wire:model="kode_gor">
                                <option value="">-- Pilih GOR --</option>
                                @foreach ($datagor as $gor)
                                    <option value="{{ $gor->kode }}">{{ $gor->kode }} - {{ $gor->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kode_gor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" class="form-control @error('kategori') is-invalid @enderror"
                                wire:model="kategori" list="daftarKategori">
                            <datalist id="daftarKategori">
                                <option value="Makanan"></option>
                                <option value="Minuman"></option>
                                <option value="Snack"></option>
                            </datalist>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input type="number" min="0" step="any"
                                    class="form-control @error('harga') is-invalid @enderror" wire:model="harga">
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="tersedia"
                                    wire:model="tersedia">
                                <label class="form-check-label" for="tersedia">Tersedia</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" accept="image/*"
                                class="form-control @error('foto') is-invalid @enderror" wire:model="foto"
                                wire:key="foto-{{ $menuId ?? 'baru' }}">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text" wire:loading wire:target="foto">Mengunggah...</div>

                            @if ($foto && $foto->isPreviewable())
                                <img src="{{ $foto->temporaryUrl() }}" alt="Preview" class="img-thumbnail mt-2"
                                    width="150">
                            @elseif ($oldFoto)
                                <img src="{{ asset('storage/' . $oldFoto) }}" alt="Foto"
                                    class="img-thumbnail mt-2" width="150">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                        wire:target="save, foto">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div class="modal fade" id="statusModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @error('delete')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <p class="mb-0">Apakah Anda yakin ingin menghapus data ini?</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" wire:click="prosesdelete"
                        wire:loading.attr="disabled" wire:target="prosesdelete">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal detail --}}
    <div class="modal fade" id="detailModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                @if ($detail->foto)
                                    <img src="{{ asset('storage/' . $detail->foto) }}"
                                        alt="Foto {{ $detail->nama }}" class="img-fluid rounded shadow-sm w-100"
                                        style="object-fit: cover; max-height: 350px;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="height: 250px;">
                                        <span class="text-muted">Tidak ada gambar</span>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-7">
                                <table class="table table-bordered table-striped mb-0">
                                    <tr>
                                        <th width="35%">Kode</th>
                                        <td>{{ $detail->kode }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nama</th>
                                        <td>{{ $detail->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>GOR</th>
                                        <td>{{ $detail->gor?->nama ?? $detail->kode_gor }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kategori</th>
                                        <td>{{ $detail->kategori ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Harga</th>
                                        <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>{{ $detail->tersedia ? 'Tersedia' : 'Habis' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @script
        <script>
            const menuModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#menuModal'));
            const statusModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#statusModal'));
            const detailModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#detailModal'));

            $wire.on('show-menu-modal', () => menuModal.show());
            $wire.on('hide-menu-modal', () => menuModal.hide());

            $wire.on('show-status-modal', () => statusModal.show());
            $wire.on('hide-status-modal', () => statusModal.hide());

            $wire.on('show-detail-modal', () => detailModal.show());
            $wire.on('hide-detail-modal', () => detailModal.hide());
        </script>
    @endscript
</div>
