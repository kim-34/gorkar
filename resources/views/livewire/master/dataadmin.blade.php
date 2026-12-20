<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Master User</h3>
            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-secondary" wire:click="refreshdata"
                    wire:loading.attr="disabled" wire:target="refreshdata">
                    <span wire:loading.remove wire:target="refreshdata">
                        <i class="bi bi-arrow-clockwise"></i>
                    </span>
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
                    <input type="text" class="form-control" placeholder="Cari kode, nama barang"
                        wire:model.live.debounce.300ms="search">
                </div>
            </div>
            {{-- <div class="col-md-auto">
                <select class="form-select" wire:model.live="kodeolahraga">
                    <option value="">-- Semua Lapangan --</option>
                    @foreach ($datalapangan as $gor)
                        <option value="{{ $gor->kode }}">{{ $gor->nama }}</option>
                    @endforeach
                </select>
            </div> --}}
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Karyawan</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dataadmin as $data)
                        <tr wire:key='dataladm-{{ $data->id }}'>
                            <td>{{ $dataadmin->firstItem() + $loop->index }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->karyawan->nama ?? '-' }}</td>
                            <td>{{ $data->role }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">

                                    <button class="btn btn-sm btn-info"
                                        wire:click="detaildata('{{ $data->kode }}')"><i
                                            class="bi bi-eye"></i></button>

                                    <button class="btn btn-sm btn-warning" wire:click="edit('{{ $data->kode }}')"><i
                                            class="bi bi-pencil"></i></button>


                                    <button type="button" class="btn btn-sm btn-danger"
                                        wire:click="voidmodal('{{ $data->kode }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">Belum ada data lapangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $dataadmin->links() }}
    </div>


    <div class="modal fade" id="adminModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Data Admin' : 'Tambah Data Admin' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                wire:model="nama" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3" x-data="{ show: false }">
                            <label class="form-label">Password @if ($this->kode)
                                    <span class="text-muted fw-normal">(Input jika ingin merubah password)</span>
                                @endif
                            </label>
                            <div class="input-group has-validation">
                                <input :type="show ? 'text' : 'password'"
                                    class="form-control @error('kata_sandi') is-invalid @enderror"
                                    wire:model="kata_sandi">
                                <button type="button" class="btn btn-outline-secondary" @click="show = !show">
                                    <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                                    {{-- <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i> --}}
                                </button>

                                @error('kata_sandi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Karayawan</label>
                            <select
                                class="form-select @error('ref_mkaryawan') is-invalid
                            @enderror"
                                wire:model='ref_mkaryawan' required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach ($datakaryawan as $item)
                                    <option value="{{ $item['nik'] }}" wire:key="karyawan-{{ $item['nik'] }}">
                                        {{ $item['nama'] }}</option>
                                @endforeach
                            </select>
                            @error('ref_mkaryawan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-select @error('pilihrole') is-invalid @enderror" wire:model='pilihrole'
                                required>
                                <option value="">-- Pili Role --</option>
                                @foreach ($datarole as $item)
                                    <option value="{{ $item['kode'] }}" wire:key="role-{{ $item['kode'] }}">
                                        {{ $item['nama'] }}</option>
                                @endforeach
                            </select>
                            @error('pilihrole')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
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
                    <h5 class="modal-title">Detail Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        <table class="table table-bordered table-striped mb-0">

                            <tr>
                                <th>Nama</th>
                                <td>{{ $detail->nama ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nama Karyawan</th>
                                <td>{{ $detail->karyawan->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td>{{ $detail->role ?: '-' }}</td>
                            </tr>

                            {{-- <tr>
                                <th>Harga Beli</th>
                                <td>
                                    {{ $harga_beli !== null ? 'Rp ' . number_format((float) $harga_beli, 0, ',', '.') : '-' }}
                                </td>
                            </tr> --}}

                        </table>
                    @else
                        <div class="text-muted text-center py-3">
                            Data belum dipilih.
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
            const getModal = (selector) => {
                const el = $wire.$el.querySelector(selector);
                return el ? bootstrap.Modal.getOrCreateInstance(el) : null;
            };

            $wire.on('show-admin-modal', () => getModal('#adminModal')?.show());
            $wire.on('hide-admin-modal', () => getModal('#adminModal')?.hide());

            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());

            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());
        </script>
    @endscript

</div>
