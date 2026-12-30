<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Gudang Masuk</h3>
            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-secondary" wire:click="refreshdata"
                    wire:loading.attr="disabled" wire:target="refreshdata">
                    <span wire:loading.remove wire:target="refreshdata"><i class="bi bi-arrow-clockwise"></i></span>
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
            <div wire:key="alert-{{ uniqid() }}" x-data="{ show: true }" x-init="setTimeout(() => show = false, 2000)" x-show="show"
                x-transition.opacity.duration.500ms class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-2 mb-3 align-items-center justify-content-between">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari kode, GOR, gudang"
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
                                title="Hapus tanggal"><i class="bi bi-x-lg"></i></button>
                        @endif
                    </div>
                    <select class="form-select w-auto" wire:model.live="kodestatus">
                        <option value="">-- Status --</option>
                        <option value="pending">Pending</option>
                        <option value="valid">Valid</option>
                        <option value="void">Void</option>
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
                        <th>Tanggal</th>
                        <th>GOR</th>
                        <th>Gudang</th>
                        <th class="text-center">Total Qty</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangmasuk as $data)
                        <tr wire:key="gudangin-{{ $data->id }}">
                            <td>{{ $barangmasuk->firstItem() + $loop->index }}</td>
                            <td>{{ $data->kode }}</td>
                            <td>{{ $data->tgl ?? '-' }}</td>
                            <td>{{ $data->nama_gor ?? '-' }}</td>
                            <td>{{ $data->nama_gudang ?? '-' }}</td>
                            <td class="text-center">{{ $data->total_qty }}</td>
                            <td>
                                @if ($data->void)
                                    <span class="badge text-bg-danger">Void</span>
                                @elseif ($data->validasi)
                                    <span class="badge text-bg-success">Valid</span>
                                @else
                                    <span class="badge text-bg-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1 flex-wrap">
                                    @if (!$data->void && !$data->validasi)
                                        <button type="button" class="btn btn-sm btn-success" title="Validasi"
                                            wire:click="konfirmasi('validasi', '{{ $data->kode }}')">
                                            <i class="bi bi-check"></i></button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-info" title="View"
                                        wire:click="detaildata('{{ $data->kode }}')"><i
                                            class="bi bi-eye"></i></button>
                                    @if (!$data->void && !$data->validasi)
                                        <button type="button" class="btn btn-sm btn-warning" title="Edit"
                                            wire:click="edit('{{ $data->kode }}')"><i
                                                class="bi bi-pencil"></i></button>
                                    @endif
                                    @if (!$data->void)
                                        <button type="button" class="btn btn-sm btn-danger" title="Void"
                                            wire:click="konfirmasi('void', '{{ $data->kode }}')">
                                            <i class="bi bi-trash"></i></button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data gudang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $barangmasuk->links() }}
    </div>

    {{-- Modal tambah / edit --}}
    <div class="modal fade" id="gudanginModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form class="modal-content" wire:submit="save">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $kode ? 'Edit Gudang Masuk' : 'Tambah Gudang Masuk' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">GOR</label>
                            <select class="form-select @error('kodegor') is-invalid @enderror" wire:model="kodegor"
                                required>
                                <option value="">-- Pilih GOR --</option>
                                @foreach ($this->datagor as $gor)
                                    <option wire:key="gor-{{ $gor->kode }}" value="{{ $gor->kode }}">
                                        {{ $gor->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kodegor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 col-md-6">
                            <label class="form-label">Gudang</label>
                            <select class="form-select @error('kodegudang') is-invalid @enderror"
                                wire:model="kodegudang" required>
                                <option value="">-- Pilih Gudang --</option>
                                @foreach ($this->datagudang as $gudang)
                                    <option wire:key="gudang-{{ $gudang->kode }}" value="{{ $gudang->kode }}">
                                        {{ $gudang->nama }}</option>
                                @endforeach
                            </select>
                            @error('kodegudang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label>Data Barang</label>
                                <button type="button" class="btn btn-success" wire:click="viewdatabarang">
                                    <i class="bi bi-plus-lg"></i> Tambah Data
                                </button>
                            </div>
                            @error('items')
                                <div class="alert alert-danger py-2">{{ $message }}</div>
                            @enderror

                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Barang</th>
                                            <th>Satuan</th>
                                            <th style="width: 150px">Jumlah</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($items as $i => $item)
                                            <tr wire:key="item-{{ $item['key'] }}">
                                                <th>{{ $loop->iteration }}</th>
                                                <td>{{ $item['nama'] }}</td>
                                                <td>
                                                    <select required
                                                        class="form-select form-select-sm @error('items.' . $i . '.ref_satbrg') is-invalid @enderror"
                                                        wire:model="items.{{ $i }}.ref_satbrg">
                                                        <option value="">-- Pilih Satuan --</option>
                                                        @foreach ($this->datasatuan->get($item['ref_brg'], []) as $satuan)
                                                            <option
                                                                wire:key="sat-{{ $item['key'] }}-{{ $satuan->kode }}"
                                                                value="{{ $satuan->kode }}">{{ $satuan->nama }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('items.' . $i . '.ref_satbrg')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </td>
                                                <td>
                                                    <input type="number" min="1" step="1" required
                                                        class="form-control form-control-sm @error('items.' . $i . '.jumlah') is-invalid @enderror"
                                                        wire:model="items.{{ $i }}.jumlah">
                                                    @error('items.' . $i . '.jumlah')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        wire:click="hapusItem('{{ $item['key'] }}')">Hapus</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">
                                                    Belum ada barang.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                        wire:target="save">Simpan</button>
                </div>
            </form>
        </div>

        {{-- Modal cari barang --}}
        <div class="modal" tabindex="-1" style="background: rgba(0,0,0,.5)" x-data="{ open: false }"
            x-bind:class="{ 'd-block': open }"
            x-on:show-barang-modal.window="open = true; $nextTick(() => $refs.cari.focus())"
            x-on:keydown.escape.window="open = false" x-on:click.self="open = false">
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
                        @error('barang')
                            <div class="alert alert-danger py-2">{{ $message }}</div>
                        @enderror
                        @php $listBarang = $this->databarang; @endphp
                        <div class="list-group">
                            @forelse ($listBarang as $barang)
                                <div class="list-group-item d-flex justify-content-between align-items-center gap-2"
                                    wire:key="barang-{{ $barang->kode }}">
                                    <span class="text-truncate">{{ $barang->nama }}</span>
                                    <button type="button" class="btn btn-sm btn-primary"
                                        wire:click="addItem('{{ $barang->kode }}')">Pilih</button>
                                </div>
                            @empty
                                <div class="text-muted">Barang tidak ditemukan</div>
                            @endforelse
                        </div>
                        <div class="mt-2">{{ $listBarang->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal konfirmasi --}}
    <div class="modal fade" id="statusModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
        wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin {{ $aksi === 'void' ? 'void' : 'memvalidasi' }} data
                        <strong>{{ $kodeAksi }}</strong>?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn {{ $aksi === 'void' ? 'btn-danger' : 'btn-success' }}"
                        wire:click="proses" wire:loading.attr="disabled" wire:target="proses">
                        {{ $aksi === 'void' ? 'Void' : 'Validasi' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal detail --}}
    <div class="modal fade" id="detailModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Gudang Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($this->detail)
                        <div class="row g-2 mb-3">
                            <div class="col-md-6"><strong>Kode:</strong> {{ $this->detail->kode }}</div>
                            <div class="col-md-6"><strong>Tanggal:</strong> {{ $this->detail->tgl ?? '-' }}</div>
                            <div class="col-md-6"><strong>GOR:</strong> {{ $this->detail->nama_gor ?? '-' }}</div>
                            <div class="col-md-6"><strong>Gudang:</strong> {{ $this->detail->nama_gudang ?? '-' }}
                            </div>
                            <div class="col-md-6"><strong>Status:</strong>
                                {{ $this->detail->void ? 'Void' : ($this->detail->validasi ? 'Valid' : 'Pending') }}
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Satuan</th>
                                        <th class="text-center">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($this->detail->items as $d)
                                        <tr wire:key="detail-{{ $d->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $d->nama ?? $d->ref_brg }}</td>
                                            <td>{{ $d->nama_satuan ?? ($d->ref_satbrg ?? '-') }}</td>
                                            <td class="text-center">{{ $d->jumlah }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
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

            $wire.on('show-gudangin-modal', () => getModal('#gudanginModal')?.show());
            $wire.on('hide-gudangin-modal', () => getModal('#gudanginModal')?.hide());
            $wire.on('show-status-modal', () => getModal('#statusModal')?.show());
            $wire.on('hide-status-modal', () => getModal('#statusModal')?.hide());
            $wire.on('show-detail-modal', () => getModal('#detailModal')?.show());
        </script>
    @endscript
</div>
