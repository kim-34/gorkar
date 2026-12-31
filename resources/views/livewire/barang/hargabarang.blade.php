<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Harga Barang</h3>
            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-secondary" wire:click="refreshdata"
                    wire:loading.attr="disabled" wire:target="refreshdata">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
                <button type="button" class="btn btn-primary" wire:click="viewmodaladd">
                    <i class="bi bi-plus-lg"></i> Tambah
                </button>
            </div>
        </div>
    </div>

    <div class="card-body">
        @if (session()->has('success'))
            <div wire:key="alert-{{ uniqid() }}" x-data="{ show: true }" x-init="setTimeout(() => show = false, 2000)" x-show="show"
                x-transition.opacity.duration.500ms class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="input-group mb-3 col-md-5" style="max-width: 420px">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" placeholder="Cari nama atau kode barang"
                wire:model.live.debounce.300ms="search">
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Barang</th>
                        <th>Daftar harga</th>
                        <th class="text-center" style="width: 110px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jenishargabarang as $data)
                        <tr wire:key="harga-{{ $data->kode }}">
                            <td>{{ $jenishargabarang->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $data->nama }}</div>
                                <small class="text-muted">{{ $data->kode }}</small>
                            </td>
                            <td class="p-0">
                                <table class="table table-sm table-striped mb-0">
                                    @foreach ($data->hargaList->sortBy([['satuan.nama', 'asc'], ['harga', 'asc']]) as $h)
                                        <tr wire:key="baris-{{ $h->id }}">
                                            <td style="width: 25%">{{ $h->satuan?->nama ?? '-' }}</td>
                                            <td style="width: 25%">{{ $h->customer?->nama ?? 'Semua customer' }}</td>
                                            <td style="width: 25%">{{ $h->agen?->nama ?? 'Tanpa agen' }}</td>
                                            <td class="text-end fw-semibold">
                                                Rp {{ number_format((float) $h->harga, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-warning" title="Edit"
                                        wire:click="edit(@js($data->kode))"><i
                                            class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger" title="Hapus"
                                        wire:click="konfirmasiHapus(@js($data->kode))"><i
                                            class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada harga. Klik Tambah untuk mengisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $jenishargabarang->links() }}
    </div>

    {{-- Modal tambah / edit --}}
    <div class="modal fade" id="hargaModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $isEdit ? 'Edit Harga Barang' : 'Tambah Harga Barang' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @error('refBarang')
                        <div class="alert alert-danger py-2">{{ $message }}</div>
                    @enderror

                    @if (!$refBarang)
                        <label class="form-label">Barang</label>
                        <input type="text" class="form-control mb-2" placeholder="Ketik nama barang..."
                            wire:model.live.debounce.300ms="cariBarang" x-on:keydown.enter.prevent>
                        <div class="list-group">
                            @forelse ($this->hasilBarang as $b)
                                <button type="button" class="list-group-item list-group-item-action"
                                    wire:key="pilih-{{ $b->kode }}"
                                    wire:click="pilihBarang(@js($b->kode))">
                                    {{ $b->nama }}
                                </button>
                            @empty
                                <div class="text-muted">Barang tidak ditemukan</div>
                            @endforelse
                        </div>
                    @else
                        <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-3">
                            <div>
                                <div class="text-muted small">Barang</div>
                                <div class="fs-5 fw-semibold">{{ $this->barangTerpilih?->nama }}</div>
                            </div>
                            @if (!$isEdit)
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                    wire:click="gantiBarang">Ganti barang</button>
                            @endif
                        </div>

                        @if ($this->datasatuan->isEmpty())
                            <div class="alert alert-warning">Barang ini belum punya satuan. Tambahkan dulu di master
                                satuan barang.</div>
                        @endif
                        @error('items')
                            <div class="alert alert-danger py-2">{{ $message }}</div>
                        @enderror

                        <div class="table-responsive">
                            <table class="table table-striped align-top" style="min-width: 900px">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Satuan</th>
                                        <th>Jenis customer</th>
                                        <th>Agen</th>
                                        <th style="width: 180px">Harga</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $i => $item)
                                        <tr wire:key="item-{{ $item['key'] }}">
                                            <th>{{ $loop->iteration }}</th>
                                            <td>
                                                <select required wire:model="items.{{ $i }}.ref_msatbrg"
                                                    class="form-select form-select-sm @error("items.$i.ref_msatbrg") is-invalid @enderror">
                                                    <option value="">-- Pilih --</option>
                                                    @foreach ($this->datasatuan as $s)
                                                        <option value="{{ $s->kode }}">{{ $s->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error("items.$i.ref_msatbrg")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td>
                                                <select wire:model="items.{{ $i }}.ref_mjeniscustomer"
                                                    class="form-select form-select-sm">
                                                    <option value="">Semua customer</option>
                                                    @foreach ($this->datajeniscustomer as $c)
                                                        <option value="{{ $c->kode }}">{{ $c->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select wire:model="items.{{ $i }}.ref_magen"
                                                    class="form-select form-select-sm">
                                                    <option value="">Tanpa agen</option>
                                                    @foreach ($this->dataagen as $a)
                                                        <option value="{{ $a->kode }}">{{ $a->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm has-validation">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" min="0" step="any" required
                                                        wire:model="items.{{ $i }}.harga"
                                                        class="form-control text-end @error("items.$i.harga") is-invalid @enderror">
                                                    @error("items.$i.harga")
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" maxlength="500"
                                                    class="form-control form-control-sm"
                                                    wire:model="items.{{ $i }}.ket">
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    title="Salin baris"
                                                    wire:click="salinItem('{{ $item['key'] }}')">
                                                    <i class="bi bi-copy"></i></button>
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    title="Hapus baris"
                                                    wire:click="hapusItem('{{ $item['key'] }}')">
                                                    <i class="bi bi-x-lg"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">Belum ada baris
                                                harga.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-success" wire:click="addItem">
                            <i class="bi bi-plus-lg"></i> Tambah satuan / harga
                        </button>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save"
                        @disabled(!$refBarang)>Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div class="modal fade" id="hapusModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus harga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Hapus semua harga untuk barang <strong>{{ $kodeHapus }}</strong>? Data barangnya tidak ikut
                    terhapus.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" wire:click="hapus" wire:loading.attr="disabled"
                        wire:target="hapus">Hapus</button>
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

            $wire.on('show-harga-modal', () => getModal('#hargaModal')?.show());
            $wire.on('hide-harga-modal', () => getModal('#hargaModal')?.hide());
            $wire.on('show-hapus-modal', () => getModal('#hapusModal')?.show());
            $wire.on('hide-hapus-modal', () => getModal('#hapusModal')?.hide());
        </script>
    @endscript
</div>
