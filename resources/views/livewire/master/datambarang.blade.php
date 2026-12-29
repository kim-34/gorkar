<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Master Barang</h3>
            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-secondary" wire:click="refreshdata"
                    wire:loading.attr="disabled" wire:target="refreshdata">
                    <span wire:loading.remove wire:target="refreshdata"><i class="bi bi-arrow-clockwise"></i></span>
                    <span wire:loading wire:target="refreshdata" class="spinner-border spinner-border-sm"></span>
                    Refresh
                </button>
                <button type="button" class="btn btn-primary" wire:click="viewmodaladd">
                    <i class="bi bi-plus-lg"></i> Tambah
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @if (session()->has('success'))
            <div wire:key="alert-{{ now()->timestamp }}" x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 2000)" x-show="show"
                x-transition.opacity.duration.500ms class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-2 mb-3 align-items-center justify-content-between">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari kode, nama barang"
                        wire:model.live.debounce.300ms="search">
                </div>
            </div>
            <div class="col-md-auto">
                <select class="form-select" wire:model.live="filterkategori">
                    <option value="">-- Semua Kategori --</option>
                    @foreach ($datakategori as $kodekat => $namakat)
                        <option value="{{ $kodekat }}">{{ $namakat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Reguler</th>
                        <th>Non Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($databarang as $data)
                        <tr wire:key="barang-{{ $data->id }}">
                            <td>{{ $databarang->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>
                                @if ($data->foto)
                                    <img src="{{ Storage::url($data->foto) }}" alt="{{ $data->Nama }}"
                                        class="img-thumbnail" style="width:56px;height:56px;object-fit:cover">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $data->Nama }}</td>
                            <td>{{ $datajenis[$data->ref_jenisbarang] ?? '-' }}</td>
                            <td>{{ $datakategori[$data->ref_mkategori] ?? '-' }}</td>
                            <td><span class="badge {{ $data->reguler ? 'bg-success' : 'bg-secondary' }}">{{ $data->reguler ? 'Ya' : 'Tidak' }}</span></td>
                            <td><span class="badge {{ $data->nonstok ? 'bg-success' : 'bg-secondary' }}">{{ $data->nonstok ? 'Ya' : 'Tidak' }}</span></td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    <button type="button" class="btn btn-sm btn-info"
                                        wire:click="detaildata('{{ $data->kode }}')"><i class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-sm btn-warning"
                                        wire:click="edit('{{ $data->kode }}')"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        wire:click="voidmodal('{{ $data->kode }}')"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $databarang->links() }}
    </div>

    {{-- Modal Tambah / Edit --}}
    <div class="modal fade" id="barangModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Barang' : 'Tambah Barang' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" maxlength="255" class="form-control @error('nama') is-invalid @enderror"
                                wire:model="nama" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Barang</label>
                            <select class="form-select @error('ref_jenisbarang') is-invalid @enderror"
                                wire:model="ref_jenisbarang" required>
                                <option value="">-- Pilih Jenis --</option>
                                @foreach ($datajenis as $kodejenis => $namajenis)
                                    <option value="{{ $kodejenis }}">{{ $namajenis }}</option>
                                @endforeach
                            </select>
                            @error('ref_jenisbarang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select @error('ref_mkategori') is-invalid @enderror"
                                wire:model="ref_mkategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($datakategori as $kodekat => $namakat)
                                    <option value="{{ $kodekat }}">{{ $namakat }}</option>
                                @endforeach
                            </select>
                            @error('ref_mkategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea rows="3" class="form-control @error('ket') is-invalid @enderror" wire:model="ket"></textarea>
                            @error('ket') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" accept="image/jpeg,image/png,image/webp"
                                wire:key="foto-{{ $formkey }}"
                                class="form-control @error('foto') is-invalid @enderror" wire:model="foto">
                            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div wire:loading wire:target="foto" class="small text-muted mt-1">Mengupload...</div>

                            @if ($foto && !$errors->has('foto'))
                                <img src="{{ $foto->temporaryUrl() }}" alt="Pratinjau" class="img-thumbnail mt-2"
                                    style="max-height:140px">
                            @elseif ($fotolama)
                                <img src="{{ Storage::url($fotolama) }}" alt="Foto saat ini" class="img-thumbnail mt-2"
                                    style="max-height:140px">
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="reguler" wire:model="reguler">
                                <label class="form-check-label" for="reguler">Reguler</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="nonstok" wire:model="nonstok">
                                <label class="form-check-label" for="nonstok">Non Stok</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save,foto">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="statusModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data <strong>{{ $hapuskode }}</strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" wire:click="prosesvoid"
                        wire:loading.attr="disabled" wire:target="prosesvoid">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail --}}
    <div class="modal fade" id="detailModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($detail)
                        <table class="table table-bordered table-striped mb-0">
                            <tr><th width="35%">Kode Barang</th><td>{{ $detail->kode }}</td></tr>
                            <tr><th>Nama</th><td>{{ $detail->Nama }}</td></tr>
                            <tr><th>Jenis Barang</th><td>{{ $datajenis[$detail->ref_jenisbarang] ?? '-' }}</td></tr>
                            <tr><th>Kategori</th><td>{{ $datakategori[$detail->ref_mkategori] ?? '-' }}</td></tr>
                            <tr><th>Keterangan</th><td>{{ $detail->ket ?: '-' }}</td></tr>
                            <tr><th>Reguler</th><td>{{ $detail->reguler ? 'Ya' : 'Tidak' }}</td></tr>
                            <tr><th>Non Stok</th><td>{{ $detail->nonstok ? 'Ya' : 'Tidak' }}</td></tr>
                            <tr>
                                <th>Foto</th>
                                <td>
                                    @if ($detail->foto)
                                        <img src="{{ Storage::url($detail->foto) }}" alt="{{ $detail->Nama }}"
                                            class="img-fluid" style="max-height:240px">
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr><th>Dibuat</th><td>{{ $detail->useri ?: '-' }} ({{ $detail->created_at?->format('d-m-Y H:i') }})</td></tr>
                            <tr><th>Diubah</th><td>{{ $detail->useru ?: '-' }} ({{ $detail->updated_at?->format('d-m-Y H:i') }})</td></tr>
                        </table>
                    @else
                        <div class="text-muted text-center py-3">Data belum dipilih.</div>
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
            const getModal = (selector) => {
                const el = $wire.$el.querySelector(selector);
                return el ? bootstrap.Modal.getOrCreateInstance(el) : null;
            };

            $wire.on('show-barang-modal', () => getModal('#barangModal')?.show());
            $wire.on('hide-barang-modal', () => getModal('#barangModal')?.hide());
            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());
            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());
        </script>
    @endscript
</div>