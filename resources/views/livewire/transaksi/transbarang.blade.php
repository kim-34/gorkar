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
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="input-group w-auto">
                        <input type="date" class="form-control" wire:model.live="caritanggal"
                            aria-label="Cari tanggal">
                        @if ($caritanggal)
                            <button type="button" class="btn btn-outline-secondary" wire:click="resetTanggal"
                                title="Hapus tanggal">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        @endif
                    </div>
                    <select class="form-select w-auto" wire:model.live="kodestatus">
                        <option value="">-- Status Pembayaran --</option>
                        @foreach ($status as $gor)
                            <option value="{{ $gor['kode'] }}">{{ $gor['nama'] }}</option>
                        @endforeach
                    </select>


                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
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
                            <td>{{ $data->kode ?? '-' }}</td>
                            <td>{{ $data->tanggal_pesanan ?? '-' }}</td>
                            <td>{{ $data->users->nama ?? '-' }}</td>
                            <td>{{ $data->gor->nama ?? '-' }}</td>
                            <td>Rp. {{ number_format($data->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $data->status }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">

                                    @if (in_array($data->status, ['pending', 'ready']))
                                        <button type="button" class="btn btn-sm btn-success"
                                            wire:click="validasimodal('{{ $data->kode }}')" title="Validasi"><i
                                                class="bi bi-check"></i></button>
                                    @endif
                                    <button class="btn btn-sm btn-info" wire:click="detaildata('{{ $data->kode }}')"
                                        title="View"><i class="bi bi-eye"></i></button>

                                    @if (in_array($data->status, ['pending', 'ready']))
                                        <button class="btn btn-sm btn-warning"
                                            wire:click="edit('{{ $data->kode }}')"title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    @endif


                                    <button type="button" class="btn btn-sm btn-danger"
                                        wire:click="voidmodal('{{ $data->kode }}')" title="Void">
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
                            <select class="form-select @error('kodegor') is-invalid @enderror" wire:model.live="kodegor"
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

                                        @error('pesanan')
                                            <div class="alert alert-danger py-2">{{ $message }}</div>
                                        @enderror
                                        @error('pesanan.*')
                                            <div class="alert alert-danger py-2">{{ $message }}</div>
                                        @enderror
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
                                                        <th scope="col" class="text-end">Lama</th>
                                                        <th scope="col" class="text-end">Qty</th>
                                                        <th scope="col" class="text-end">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($pesanan as $item)
                                                        <tr wire:key="pesanan-{{ $item['key'] }}">
                                                            <th scope="row">{{ $loop->iteration }}</th>
                                                            <td>{{ $item['nama_barang'] }}</td>
                                                            <td>
                                                                <span
                                                                    class="badge {{ $item['jenis_transaksi'] === 'rent' ? 'text-bg-info' : 'text-bg-primary' }}">
                                                                    {{ $item['jenis_transaksi'] === 'rent' ? 'Sewa' : 'Beli' }}
                                                                </span>
                                                            </td>
                                                            <td class="text-center text-nowrap">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-secondary"
                                                                    wire:click="kurangiQty('{{ $item['key'] }}')"
                                                                    @disabled($item['jumlah'] <= 1)>−</button>

                                                                <span class="mx-2">{{ $item['jumlah'] }}</span>

                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-secondary"
                                                                    wire:click="tambahQty('{{ $item['key'] }}')">+</button>
                                                            </td>
                                                            <td class="text-end">Rp
                                                                {{ number_format($item['harga_satuan'], 0, ',', '.') }}
                                                            </td>
                                                            <td style="width: 140px">
                                                                @if ($item['jenis_transaksi'] === 'rent')
                                                                    <div class="input-group input-group-sm">
                                                                        <input type="number" min="1"
                                                                            class="form-control"
                                                                            wire:model.live.blur="pesanan.{{ $item['key'] }}.lama">
                                                                        <span
                                                                            class="input-group-text">{{ $this::SATUAN_SEWA[$item['kode_satuan'] ?? ''] ?? '' }}</span>
                                                                    </div>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td class="text-end">Rp
                                                                {{ number_format($item['subtotal'], 0, ',', '.') }}
                                                            </td>
                                                            <td class="text-end text-nowrap">
                                                                <button type="button" class="btn btn-sm btn-danger"
                                                                    wire:click="hapusItem('{{ $item['key'] }}')"
                                                                    wire:confirm="Hapus {{ $item['nama_barang'] }} dari daftar pesanan?">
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
                            <h4>Total Pesanan : <span>Rp
                                    {{ number_format(collect($pesanan)->sum('subtotal'), 0, ',', '.') }}</span></h4>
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
                        @error('stok')
                            <div class="alert alert-danger py-2">{{ $message }}</div>
                        @enderror
                        <div class="list-group">
                            @php
                                $listBarang = $this->databarang;
                            @endphp

                            @error('stok')
                                <div class="alert alert-danger py-2">{{ $message }}</div>
                            @enderror

                            @forelse ($listBarang as $barang)
                                @php
                                    $sewa = isset($this::SATUAN_SEWA[$barang->kode_satuan]);
                                @endphp

                                <div class="list-group-item d-flex justify-content-between align-items-center gap-2"
                                    wire:key="barang-{{ $barang->kode }}-{{ $barang->kode_satuan }}">

                                    <span class="text-truncate">{{ $barang->nama }}</span>

                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                        <small class="text-muted text-nowrap">{{ $barang->satuan }}</small>

                                        <small class="text-muted text-nowrap">
                                            Rp {{ number_format($barang->harga, 0, ',', '.') }}
                                        </small>

                                        <button type="button"
                                            class="btn btn-sm {{ $sewa ? 'btn-info' : 'btn-primary' }}"
                                            wire:click="addchart('{{ $barang->kode }}', '{{ $barang->kode_satuan }}')">
                                            {{ $sewa ? 'Sewa' : 'Beli' }}
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted p-2">Barang tidak ditemukan</div>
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
                    @elseif ($validasiData)
                        <p>Apakah Anda yakin ingin memvalidasi data ini?</p>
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
                    @if ($validasiData)
                        <button type="button" class="btn btn-success" wire:click="prosesvalidasi"
                            wire:loading.attr="disabled" wire:target="prosesvalidasi">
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
                    <h5 class="modal-title">Detail Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($this->detail)
                        <div class="row g-2 mb-3">
                            <div class="col-md-6"><strong>Kode:</strong> {{ $this->detail->kode }}</div>
                            <div class="col-md-6"><strong>Tanggal:</strong>
                                {{ $this->detail->tanggal_pesanan ?? '-' }}</div>
                            <div class="col-md-6"><strong>Member:</strong> {{ $this->detail->users->nama ?? '-' }}
                            </div>
                            <div class="col-md-6"><strong>GOR:</strong> {{ $this->detail->gor->nama ?? '-' }}</div>
                            <div class="col-md-6"><strong>Status:</strong> {{ ucfirst($this->detail->status) }}</div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Jenis</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Lama</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($this->detail->detail_pesanan as $d)
                                        <tr wire:key="detail-{{ $d->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $d->nama_barang }}</td>
                                            <td>{{ $d->jenis_transaksi === 'rent' ? 'Sewa' : 'Beli' }}</td>
                                            <td class="text-center">{{ $d->jumlah }}</td>
                                            <td class="text-center text-nowrap">
                                                @if ($d->jenis_transaksi === 'rent')
                                                    {{ $d->lama }}
                                                    {{ $this::SATUAN_SEWA[$d->ref_msatbrg ?? ''] ?? '' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            
                                            <td class="text-end text-nowrap">Rp
                                                {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                            <td class="text-end text-nowrap">Rp
                                                {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">Tidak ada barang.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-end">Total</th>
                                        <th class="text-end text-nowrap">Rp
                                            {{ number_format($this->detail->total_harga, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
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
