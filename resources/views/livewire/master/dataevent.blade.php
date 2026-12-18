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
                    <input type="text" class="form-control" placeholder="Cari kode, Tanggal, Nama event, Deskripsi"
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
                    <tr class="align-middle">
                        <th>No</th>
                        <th>Kode</th>
                        <th>Gor</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Nama event</th>
                        <th>Deskripsi</th>
                        <th>Total Hadiah</th>
                        <th>Di Post</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dataevent as $data)
                        <tr wire:key='dataevent-{{ $data->id }}'>
                            <td>{{ $dataevent->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->gor?->nama }}</td>
                            <td>{{ $data->olahraga?->nama }}</td>
                            <td>{{ $data->tanggal_acara }}</td>
                            <td>{{ $data->judul }}</td>
                            <td>{{ $data->deskripsi }}</td>
                            <td>Rp. {{ number_format($data->total_hadiah, 0, ',', '.') }}</td>
                            <td>{{ $data->validasi == true ? 'Sudah' : 'Belum' }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    @if (!data_get($data, 'validasi'))
                                        <button type="button" class="btn btn-sm btn-success"
                                            wire:click="validasimodal('{{ data_get($data, 'kode') }}')">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-info"
                                        wire:click="detaildata('{{ data_get($data, 'kode') }}')">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    @if (!data_get($data, 'validasi'))
                                        <button type="button" class="btn btn-sm btn-warning"
                                            wire:click="edit('{{ data_get($data, 'kode') }}')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-danger"
                                        wire:click="voidmodal('{{ data_get($data, 'kode') }}')">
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
        {{ $dataevent->links() }}
    </div>

    <div class="modal fade" id="eventModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Event' : 'Tambah Event' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gor</label>
                            <select class="form-select @error('pilkodegor') is-invalid @enderror"
                                wire:model="pilkodegor" required>
                                <option value="">-- Pilih Gor --</option>
                                @foreach ($datagor as $item)
                                    <option value="{{ $item->kode }}" wire:key="gor-{{ $item->kode }}">
                                        {{ $item->kode }} - {{ $item->nama }}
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
                                    <option value="{{ $item->kode }}" wire:key="lapangan-{{ $item->kode }}">
                                        {{ $item->kode }} - {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilkodeolahraga')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Event</label>
                            <input type="date" class="form-control @error('tanggal_acara') is-invalid @enderror"
                                wire:model="tanggal_acara" required>
                            @error('tanggal_acara')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Judul Event</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                wire:model="judul" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" wire:model="deskripsi" rows="3"
                                required></textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Hadiah</label>
                            <input type="number" class="form-control @error('total_hadiah') is-invalid @enderror"
                                wire:model="total_hadiah" required>
                            @error('total_hadiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Biaya Pendaftaran</label>
                            <input type="number"
                                class="form-control @error('biaya_pendaftaran') is-invalid @enderror"
                                wire:model="biaya_pendaftaran" required>
                            @error('biaya_pendaftaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" accept="image/*" wire:key='gambar_poster-{{ $formkey }}'
                                class="form-control @error('gambar_poster') is-invalid @enderror"
                                wire:model='gambar_poster'>
                            @error('gambar_poster')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($gambar_poster && $gambar_poster->isPreviewable())
                                <img src="{{ $gambar_poster->temporaryUrl() }}" alt="Preview"
                                    class="img-thumbnail mt-2" width="150">
                            @elseif ($foto_lama)
                                <img src="{{ asset('storage/' . $foto_lama) }}" alt="Foto"
                                    class="img-thumbnail mt-2" width="150">
                            @endif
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

    <div class="modal fade" id="statusModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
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

    <div class="modal fade" id="detailModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3 align-items-start">
                        <div class="col-md-5">
                            @if ($foto_lama)
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $foto_lama) }}"
                                            alt="Foto {{ $judul }}" class="img-fluid rounded shadow-sm w-100"
                                            style="object-fit: cover; max-height: 350px;">
                                    </div>
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="height: 250px;">
                                        <span class="text-muted">Tidak ada gambar</span>
                                    </div>
                                @endif
                        </div>
                        <div class="col-md-7">
                            @if ($kode)
                                <table class="table table-bordered table-striped mb-0">
                                    <tr>
                                        <th width="35%">Kode event</th>
                                        <td>{{ $kode }}</td>
                                    </tr>
                                    <tr>
                                        <th>Judul</th>
                                        <td>{{ $judul ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>GOR</th>
                                        <td>{{ $pilkodegor ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Lapangan</th>
                                        <td>{{ $pilkodeolahraga ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Hadiah</th>
                                        <td>
                                            {{ $total_hadiah !== null ? 'Rp ' . number_format((float) $total_hadiah, 0, ',', '.') : '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Biaya Pendaftaran</th>
                                        <td>
                                            {{ $biaya_pendaftaran !== null ? 'Rp ' . number_format((float) $biaya_pendaftaran, 0, ',', '.') : '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Di Post</th>
                                        <td>{{ $diterbitkan !== true ? 'Belum Di Posting' : 'Sudah Di Posting' }}</td>
                                    </tr>


                                </table>
                            @else
                                <div class="text-muted text-center py-3">
                                    Data belum dipilih.
                                </div>
                            @endif
                        </div>
                    </div>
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

            $wire.on('show-event-modal', () => getModal('#eventModal')?.show());
            $wire.on('hide-event-modal', () => getModal('#eventModal')?.hide());

            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());

            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());
        </script>
    @endscript

</div>
