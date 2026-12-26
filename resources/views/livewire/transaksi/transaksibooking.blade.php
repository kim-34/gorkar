<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3 class="card-title mb-0">Transaksi Booking Lapangan</h3>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary" wire:click="$refresh" wire:loading.attr="disabled">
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
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.500ms
                class="alert alert-success">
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
                    <input type="text" class="form-control" placeholder="Cari kode pesanan atau nama pemesan"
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
                        <th>Lapangan</th>
                        <th>Pemesan</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr wire:key="booking-{{ $order->kode }}">
                            <td>{{ $orders->firstItem() + $loop->index }}</td>
                            <td><code>{{ $order->kode }}</code></td>
                            <td>
                                {{ $order->tanggal_pemesanan->format('d/m/Y') }}
                                <small class="text-muted d-block">dibuat
                                    {{ $order->created_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                {{ $order->lapangan->nama ?? '-' }}
                                <small class="text-muted d-block">{{ $order->gor->nama ?? '-' }}</small>
                            </td>
                            <td>{{ $order->nama_pemesan }}</td>
                            <td class="text-center">{{ $order->total_jam }} jam</td>
                            <td class="text-end">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $order->badgeStatus() }}">{{ $order->labelStatus() }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1 flex-wrap justify-content-center">
                                    <button type="button" class="btn btn-sm btn-info" title="Detail"
                                        wire:click="lihatDetail('{{ $order->kode }}')">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if ($order->bisaDiubah())
                                        <button type="button" class="btn btn-sm btn-warning" title="Edit"
                                            wire:click="bukaEdit('{{ $order->kode }}')">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    @endif
                                    @if ($order->bisaKonfirmasi())
                                        <button type="button" class="btn btn-sm btn-success" title="Konfirmasi"
                                            wire:click="konfirmasi('{{ $order->kode }}')"
                                            wire:confirm="Konfirmasi pembayaran pesanan {{ $order->kode }}?">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    @endif

                                    @if ($order->bisaSelesai())
                                        <button type="button" class="btn btn-sm btn-primary" title="Selesai"
                                            wire:click="selesaikan('{{ $order->kode }}')"
                                            wire:confirm="Tandai pesanan {{ $order->kode }} sebagai selesai?">
                                            <i class="bi bi-flag-fill"></i>
                                        </button>
                                    @endif

                                    @if ($order->bisaBatal())
                                        <button type="button" class="btn btn-sm btn-danger" title="Batalkan"
                                            wire:click="batalkan('{{ $order->kode }}')"
                                            wire:confirm="Batalkan pesanan {{ $order->kode }}? Jam akan dibebaskan.">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">Belum ada transaksi booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>

    {{-- Modal tambah booking --}}
    <div class="modal fade" id="transaksiBookingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form class="modal-content" wire:submit="simpan">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $kodeEdit ? 'Edit Booking ' . $kodeEdit : 'Tambah Booking Lapangan' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label" for="kodeGor">GOR</label>
                            <select id="kodeGor" class="form-select @error('kodeGor') is-invalid @enderror"
                                wire:model.live="kodeGor" @disabled($gorTerkunci)>
                                <option value="">-- Pilih GOR --</option>
                                @foreach ($gors as $gor)
                                    <option value="{{ $gor->kode }}">{{ $gor->nama }}</option>
                                @endforeach
                            </select>
                            @error('kodeGor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label" for="kodeLapangan">Lapangan</label>
                            <select id="kodeLapangan" class="form-select @error('kodeLapangan') is-invalid @enderror"
                                wire:model.live="kodeLapangan" @disabled($kodeGor === '')>
                                <option value="">-- Pilih lapangan --</option>
                                @foreach ($lapangans as $lap)
                                    <option value="{{ $lap->kode }}">{{ $lap->nama }}</option>
                                @endforeach
                            </select>
                            @error('kodeLapangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label" for="kodePengguna">Member</label>
                            <select id="kodePengguna" class="form-select @error('kodePengguna') is-invalid @enderror"
                                wire:model.live="kodePengguna">
                                <option value="">-- Pilih member --</option>
                                @foreach ($members as $m)
                                    <option value="{{ $m->kode }}">{{ $m->nama }}</option>
                                @endforeach
                            </select>
                            @error('kodePengguna')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label" for="tanggal">Tanggal</label>
                            <input id="tanggal" type="date"
                                class="form-control @error('tanggal') is-invalid @enderror" wire:model.live="tanggal"
                                min="{{ now()->toDateString() }}">
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        {{-- Pilih jam --}}
                        <div class="col-lg-7">
                            <div class="card h-100">
                                {{-- <div class="card-header d-flex justify-content-between align-items-center">
                                    <span>Jam tersedia</span>
                                    <select class="form-select form-select-sm w-auto" wire:model.live="totalJam"
                                        aria-label="Durasi">
                                        @for ($i = 1; $i <= 4; $i++)
                                            <option value="{{ $i }}">{{ $i }} jam</option>
                                        @endfor
                                    </select>
                                </div> --}}
                                <div class="card-body">
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        @forelse ($jamSlot as $slot)
                                            <button type="button" wire:key="jam-{{ $slot['jam'] }}"
                                                class="btn btn-sm {{ $slot['terpakai'] || $slot['lewat'] ? 'btn-secondary' : ($slot['dipilih'] ? 'btn-primary' : 'btn-outline-primary') }}"
                                                wire:click="toggleJam({{ $slot['jam'] }})"
                                                @disabled($slot['terpakai'] || $slot['lewat'])>
                                                {{ $slot['label'] }}
                                            </button>
                                        @empty
                                            <div class="text-muted small">Pilih GOR dan lapangan terlebih dahulu.</div>
                                        @endforelse
                                    </div>
                                    <small class="text-muted d-block mb-2">
                                        Klik jam yang ingin dipesan. Maksimal {{ $maksJam }} jam per booking.
                                        Abu-abu: sudah dipesan atau sudah lewat.
                                    </small>
                                    @if ($ringkasanJam !== '')
                                        <div class="alert alert-info py-2 mb-2">
                                            Jam dipilih: <strong>{{ $ringkasanJam }}</strong>
                                        </div>
                                    @endif
                                    @if ($konflik)
                                        <div class="alert alert-warning py-2 mb-2">
                                            Sebagian jam yang dipilih sudah dipesan. Pilih jam awal lain.
                                        </div>
                                    @endif
                                    @error('jamDipilih')
                                        <div class="alert alert-danger py-2 mb-0">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Skema, diskon, rincian --}}
                        <div class="col-lg-5">
                            <div class="card h-100">
                                <div class="card-header">Pembayaran</div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label" for="kodeSkema">Skema pelunasan</label>
                                        <select id="kodeSkema"
                                            class="form-select @error('kodeSkema') is-invalid @enderror"
                                            wire:model.live="kodeSkema">
                                            <option value="">-- Pilih skema --</option>
                                            @foreach ($skemas as $s)
                                                <option value="{{ $s->kode }}">{{ $s->nama }}</option>
                                            @endforeach
                                        </select>
                                        @error('kodeSkema')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="kodeDiskon">Kode diskon (opsional)</label>
                                        <input id="kodeDiskon" type="text"
                                            class="form-control text-uppercase @error('kodeDiskon') is-invalid @enderror"
                                            wire:model.live.debounce.500ms="kodeDiskon"
                                            placeholder="Contoh: DEMO-BOOKING10">
                                        @error('kodeDiskon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    @if ($errorRincian)
                                        <div class="alert alert-danger py-2">{{ $errorRincian }}</div>
                                    @elseif ($rincian)
                                        <table class="table table-sm mb-0">
                                            <tr>
                                                <td>Subtotal</td>
                                                <td class="text-end">Rp
                                                    {{ number_format($rincian['subtotal'], 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Diskon</td>
                                                <td class="text-end text-success">
                                                    − Rp {{ number_format($rincian['diskon'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                            <tr class="fw-bold">
                                                <td>Total</td>
                                                <td class="text-end">Rp
                                                    {{ number_format($rincian['total'], 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Bayar sekarang ({{ (int) $rincian['skema']->persentase_awal }}%)
                                                </td>
                                                <td class="text-end">Rp
                                                    {{ number_format($rincian['nominalAwal'], 0, ',', '.') }}</td>
                                            </tr>
                                        </table>
                                    @else
                                        <div class="text-muted small">Pilih jam untuk melihat rincian harga.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <div class="fs-5">
                        Total: <strong>Rp {{ number_format($rincian['total'] ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                            wire:target="simpan">
                            <span wire:loading wire:target="simpan" class="spinner-border spinner-border-sm"></span>
                            Simpan{{ $kodeEdit ? ' Perubahan' : '' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal detail --}}
    <div class="modal fade" id="detailBookingModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    @if ($detail)
                        <div class="row g-2 mb-3">
                            <div class="col-md-6"><strong>Kode:</strong> {{ $detail->kode }}</div>
                            <div class="col-md-6"><strong>Tanggal main:</strong>
                                {{ $detail->tanggal_pemesanan->format('d/m/Y') }}</div>
                            <div class="col-md-6"><strong>Pemesan:</strong> {{ $detail->nama_pemesan }}</div>
                            <div class="col-md-6"><strong>GOR / Lapangan:</strong> {{ $detail->gor->nama ?? '-' }} /
                                {{ $detail->lapangan->nama ?? '-' }}</div>
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                <span class="badge {{ $detail->badgeStatus() }}">{{ $detail->labelStatus() }}</span>
                            </div>
                            <div class="col-md-6"><strong>Skema:</strong> {{ $detail->skema->nama ?? '-' }}</div>
                            @if ($detail->status === 'pending_payment' && $detail->batas_pembayaran_pada)
                                <div class="col-md-6">
                                    <strong>Batas bayar:</strong>
                                    {{ $detail->batas_pembayaran_pada->format('d/m/Y H:i') }}
                                </div>
                            @endif
                            @if ($detail->dibatalkan_pada)
                                <div class="col-md-6"><strong>Dibatalkan:</strong>
                                    {{ $detail->dibatalkan_pada->format('d/m/Y H:i') }}</div>
                            @endif
                        </div>

                        <div class="table-responsive mb-3">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jam</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($detail->slots as $slot)
                                        <tr wire:key="slot-{{ $slot->kode }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ substr($slot->jam_mulai, 0, 5) }} –
                                                {{ substr($slot->jam_selesai, 0, 5) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">
                                                Jam sudah dibebaskan (booking dibatalkan).
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <table class="table table-sm w-auto ms-auto">
                            <tr>
                                <td>Subtotal</td>
                                <td class="text-end">Rp
                                    {{ number_format($detail->subtotal_harga ?? $detail->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td>Diskon {{ $detail->ref_diskon ? '(' . $detail->ref_diskon . ')' : '' }}</td>
                                <td class="text-end">− Rp {{ number_format($detail->nominal_diskon, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="fw-bold">
                                <td>Total</td>
                                <td class="text-end">Rp {{ number_format($detail->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Nominal awal ({{ (int) $detail->persentase_skema }}%)</td>
                                <td class="text-end">Rp {{ number_format($detail->nominal_awal ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>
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

            $wire.on('show-transaksi-modal', () => getModal('#transaksiBookingModal')?.show());
            $wire.on('hide-transaksi-modal', () => getModal('#transaksiBookingModal')?.hide());
            $wire.on('show-detail-modal', () => getModal('#detailBookingModal')?.show());
        </script>
    @endscript
</div>
