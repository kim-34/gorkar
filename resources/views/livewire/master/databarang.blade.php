<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Master Barang</h3>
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
                        {{-- <th>Lapangan</th> --}}
                        <th>Nama barang</th>
                        <th>Satuan</th>
                        <th>Harga Sewa</th>
                        <th>Harga Beli</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($databarang as $data)
                        <tr wire:key='datalap-{{ $data->id }}'>
                            <td>{{ $databarang->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->gor?->nama }}</td>
                            {{-- <td>{{ $data->olahraga?->nama }}</td> --}}
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->satuan }}</td>
                            <td>Rp. {{ number_format($data->harga_sewa, 0, ',', '.') }}</td>
                            <td>Rp. {{ number_format($data->harga_beli, 0, ',', '.') }}</td>
                            <td>{{ $data->stok }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
                                    @if ($data->validasi == false)
                                        <button class="btn btn-sm btn-success"
                                            wire:click="validasimodal('{{ $data->kode }}')"><i
                                                class="bi bi-check"></i></button>
                                    @endif

                                    <button class="btn btn-sm btn-info"
                                        wire:click="detaildata('{{ $data->kode }}')"><i
                                            class="bi bi-eye"></i></button>
                                    @if ($data->validasi == false)
                                        <button class="btn btn-sm btn-warning"
                                            wire:click="edit('{{ $data->kode }}')"><i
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
                            <td colspan="7" class="text-center">Belum ada data lapangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $databarang->links() }}
    </div>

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

                        <div class="col-md-6 mb-3">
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
                        {{-- <div class="col-6 mb-3">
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

                        </div> --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                wire:model="nama" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <select class="form-select @error('kodesatuan') is-invalid @enderror"
                                wire:model="kodesatuan" required>
                                <option value="">-- Pilih Satuan --</option>
                                @foreach ($datasatuan as $item)
                                    <option value="{{ $item->kode }}" wire:key="datasatuan-{{ $item->kode }}">
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kodesatuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="punyaVarian"
                                    wire:model.live="punya_varian">
                                <label class="form-check-label" for="punyaVarian">
                                    Barang memiliki varian
                                </label>
                            </div>
                        </div> --}}
                        {{-- @if ($punya_varian)
                            <div class="col-12 mb-3">
                                <div class="alert alert-info py-2 mb-0">
                                    Harga sewa dan stok diisi untuk setiap varian.
                                </div>
                            </div>
                            @foreach ($varians as $index => $varian)
                                <div class="col-12 mb-3" wire:key="varian-{{ $index }}">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <strong>Varian {{ $index + 1 }}</strong>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                wire:click="removeVarian({{ $index }})">
                                                Hapus
                                            </button>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <label class="form-label">Nama Varian</label>
                                                <input type="text"
                                                    class="form-control @error('varians.' . $index . '.nama_varian') is-invalid @enderror"
                                                    wire:model="varians.{{ $index }}.nama_varian">
                                                @error('varians.' . $index . '.nama_varian')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <label class="form-label">Harga Sewa</label>
                                                <input type="number" min="0" step="0.01"
                                                    class="form-control @error('varians.' . $index . '.harga_sewa') is-invalid @enderror"
                                                    wire:model="varians.{{ $index }}.harga_sewa">
                                                @error('varians.' . $index . '.harga_sewa')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <label class="form-label">Stok</label>
                                                <input type="number" min="0"
                                                    class="form-control @error('varians.' . $index . '.stok') is-invalid @enderror"
                                                    wire:model="varians.{{ $index }}.stok">
                                                @error('varians.' . $index . '.stok')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @error('varians')
                                <div class="col-12 mb-2 text-danger">{{ $message }}</div>
                            @enderror
                            <div class="col-12 mb-3">
                                <button type="button" class="btn btn-outline-primary" wire:click="addVarian">
                                    <i class="bi bi-plus-lg"></i> Tambah Varian
                                </button>
                            </div>
                        @else --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Sewa</label>
                            <input type="number" min="0" step="0.01"
                                class="form-control @error('harga_sewa') is-invalid @enderror" wire:model="harga_sewa">
                            @error('harga_sewa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- @endif --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Jual</label>
                            <input type="number" min="0" step="0.01"
                                class="form-control @error('harga_beli') is-invalid @enderror"
                                wire:model="harga_beli">
                            @error('harga_beli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" min="0"
                                class="form-control @error('stok') is-invalid @enderror" wire:model="stok">
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror   
                        </div> --}}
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
                    @if ($kode)
                        <table class="table table-bordered table-striped mb-0">
                            <tr>
                                <th width="35%">Kode Barang</th>
                                <td>{{ $kode }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>{{ $nama ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>GOR</th>
                                <td>{{ $pilkodegor ?: '-' }}</td>
                            </tr>
                            {{-- <tr>
                                <th>Lapangan</th>
                                <td>{{ $pilkodeolahraga ?: '-' }}</td>
                            </tr> --}}
                            <tr>
                                <th>Harga Sewa</th>
                                <td>
                                    {{ $harga_sewa !== null ? 'Rp ' . number_format((float) $harga_sewa, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Harga Beli</th>
                                <td>
                                    {{ $harga_beli !== null ? 'Rp ' . number_format((float) $harga_beli, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>{{ $stok ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Satuan</th>
                                <td>{{ $satuan ?: '-' }}</td>
                            </tr>
                            {{-- <tr>
                                <th>Punya Varian</th>
                                <td>
                                    @if ($punya_varian)
                                        <span class="badge bg-success">Ya</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak</span>
                                    @endif
                                </td>
                            </tr> --}}
                        </table>
                        @if ($varians)
                            <h6 class="mt-3">Daftar Varian</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th>Nama Varian</th>
                                            <th>Harga Sewa</th>
                                            <th>Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($varians as $varian)
                                            <tr>
                                                <td>{{ $varian['nama_varian'] }}</td>
                                                <td>Rp {{ number_format((float) $varian['harga_sewa'], 0, ',', '.') }}
                                                </td>
                                                <td>{{ $varian['stok'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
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

            $wire.on('show-barang-modal', () => getModal('#barangModal')?.show());
            $wire.on('hide-barang-modal', () => getModal('#barangModal')?.hide());

            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());

            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());
        </script>
    @endscript

</div>
