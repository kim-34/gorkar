<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Gor</h3>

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
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 1000)" x-show="show" x-transition.opacity.duration.500ms
                class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="row g-2 mb-3 align-items-center justify-content-between">

            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control"
                        placeholder="Cari kode, nama, operasional, atau whatsapp..."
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
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        {{-- <th>Slogan</th>
                        <th>Alamat</th> --}}
                        <th>Operasional</th>
                        <th>Whatsapp</th>
                        {{-- <th>Url</th> --}}
                        {{-- <th>Foto</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datagor as $data)
                        <tr wire:key="datagor-{{ $data->id }}">
                            <td>{{ $datagor->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->nama }}</td>
                            {{-- <td>{{ $data->slogan }}</td>
                            <td>{{ $data->alamat }}</td> --}}
                            <td>{{ $data->jam_operasional }}</td>
                            <td>{{ $data->whatsapp }}</td>
                            {{-- <td>{{ $data->url }}</td> --}}
                            {{-- <td>
                                @if ($data->photo)
                                    <img src="{{ asset('storage/' . $data->photo) }}" alt="Foto" class="img-thumbnail" width="100">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td> --}}
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    <button class="btn btn-sm btn-info" wire:click="showdata({{ $data->id }})"><i
                                            class="bi bi-eye"></i></button>
                                    <button class="btn btn-sm btn-warning" wire:click="edit({{ $data->id }})"><i
                                            class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-danger"
                                        wire:click="voiddatamodal({{ $data->id }})"><i
                                            class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data gor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $datagor->links() }}
    </div>
    <div class="modal fade" id="userModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $gorId ? 'Edit Gor' : 'Tambah Gor' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            wire:model="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            wire:model="email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            wire:model="password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="gorModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $gorId ? 'Edit Gor' : 'Tambah Gor' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kode</label>
                            <input type="text" class="form-control @error('kode') is-invalid @enderror"
                                wire:model="kode">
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
                        <div class="col-12 mb-3">
                            <label class="form-label">Slogan</label>
                            <input type="text" class="form-control @error('slogan') is-invalid @enderror"
                                wire:model="slogan">
                            @error('slogan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea rows="2" class="form-control @error('alamat') is-invalid @enderror" wire:model="alamat"></textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Operasional</label>
                            <input type="text" class="form-control @error('jam_operasional') is-invalid @enderror"
                                wire:model="jam_operasional" placeholder="08.00 - 22.00">
                            @error('jam_operasional')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Whatsapp</label>
                            <input type="text" class="form-control @error('whatsapp') is-invalid @enderror"
                                wire:model="whatsapp">
                            @error('whatsapp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">URL</label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror"
                                wire:model="url" placeholder="https://">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" accept="image/*" wire:key="gambar_utama-{{ $formKey }}"
                                class="form-control @error('gambar_utama') is-invalid @enderror"
                                wire:model="gambar_utama">
                            @error('gambar_utama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text" wire:loading wire:target="gambar_utama">Mengunggah...</div>

                            @if ($gambar_utama && $gambar_utama->isPreviewable())
                                <img src="{{ $gambar_utama->temporaryUrl() }}" alt="Preview"
                                    class="img-thumbnail mt-2" width="150">
                            @elseif ($oldPhoto)
                                <img src="{{ asset('storage/' . $oldPhoto) }}" alt="Foto"
                                    class="img-thumbnail mt-2" width="150">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                        wire:target="save, gambar_utama">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="statusModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($voiddata)
                        <p>Apakah Anda yakin ingin menghapus data ini?</p>
                    @elseif ($validasi)
                        <p>Apakah Anda yakin ingin memvalidasi data ini?</p>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    @if ($voiddata)
                        <button type="button" class="btn btn-danger" wire:click="prosesdelete">
                            Void
                        </button>
                    @elseif ($validasi)
                        <button type="button" class="btn btn-success" wire:click="prosesValidasi">
                            Validasi
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="detailModal" tabindex="-1" wire:ignore.self>

        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Gor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        <div class="row g-3 align-items-start">

                            {{-- Gambar di sebelah kiri --}}
                            <div class="col-md-5">
                                @if ($detail->gambar_utama)
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $detail->gambar_utama) }}"
                                            alt="Foto {{ $detail->nama }}" class="img-fluid rounded shadow-sm w-100"
                                            style="object-fit: cover; max-height: 350px;">
                                    </div>
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="height: 250px;">
                                        <span class="text-muted">Tidak ada gambar</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Data tabel di sebelah kanan --}}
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
                                        <th>Slogan</th>
                                        <td>{{ $detail->slogan ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>{{ $detail->address ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jam Operasional</th>
                                        <td>{{ $detail->jam_operasional ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Whatsapp</th>
                                        <td>{{ $detail->whatsapp ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>URL</th>
                                        <td>
                                            @if ($detail->url)
                                                <a href="{{ $detail->url }}" target="_blank"
                                                    rel="noopener noreferrer">
                                                    {{ $detail->url }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

    </div>
    @script
        <script>
            const gorModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#gorModal'));
            const statusModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#statusModal'));
            const detailModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#detailModal'));

            $wire.on('show-gor-modal', () => gorModal.show());
            $wire.on('hide-gor-modal', () => gorModal.hide());

            $wire.on('show-status-modal', () => statusModal.show());
            $wire.on('hide-status-modal', () => statusModal.hide());

            $wire.on('show-detail-modal', () => detailModal.show());
            $wire.on('hide-detail-modal', () => detailModal.hide());
        </script>
    @endscript
</div>
