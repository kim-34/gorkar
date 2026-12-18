<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Master Lapangan</h3>
            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-secondary" wire:click="refreshdata"
                    wire:loading.attr="disabled" wire:target="refreshdata">
                    <span wire:loading.remove wire:target="refreshdata">
                        <i class="bi bi-arrow-clockwise"></i>
                    </span>
                    <span wire:loading wire:target="refreshdata" class="spinner-border spinner-border-sm"></span>
                    Refresh
                </button>
                <button type="button" class="btn btn-primary" wire:click="viewmodal">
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
                    <input type="text" class="form-control" placeholder="Cari kode, Gor, Lapangan"
                        wire:model.live.debounce.300ms="search">
                </div>
            </div>
            <div class="col-md-auto">
                <select class="form-select" wire:model.live="kodeolahraga">
                    <option value="">-- Semua Lapangan --</option>
                    @foreach ($datalapangan as $gor)
                        <option value="{{ $gor->kode }}">{{ $gor->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Gor</th>
                        <th>Lapangan</th>
                        <th>Jam Operasional</th>
                        <th>Harga Perjam</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datalap as $data)
                        <tr wire:key='datalap-{{ $data->id }}'>
                            <td>{{ $datalap->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->gor?->nama }}</td>
                            <td>{{ $data->olahraga?->nama }}</td>
                            <td>{{ $data->jam_buka }} - {{ $data->jam_tutup }}</td>
                            <td>Rp. {{ number_format($data->harga_per_jam, 0, ',', '.') }}</td>
                            <td>{{ $data->aktif ? 'Aktif' : 'Tidak Aktif' }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    <button class="btn btn-sm btn-success"
                                        wire:click="validasimodal('{{ $data->kode }}')"><i
                                            class="bi bi-check"></i></button>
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
                            <td colspan="7" class="text-center">Belum ada data lapangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $datalap->links() }}
    </div>

    <div class="modal fade" id="lapanganModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Lapangan' : 'Tambah Lapangan' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                wire:model="nama" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gor</label>
                            <select class="form-select @error('pilkodegor') is-invalid @enderror"
                                wire:model="pilkodegor" required>
                                <option value="">-- Pilih Gor --</option>
                                @foreach ($datagor as $item)
                                    <option value="{{ $item->kode }}">{{ $item->kode }} - {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilkodegor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label">Lapangan</label>
                            <select class="form-select @error('pilkodeolahraga') is-invalid @enderror"
                                wire:model="pilkodeolahraga" required>
                                <option value="">-- Pilih Lapangan --</option>
                                @foreach ($datalapangan as $item)
                                    <option value="{{ $item->kode }}">{{ $item->kode }} - {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilkodeolahraga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Perjam</label>
                            <input type="number" class="form-control @error('harga_per_jam') is-invalid @enderror"
                                wire:model="harga_per_jam" required>
                            @error('harga_per_jam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jam Buka</label>
                            <input type="time" class="form-control @error('jam') is-invalid @enderror"
                                wire:model="jam_buka" required>
                            @error('jam_buka')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jam Tutup</label>
                            <input type="time" class="form-control @error('jam') is-invalid @enderror"
                                wire:model="jam_tutup" required>
                            @error('jam_tutup')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label">Status Lapangan</label>
                            <select class="form-select @error('pilkodeolahraga') is-invalid @enderror"
                                wire:model="aktif" required>
                                <option value="">-- Status Lapangan --</option>
                                <option value="true">Aktif</option>
                                <option value="false">Belum Aktif</option>

                            </select>
                            @error('aktif')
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
                    <h5 class="modal-title">Detail Lapangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($kode)
                        <table class="table table-bordered table-striped mb-0">
                            <tr>
                                <th width="35%">Kode Lapangan</th>
                                <td>{{ $kode }}</td>
                            </tr>
                            <tr>
                                <th>Nama Lapangan</th>
                                <td>{{ $nama ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kode GOR</th>
                                <td>{{ $pilkodegor ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kode Olahraga</th>
                                <td>{{ $pilkodeolahraga ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Harga Per Jam</th>
                                <td>
                                    {{ $harga_per_jam !== null ? 'Rp ' . number_format($harga_per_jam, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Jam Operasional</th>
                                <td>{{ ($jam_buka ?: '-') . ' - ' . ($jam_tutup ?: '-') }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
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

            $wire.on('show-lap-modal', () => getModal('#lapanganModal')?.show());
            $wire.on('hide-lap-modal', () => getModal('#lapanganModal')?.hide());

            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());

            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());
        </script>
    @endscript

</div>
