<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3 class="card-title mb-0">Transaksi Café</h3>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary" wire:click="$refresh"
                    wire:loading.attr="disabled">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
                <button type="button" class="btn btn-primary" wire:click="bukaForm">
                    <i class="bi bi-plus-lg"></i> Tambah
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                x-transition.opacity.duration.500ms class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Filter --}}
        <div class="row g-2 mb-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari kode pesanan atau nama member"
                        wire:model.live.debounce.300ms="search">
                </div>
            </div>
            <div class="col-md-auto">
                <div class="d-flex flex-wrap gap-2">
                    <input type="date" class="form-control w-auto" wire:model.live="filterTanggal"
                        aria-label="Filter tanggal">
                    <select class="form-select w-auto" wire:model.live="filterStatus" aria-label="Filter status">
                        <option value="">Semua status</option>
                        @foreach ($statusOptions as $kode => $label)
                            <option value="{{ $kode }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Member</th>
                        <th>GOR</th>
                        <th class="text-center">Item</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr wire:key="pesanan-{{ $order->kode }}">
                            <td>{{ $orders->firstItem() + $loop->index }}</td>
                            <td><code>{{ $order->kode }}</code></td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->pengguna->nama ?? '-' }}</td>
                            <td>{{ $order->gor->nama ?? '-' }}</td>
                            <td class="text-center">{{ $order->detail_count }}</td>
                            <td class="text-end">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $order->badgeStatus() }}">{{ $order->labelStatus() }}</span></td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1 flex-wrap justify-content-center">
                                    <button type="button" class="btn btn-sm btn-info" title="Detail"
                                        wire:click="lihatDetail('{{ $order->kode }}')">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    @if ($order->bisaDiubah())
                                        <button type="button" class="btn btn-sm btn-warning" title="Edit"
                                            wire:click="edit('{{ $order->kode }}')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    @endif

                                    @if ($order->bisaDivalidasi())
                                        <button type="button" class="btn btn-sm btn-success" title="Validasi"
                                            wire:click="validasi('{{ $order->kode }}')"
                                            wire:confirm="Tandai pesanan {{ $order->kode }} sebagai selesai?">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    @endif

                                    @if ($order->bisaDibatalkan())
                                        <button type="button" class="btn btn-sm btn-danger" title="Batalkan"
                                            wire:click="batalkan('{{ $order->kode }}')"
                                            wire:confirm="Batalkan pesanan {{ $order->kode }}?">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">Belum ada transaksi café.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>

    {{-- Modal form --}}
    <div class="modal fade" id="transaksiKafeModal" tabindex="-1" data-bs-backdrop="static"
        data-bs-keyboard="false" wire:ignore.self>
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form class="modal-content" wire:submit="simpan">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $kodeEdit ? 'Edit Pesanan ' . $kodeEdit : 'Tambah Pesanan Café' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    @error('keranjang')
                        <div class="alert alert-danger py-2">{{ $message }}</div>
                    @enderror

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="kodePengguna">Member</label>
                            <select id="kodePengguna" class="form-select @error('kodePengguna') is-invalid @enderror"
                                wire:model="kodePengguna">
                                <option value="">-- Pilih member --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->kode }}">{{ $member->nama }}</option>
                                @endforeach
                            </select>
                            @error('kodePengguna')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="kodeGor">GOR</label>
                            <select id="kodeGor" class="form-select @error('kodeGor') is-invalid @enderror"
                                wire:model.live="kodeGor">
                                <option value="">-- Pilih GOR --</option>
                                @foreach ($gors as $gor)
                                    <option value="{{ $gor->kode }}">{{ $gor->nama }}</option>
                                @endforeach
                            </select>
                            @error('kodeGor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        {{-- Katalog menu --}}
                        <div class="col-lg-5">
                            <div class="card h-100">
                                <div class="card-header">Menu Café</div>
                                <div class="card-body">
                                    <input type="text" class="form-control mb-2" placeholder="Cari menu..."
                                        wire:model.live.debounce.300ms="cariMenu" @disabled($kodeGor === '')>

                                    <div class="list-group" style="max-height: 340px; overflow-y: auto;">
                                        @forelse ($menus as $menu)
                                            <div class="list-group-item d-flex justify-content-between align-items-center gap-2"
                                                wire:key="menu-{{ $menu->kode }}">
                                                <div class="text-truncate">
                                                    <div>{{ $menu->nama }}</div>
                                                    <small class="text-muted">
                                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                                    </small>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-primary text-nowrap"
                                                    wire:click="tambahMenu('{{ $menu->kode }}')">
                                                    Tambah
                                                </button>
                                            </div>
                                        @empty
                                            <div class="text-muted small p-2">
                                                {{ $kodeGor === '' ? 'Pilih GOR terlebih dahulu.' : 'Menu tidak ditemukan.' }}
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Keranjang --}}
                        <div class="col-lg-7">
                            <div class="card h-100">
                                <div class="card-header">Daftar Pesanan</div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-striped align-middle mb-0">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Menu</th>
                                                    <th class="text-end">Harga</th>
                                                    <th class="text-center">Qty</th>
                                                    <th class="text-end">Subtotal</th>
                                                    <th class="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($baris as $i => $line)
                                                    <tr wire:key="item-{{ $i }}-{{ $line['kode_menu'] }}"
                                                        class="{{ $line['valid'] ? '' : 'table-danger' }}">
                                                        <td>
                                                            {{ $line['nama'] }}
                                                            @unless ($line['valid'])
                                                                <small class="text-danger d-block">Tidak tersedia lagi</small>
                                                            @endunless
                                                        </td>
                                                        <td class="text-end text-nowrap">
                                                            Rp {{ number_format($line['harga'], 0, ',', '.') }}
                                                        </td>
                                                        <td class="text-center text-nowrap">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                                wire:click="ubahJumlah({{ $i }}, -1)"
                                                                @disabled($line['jumlah'] <= 1)>−</button>
                                                            <span class="mx-2">{{ $line['jumlah'] }}</span>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                                wire:click="ubahJumlah({{ $i }}, 1)">+</button>
                                                        </td>
                                                        <td class="text-end text-nowrap">
                                                            Rp {{ number_format($line['subtotal'], 0, ',', '.') }}
                                                        </td>
                                                        <td class="text-end">
                                                            <button type="button" class="btn btn-sm btn-danger"
                                                                wire:click="hapusItem({{ $i }})"
                                                                wire:confirm="Hapus {{ $line['nama'] }} dari pesanan?">
                                                                Hapus
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted py-3">
                                                            Belum ada menu di pesanan.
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
                </div>

                <div class="modal-footer justify-content-between">
                    <div class="fs-5">
                        Total: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                            wire:target="simpan">
                            <span wire:loading wire:target="simpan" class="spinner-border spinner-border-sm"></span>
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal detail --}}
    <div class="modal fade" id="detailKafeModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pesanan Café</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        <div class="row g-2 mb-3">
                            <div class="col-md-6"><strong>Kode:</strong> {{ $detail->kode }}</div>
                            <div class="col-md-6"><strong>Tanggal:</strong> {{ $detail->created_at->format('d/m/Y H:i') }}</div>
                            <div class="col-md-6"><strong>Member:</strong> {{ $detail->pengguna->nama ?? '-' }}</div>
                            <div class="col-md-6"><strong>GOR:</strong> {{ $detail->gor->nama ?? '-' }}</div>
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                <span class="badge {{ $detail->badgeStatus() }}">{{ $detail->labelStatus() }}</span>
                            </div>
                            @if ($detail->dibatalkan_pada)
                                <div class="col-md-6">
                                    <strong>Dibatalkan:</strong> {{ $detail->dibatalkan_pada->format('d/m/Y H:i') }}
                                </div>
                            @endif
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Menu</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detail->detail as $item)
                                        <tr wire:key="detail-{{ $item->kode }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama_menu }}</td>
                                            <td class="text-center">{{ $item->jumlah }}</td>
                                            <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                            <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">Total</th>
                                        <th class="text-end">Rp {{ number_format($detail->total_harga, 0, ',', '.') }}</th>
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

            $wire.on('show-transaksi-modal', () => getModal('#transaksiKafeModal')?.show());
            $wire.on('hide-transaksi-modal', () => getModal('#transaksiKafeModal')?.hide());
            $wire.on('show-detail-kafe-modal', () => getModal('#detailKafeModal')?.show());
        </script>
    @endscript
</div>