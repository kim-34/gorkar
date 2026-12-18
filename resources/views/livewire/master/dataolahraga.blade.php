<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Data Master Lapangan</h3>
        </div>
    </div>

    <div class="card-body">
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
                            <td>Rp. {{ $data->harga_per_jam }}</td>
                            <td>
                                <div class="d-inline-flex align-items-center justify-content-center gap-1 flex-wrap">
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

</div>
