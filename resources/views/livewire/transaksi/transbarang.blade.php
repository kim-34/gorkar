<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Transaksi Barang</h3>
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
                <select class="form-select" wire:model.live="kodestatus">
                    <option value="">-- Status Pembayaran --</option>
                    @foreach ($status as $gor)
                        <option value="{{ $gor['kode'] }}">{{ $gor['nama'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pesan</th>
                        <th>Customer</th>
                        <th>Gor - Lapangan</th>
                        <th>Total</th>
                        <th>Status Pembayaran</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transbarang as $data)
                        <tr wire:key='transbarang-{{ $data->id }}'>
                            <td>{{ $transbarang->firstItem() + $loop->index }}</td>
                            <td>{{ $data->tanggal_pesanan ?? '-' }}</td>
                            <td>{{ $data->users->nama ?? '-' }}</td>
                            <td>{{ $data->gor->nama ?? '-' }}</td>
                            <td>Rp. {{ number_format($data->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $data->status }}</td>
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
        {{ $transbarang->links() }}
    </div>


    <div class="modal fade" id="transbarang" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-xl modal-dialog-scrollable ">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Transaksi' : 'Tambah Data Transaksi' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Member</label>
                            <select class="form-select" wire:model='kode_pengguna' required>
                                <option value="">-- Pilih Member --</option>
                                @foreach ($member as $data)
                                    <option value="{{ $data->kode }}">{{ $data->nama }}</option>
                                @endforeach

                            </select>
                            @error('kode_pengguna')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gor</label>
                            <select class="form-select @error('kodegor') is-invalid @enderror" wire:model="kodegor"
                                required>
                                <option value="">-- Pilih gor --</option>
                                @foreach ($this->datagor as $data)
                                    <option wire:key="gor-{{ $data->kode }}" value="{{ $data->kode }}">
                                        {{ $data->nama }}</option>
                                @endforeach
                            </select>
                            @error('kodegor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <div>
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <!-- Header + Tombol -->
                                        <div
                                            class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                            <label>Data Barang</label>
                                            <div class="btn-group" role="group" aria-label="Aksi tabel">
                                                <button type="button" class="btn btn-success"
                                                    wire:click="viewdatabarang"><i class="bi bi-plus-lg"></i>Tambah
                                                    Data</button>
                                            </div>
                                        </div>

                                        <!-- Tabel Responsif -->
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover align-middle mb-0">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">Barang</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col" class="text-center">Qty</th>
                                                        <th scope="col" class="text-end">Harga</th>
                                                        <th scope="col" class="text-end">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($pesanan as $data)
                                                        @php
                                                            $kode = data_get($data, 'kode');
                                                            $nama = data_get($data, 'nama');
                                                            $tipe = strtolower(
                                                                (string) data_get($data, 'tipe', 'beli'),
                                                            );
                                                            $qty = (int) data_get($data, 'qty', 1);
                                                            $harga = (int) data_get($data, 'harga', 0);
                                                        @endphp
                                                        <tr
                                                            wire:key="pesanan-{{ $kode }}-{{ $tipe }}">
                                                            <th scope="row">{{ $loop->iteration }}</th>
                                                            <td>{{ $nama }}</td>
                                                            <td>
                                                                <span
                                                                    class="badge {{ $tipe === 'sewa' ? 'text-bg-info' : 'text-bg-primary' }}">
                                                                    {{ ucfirst($tipe) }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center">{{ $qty }}</td>
                                                            <td class="text-end">Rp
                                                                {{ number_format($harga, 0, ',', '.') }}</td>
                                                            <td class="text-end text-nowrap">
                                                                <button type="button" class="btn btn-sm btn-warning"
                                                                    wire:click="editItem('{{ $kode }}', '{{ $tipe }}')">
                                                                    Edit
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-danger"
                                                                    wire:click="hapusItem('{{ $kode }}', '{{ $tipe }}')"
                                                                    wire:confirm="Hapus {{ $nama }} dari daftar pesanan?">
                                                                    Hapus
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center text-muted py-3">
                                                                Belum ada barang di pesanan.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6 mb-3">
                            <h4>Total Pesanan : <span>Rp.xxxx</span></h4>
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

        <div class="modal" id="databarangModal" tabindex="-1" style="background: rgba(0,0,0,.5)"
            x-data="{ open: false }" x-bind:class="{ 'd-block': open }"
            x-on:show-barang-modal.window="open = true; $nextTick(() => $refs.cari.focus())"
            x-on:hide-barang-modal.window="open = false" x-on:keydown.escape.window="open = false"
            x-on:click.self="open = false">

            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Cari Data Barang</h5>
                        {{-- jangan pakai data-bs-dismiss, nanti modal induk ikut tertutup --}}
                        <button type="button" class="btn-close" x-on:click="open = false"></button>
                    </div>

                    <div class="modal-body">
                        <input type="text" class="form-control mb-3" placeholder="Cari nama barang..."
                            x-ref="cari" wire:model.live.debounce.300ms="cariBarang">

                        <div class="list-group">
                            @php $listBarang = $this->databarang; @endphp

                            @forelse ($listBarang as $barang)
                                <div class="list-group-item d-flex justify-content-between align-items-center gap-2"
                                    wire:key="barang-{{ $barang->kode }}-{{ $barang->varian_kode ?? 'no-varian' }}">
                                    <span class="text-truncate">
                                        {{ $barang->nama }}
                                        @if ($barang->nama_varian)
                                            - {{ $barang->nama_varian }}
                                        @endif
                                    </span>

                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">

                                        <small class="text-muted text-nowrap">
                                            ({{ $barang->varian_stok ?? ($barang->stok ?? 0) }}
                                            @if ($barang->satuan)
                                                ,{{ $barang->satuan }}
                                            @endif)
                                        </small>
                                        @if ($barang->punya_varian)
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                wire:click="addchart('{{ $barang->varian_kode }}', 'sewa', '{{ $barang->varian_kode }}')">
                                                Sewa
                                            </button>
                                            <button type="button" class="btn btn-sm btn-primary"
                                                wire:click="addchart('{{ $barang->varian_kode }}', 'beli', '{{ $barang->varian_kode }}')">
                                                Beli
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                wire:click="addchart('{{ $barang->kode }}', 'sewa', '{{ $barang->varian_kode }}')">
                                                Sewa
                                            </button>
                                            <button type="button" class="btn btn-sm btn-primary"
                                                wire:click="addchart('{{ $barang->kode }}', 'beli', '{{ $barang->varian_kode }}')">
                                                Beli
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted">Barang tidak ditemukan</div>
                            @endforelse

                            <div class="mt-2">
                                {{ $listBarang->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    @if ($voiddata)
                        <button type="button" class="btn btn-danger" wire:click="prosesvoid"
                            wire:loading.attr="disabled" wire:target="prosesvoid">
                            Void
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- <div class="modal fade" id='databarangModal' tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" wire:submit='addchart'>
                <div class="modal-header">
                    <h5 class="modal-title">Cari Data Barang</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"></div>
            </form>
        </div>
    </div> --}}



    @script
        <script>
            const getModal = (selector) => {
                const el = $wire.$el.querySelector(selector);
                return el ? bootstrap.Modal.getOrCreateInstance(el) : null;
            };

            $wire.on('show-transbarang-modal', () => getModal('#transbarang')?.show());
            $wire.on('hide-transbarang-modal', () => getModal('#transbarang')?.hide());

            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());

            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());

            // $wire.on('show-barang-modal', () => getModal('#databarangModal')?.hide());
            $wire.on('hide-detail-modal', () => getModal('#detailModal')?.hide());
        </script>
    @endscript

</div>
