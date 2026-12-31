<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Member</h3>

            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-secondary" wire:click="refreshdata"
                    wire:loading.attr="disabled" wire:target="refreshdata">
                    <span wire:loading.remove wire:target="refreshdata">
                        <i class="bi bi-arrow-clockwise"></i>
                    </span>
                    <span wire:loading wire:target="refreshdata" class="spinner-border spinner-border-sm"></span>
                    Refresh
                </button>

                <button type="button" class="btn btn-primary" wire:click="viewaddmodal">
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
                    <input type="text" class="form-control" placeholder="Cari Nama, Email"
                        wire:model.live.debounce.300ms="search">
                </div>
            </div>


        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Telp</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datamember as $data)
                        <tr wire:key="datamember-{{ $data->id }}">
                            <td>{{ $datamember->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->email }}</td>
                            <td>{{ $data->telepon }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    @if ($data->validasi !== true)
                                        <button class="btn btn-sm btn-success"
                                            wire:click="validasimodal('{{ $data->kode }}')"><i
                                                class="bi bi-check"></i></button>
                                    @endif
                                    <button class="btn btn-sm btn-info"
                                        wire:click="detaildata('{{ $data->id }}')"><i
                                            class="bi bi-eye"></i></button>
                                    @if ($data->validasi !== true)
                                        <button class="btn btn-sm btn-warning"
                                            wire:click="edit('{{ $data->id }}')"><i
                                                class="bi bi-pencil"></i></button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-danger"
                                        wire:click="voidmodal('{{ $data->kode }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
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

        {{ $datamember->links() }}
    </div>

    <div class="modal fade" id="memberModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Member' : 'Tambah Member' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                wire:model="nama">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                wire:model="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" rows="2"
                                class="form-control @error('telepon') is-invalid @enderror"
                                wire:model="telepon"></input>
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-6 mb-3" x-data="{ show: false }">
                            <label class="form-label">
                                Kata Sandi
                                @if ($this->kode)
                                    <span class="text-muted fw-normal">(Input jika ingin perubahan)</span>
                                @endif
                            </label>
                            <div class="input-group">
                                <input :type="show ? 'text' : 'password'"
                                    class="form-control @error('kata_sandi') is-invalid @enderror"
                                    wire:model="kata_sandi">
                                <button type="button" class="btn btn-outline-secondary" @click="show = !show"
                                    aria-label="Tampilkan atau sembunyikan kata sandi">
                                    <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                                </button>
                                @error('kata_sandi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Jenis Customer</label>
                            <select class="form-select @error('ref_jeniscust') is-invalid @enderror"
                                wire:model='ref_jeniscust' required>
                                <option value="">-- Pilih Jenis Customer --</option>
                                @foreach ($jeniscust as $item)
                                    <option value="{{ $item->kode }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                            @error('ref_jeniscust')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- <div class="col-12 mb-3">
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
                        </div> --}}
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
                    @elseif ($validasidata)
                        <p>Apakah Anda yakin ingin memvalidasi data ini?</p>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    @if ($voiddata)
                        <button type="button" class="btn btn-danger" wire:click="prosesvoid">
                            Void
                        </button>
                    @elseif ($validasidata)
                        <button type="button" class="btn btn-success" wire:click="prosesvalidasi">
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
                    <h5 class="modal-title">Detail Member</h5>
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
                                        <th>Username</th>
                                        <td>{{ $detail->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $detail->email ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>telepon</th>
                                        <td>{{ $detail->telepon ?: '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Jenis Customer</th>
                                        <td>{{ $detail->jeniscust?->nama }}</td>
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
            const memberModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#memberModal'));
            const statusModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#statusModal'));
            const detailModal = bootstrap.Modal.getOrCreateInstance($wire.$el.querySelector('#detailModal'));

            $wire.on('show-member-modal', () => memberModal.show());
            $wire.on('hide-member-modal', () => memberModal.hide());

            $wire.on('show-status-modal', () => statusModal.show());
            $wire.on('hide-status-modal', () => statusModal.hide());

            $wire.on('show-detail-modal', () => detailModal.show());
            $wire.on('hide-detail-modal', () => detailModal.hide());
        </script>
    @endscript
</div>
