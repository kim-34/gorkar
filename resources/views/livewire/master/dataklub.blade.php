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
                <select class="form-select" wire:model.live="kode_gor">
                    <option value="">-- Semua Lapangan --</option>
                    @foreach ($datagor as $gor)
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
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Jadwal</th>
                        <th>Iuran</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dataklub as $data)
                        <tr wire:key='dataklub-{{ $data->id }}'>
                            <td>{{ $dataklub->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->gor?->nama }}</td>
                            <td>{{ $data->olahraga?->nama }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->tingkat }}</td>
                            <td>{{ $data->jadwal }}</td>
                            <td>Rp. {{ number_format($data->iuran_bulanan, 0, ',', '.') }}</td>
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
        {{ $dataklub->links() }}
    </div>

    <div class="modal fade" id="eventModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Klub' : 'Tambah Klub' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">GOR</label>
                            <select class="form-select @error('pilkodegor') is-invalid @enderror"
                                wire:model.live="pilkodegor" required>
                                <option value="">-- Pilih GOR --</option>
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

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Lapangan / Olahraga</label>
                            <select class="form-select @error('pilkodeolahraga') is-invalid @enderror"
                                wire:model="pilkodeolahraga" required>
                                <option value="">-- Pilih Lapangan --</option>
                                @foreach ($datalapangan as $item)
                                    <option value="{{ $item->kode }}" wire:key="lapangan-{{ $item->kode }}">
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pilkodeolahraga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tingkat</label>
                            <input type="text" class="form-control @error('tingkat') is-invalid @enderror"
                                wire:model="tingkat" placeholder="Contoh: Pemula / Menengah / Pro" required>
                            @error('tingkat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Klub</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                wire:model="nama" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jadwal</label>
                            <input type="text" class="form-control @error('jadwal') is-invalid @enderror"
                                wire:model="jadwal" placeholder="Contoh: Senin & Kamis, 19.00 WIB" required>
                            @error('jadwal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Iuran Bulanan</label>
                            <input type="number" min="0"
                                class="form-control @error('iuran_bulanan') is-invalid @enderror"
                                wire:model="iuran_bulanan" required>
                            @error('iuran_bulanan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kuota</label>
                            <input type="number" min="0"
                                class="form-control @error('kuota') is-invalid @enderror" wire:model="kuota" required>
                            @error('kuota')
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

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" accept="image/*" wire:key="foto-{{ $formkey }}"
                                class="form-control @error('foto') is-invalid @enderror" wire:model="foto">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($foto && $foto->isPreviewable())
                                <img src="{{ $foto->temporaryUrl() }}" alt="Preview" class="img-thumbnail mt-2"
                                    width="150">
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
                    @if ($detail)
                        <div class="row g-3 align-items-start">
                            <div class="col-md-5">
                                @if ($detail->foto)
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $this->detail->foto) }}"
                                            alt="Foto {{ $nama }}" class="img-fluid rounded shadow-sm w-100"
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
                                @if ($detail)
                                    <table class="table table-bordered table-striped mb-0">
                                        <tr>
                                            <th width="35%">Kode</th>
                                            <td>{{ $detail->kode }}</td>
                                        </tr>
                                        <tr>
                                            <th>Gor</th>
                                            <td>{{ $detail->gor->nama }}</td>
                                        </tr>
                                        <tr>
                                            <th>Lapangan</th>
                                            <td>{{ $detail->olahraga->nama }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nama Klub</th>
                                            <td>{{ $detail->nama }}</td>
                                        </tr>
                                        <tr>
                                            <th>Kategori</th>
                                            <td>
                                                {{ $detail->tingkat }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Jadwal</th>
                                            <td>
                                                {{ $detail->jadwal }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Kuota</th>
                                            <td>
                                                {{ $detail->kuota }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Iuran Bulanan</th>
                                            <td>
                                                {{ $detail->iuran_bulanan !== null ? 'Rp ' . number_format($detail->iuran_bulanan, 0, ',', '.') : '-' }}
                                            </td>
                                        </tr>


                                    </table>
                                @else
                                    <div class="text-muted text-center py-3">
                                        Data belum dipilih.
                                    </div>
                                @endif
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
            const getModal = (selector) => {
                const el = $wire.$el.querySelector(selector);
                return el ? bootstrap.Modal.getOrCreateInstance(el) : null;
            };

            $wire.on('show-klub-modal', () => getModal('#eventModal')?.show());
            $wire.on('hide-klub-modal', () => getModal('#eventModal')?.hide());

            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());

            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());
        </script>
    @endscript

</div>
