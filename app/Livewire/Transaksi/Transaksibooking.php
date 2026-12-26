<?php

namespace App\Livewire\Transaksi;

use App\Models\Modelbookinglapangan;
use App\Models\Modeldatagor;
use App\Models\Modeldatalapangan;
use App\Models\Modeldatamember;
use App\Models\Modeldiskon;
use App\Models\Modelpengguna;
use App\Models\Modelskemapelunasan;
use App\Models\Modelslotpemesanan;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Transaksibooking extends Component
{
    use WithPagination;

    public const MAKS_JAM = 10;

    // Filter tabel
    public string $search = '';
    public string $filterTanggal = '';
    public string $filterStatus = '';

    // Form tambah booking
    public string $kodeGor = '';
    public string $kodeLapangan = '';
    public string $kodePengguna = '';
    public string $tanggal = '';
    // public int $jamMulai = 0;
    // public int $totalJam = 1;
    public array $jamDipilih = [];
    public string $kodeSkema = '';
    public string $kodeDiskon = '';

    // Modal detail
    public string $kodeDetail = '';

    public ?string $kodeEdit = null;

    public function mount(): void
    {
        $this->tanggal = now()->toDateString();
        $this->kodeGor = $this->gorTerkunci() ?? '';
    }

    /* ---------- reset otomatis ---------- */

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterTanggal(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedKodeGor(): void
    {
        $this->kodeLapangan = '';
        $this->jamDipilih = [];
    }

    public function updatedKodeLapangan(): void
    {
        // $this->jamMulai = 0;
        $this->jamDipilih = [];
    }

    public function updatedTanggal(): void
    {
        // $this->jamMulai = 0;
        $this->jamDipilih = [];
    }

    /* ---------- aksi form ---------- */

    public function bukaForm(): void
    {
        $this->reset(['kodeLapangan', 'kodePengguna', 'kodeDiskon', 'jamDipilih', 'kodeEdit']);
        $this->kodeGor = $this->gorTerkunci() ?? '';
        $this->kodeSkema = Modelskemapelunasan::where('is_default', true)->value('kode') ?? '';
        $this->tanggal = now()->toDateString();
        // $this->totalJam = 1;
        $this->resetErrorBag();

        $this->dispatch('show-transaksi-modal');
    }

    public function toggleJam(int $jam): void
    {
        if (in_array($jam, $this->jamDipilih, true)) {
            $this->jamDipilih = array_values(array_diff($this->jamDipilih, [$jam]));
        } else {
            if (count($this->jamDipilih) >= self::MAKS_JAM) {
                $this->addError('jamDipilih', 'Maksimal ' . self::MAKS_JAM . ' jam per booking.');
                return;
            }
            $this->jamDipilih[] = $jam;
        }

        sort($this->jamDipilih);
        $this->resetErrorBag('jamDipilih');
    }

    public function simpan(): void
    {
        $gorKunci = $this->gorTerkunci();
        if ($gorKunci && $this->kodeGor !== $gorKunci) {
            abort(403);
        }

        $this->validate([
            'kodeGor'        => ['required', 'exists:gor,kode'],
            'kodeLapangan'   => ['required', 'exists:lapangan,kode'],
            'kodePengguna'   => ['required', 'exists:pengguna,kode'],
            'tanggal'        => ['required', 'date', 'after_or_equal:today'],
            'jamDipilih'     => ['required', 'array', 'min:1', 'max:' . self::MAKS_JAM],
            'jamDipilih.*'   => ['integer', 'min:0', 'max:23'],
            'kodeSkema'      => ['required', 'exists:skema_pelunasan,kode'],
            'kodeDiskon'     => ['nullable', 'string', 'max:30'],
        ], [
            'required'       => ':attribute wajib diisi.',
            'exists'         => ':attribute tidak valid.',
            'after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'jamDipilih.min' => 'Pilih minimal satu jam.',
            'jamDipilih.max' => 'Maksimal ' . self::MAKS_JAM . ' jam per booking.',
        ], [
            'kodeGor'      => 'GOR',
            'kodeLapangan' => 'Lapangan',
            'kodePengguna' => 'Member',
            'tanggal'      => 'Tanggal',
            'jamDipilih'   => 'Jam',
            'kodeSkema'    => 'Skema pelunasan',
        ]);

        $lap = Modeldatalapangan::where('kode', $this->kodeLapangan)
            ->where('kode_gor', $this->kodeGor)
            ->first();
        if (! $lap) {
            $this->addError('kodeLapangan', 'Lapangan tidak termasuk GOR yang dipilih.');
            return;
        }

        $kecuali = $this->kodeEdit;

        if ($kecuali) {
            $lama = Modelbookinglapangan::where('kode', $kecuali)->first();
            if (! $lama || ! $lama->bisaDiubah()) {
                session()->flash('error', 'Pesanan ini sudah tidak bisa diubah.');
                $this->dispatch('hide-transaksi-modal');
                return;
            }
        }

        $jam = $this->ambilJamTerpilih();

        if (array_diff($jam, $this->daftarJamOperasional($lap))) {
            $this->addError('jamDipilih', 'Sebagian jam di luar jam operasional lapangan.');
            return;
        }
        if ($this->jamSudahLewat($jam)) {
            $this->addError('jamDipilih', 'Jam yang sudah lewat tidak bisa dipesan.');
            return;
        }
        if (array_intersect($jam, $this->jamTerpakai($lap->kode, $this->tanggal, $kecuali))) {
            $this->addError('jamDipilih', 'Sebagian jam sudah dipesan.');
            return;
        }

        try {
            $r = $this->hitungRincian($lap, $kecuali);
        } catch (InvalidArgumentException $e) {
            $this->addError('kodeDiskon', $e->getMessage());
            return;
        }

        $pengguna = Modeldatamember::where('kode', $this->kodePengguna)->firstOrFail();
        $admin = $this->adminKode();
        $kodePesanan = $kecuali ?? 'PML-' . strtoupper(Str::random(8));
        $kodeDiskon = trim($this->kodeDiskon) !== '' ? strtoupper(trim($this->kodeDiskon)) : null;
        $tanggal = $this->tanggal;

        $data = [
            'kode_pengguna'       => $pengguna->kode,
            'kode_gor'            => $lap->kode_gor,
            'kode_lapangan'       => $lap->kode,
            'tanggal_pemesanan'   => $tanggal,
            'nama_pemesan'        => $pengguna->nama,
            'harga_per_jam'       => $r['rateAwal'],
            'total_jam'           => count($jam),
            'subtotal_harga'      => $r['subtotal'],
            'nominal_diskon'      => $r['diskon'],
            'ref_diskon'          => $kodeDiskon,
            'total_harga'         => $r['total'],
            'ref_skema_pelunasan' => $r['skema']->kode,
            'persentase_skema'    => $r['skema']->persentase_awal,
            'nominal_awal'        => $r['nominalAwal'],
            'useru'               => $admin,
        ];

        try {
            DB::transaction(function () use ($data, $lap, $jam, $r, $pengguna, $admin, $kodePesanan, $kodeDiskon, $tanggal, $kecuali) {
                if ($kecuali) {
                    // Kunci baris supaya tidak dikonfirmasi bersamaan dengan proses edit
                    $p = Modelbookinglapangan::where('kode', $kecuali)->lockForUpdate()->firstOrFail();
                    if (! $p->bisaDiubah()) {
                        throw new InvalidArgumentException('Pesanan sudah dikonfirmasi, tidak bisa diubah lagi.');
                    }

                    Modelslotpemesanan::where('kode_pemesanan', $kecuali)->delete();
                    DB::table('penggunaan_diskon')->where('kode_pemesanan', $kecuali)->delete();
                    $p->update($data);
                } else {
                    Modelbookinglapangan::create($data + [
                        'kode'                  => $kodePesanan,
                        'status'                => 'pending_payment',
                        'batas_pembayaran_pada' => now()->addHours(2),
                        'useri'                 => $admin,
                    ]);
                }

                // Satu baris slot per jam. Jam boleh tidak berurutan.
                // Unique index (lapangan, tanggal, jam) mencegah bentrok.
                foreach ($jam as $h) {
                    Modelslotpemesanan::create([
                        'kode'              => 'SLT-' . strtoupper(Str::random(8)),
                        'kode_pemesanan'    => $kodePesanan,
                        'kode_lapangan'     => $lap->kode,
                        'tanggal_pemesanan' => $tanggal,
                        'jam_mulai'         => sprintf('%02d:00:00', $h),
                        'jam_selesai'       => sprintf('%02d:00:00', $h + 1),
                        'useri'             => $admin,
                        'useru'             => $admin,
                    ]);
                }

                if ($kodeDiskon !== null && $r['diskon'] > 0) {
                    DB::table('penggunaan_diskon')->insert([
                        'kode_diskon'      => $kodeDiskon,
                        'kode_pengguna'    => $pengguna->kode,
                        'kode_pemesanan'   => $kodePesanan,
                        'nominal_potongan' => $r['diskon'],
                        'status'           => 'dipakai',
                        'useri'            => $admin,
                        'useru'            => $admin,
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ]);
                }
            });
        } catch (QueryException $e) {
            $this->addError('jamDipilih', 'Jam baru saja dipesan orang lain. Silakan pilih ulang.');
            return;
        } catch (InvalidArgumentException $e) {
            session()->flash('error', $e->getMessage());
            $this->dispatch('hide-transaksi-modal');
            return;
        }

        $this->kodeEdit = null;
        $this->dispatch('hide-transaksi-modal');
        session()->flash('success', $kecuali
            ? "Pesanan {$kodePesanan} berhasil diubah."
            : "Pesanan {$kodePesanan} berhasil dibuat.");
    }

    /* ---------- aksi tabel ---------- */

    public function lihatDetail(string $kode): void
    {
        $this->kodeDetail = $kode;
        $this->dispatch('show-detail-modal');
    }

    public function konfirmasi(string $kode): void
    {
        $p = $this->cariPesanan($kode);

        if (! $p->bisaKonfirmasi()) {
            session()->flash('error', 'Pesanan ini tidak bisa dikonfirmasi.');
            return;
        }

        $admin = 'ADM-001';
        $p->update([
            'status'         => 'confirmed',
            'divalidasi_oleh' => $admin,
            'divalidasi_pada' => now(),
            'useru'          => $admin,
        ]);

        session()->flash('success', "Pesanan {$kode} dikonfirmasi.");
    }

    public function selesaikan(string $kode): void
    {
        $p = $this->cariPesanan($kode);

        if (! $p->bisaSelesai()) {
            session()->flash('error', 'Hanya pesanan terkonfirmasi yang bisa diselesaikan.');
            return;
        }

        $p->update(['status' => 'completed', 'useru' => $this->adminKode()]);
        session()->flash('success', "Pesanan {$kode} ditandai selesai.");
    }

    public function batalkan(string $kode): void
    {
        $p = $this->cariPesanan($kode);

        if (! $p->bisaBatal()) {
            session()->flash('error', 'Pesanan ini tidak bisa dibatalkan.');
            return;
        }

        DB::transaction(function () use ($p) {
            $p->update([
                'status'          => 'cancelled',
                'dibatalkan_pada' => now(),
                'useru'           => $this->adminKode(),
            ]);

            // Lepaskan jam agar bisa dipesan lagi, dan lepaskan voucher-nya.
            Modelslotpemesanan::where('kode_pemesanan', $p->kode)->delete();
            DB::table('penggunaan_diskon')
                ->where('kode_pemesanan', $p->kode)
                ->update(['status' => 'dibatalkan', 'updated_at' => now()]);
        });

        session()->flash('success', "Pesanan {$p->kode} dibatalkan.");
    }

    /* ---------- perhitungan ---------- */

    /**
     * Satu sumber kebenaran untuk harga: dipakai preview dan simpan.
     * Melempar InvalidArgumentException jika diskon tidak valid.
     */
    private function hitungRincian(Modeldatalapangan $lap, ?string $kecuali = null): array
    {
        $tgl = Carbon::parse($this->tanggal);
        $jenisHari = $tgl->isWeekend() ? 'weekend' : 'weekday';

        $subtotal = 0.0;
        $rateAwal = 0.0;
        foreach ($this->ambilJamTerpilih() as $i => $h) {
            $tarif = $this->tarifPerJam($lap, $h, $jenisHari);
            if ($i === 0) {
                $rateAwal = $tarif;
            }
            $subtotal += $tarif;
        }

        $diskon = 0.0;
        $kodeDiskon = trim($this->kodeDiskon);
        if ($kodeDiskon !== '') {
            $diskon = Modeldiskon::potonganUntuk(
                strtoupper($kodeDiskon),
                $subtotal,
                $tgl,
                $this->kodeGor,
                $this->kodePengguna,
                $kecuali
            );
        }

        $total = $subtotal - $diskon;
        $skema = Modelskemapelunasan::where('kode', $this->kodeSkema)->firstOrFail();
        $nominalAwal = round($total * (float) $skema->persentase_awal / 100, 2);

        return compact('rateAwal', 'subtotal', 'diskon', 'total', 'nominalAwal', 'skema');
    }

    private function tarifPerJam(Modeldatalapangan $lap, int $jam, string $jenisHari): float
    {
        $waktu = sprintf('%02d:00:00', $jam);

        $tarif = DB::table('jadwal_harga_lapangan')
            ->where('kode_lapangan', $lap->kode)
            ->where('jenis_hari', $jenisHari)
            ->where('jam_mulai', '<=', $waktu)
            ->where('jam_selesai', '>', $waktu)
            ->value('harga_per_jam');

        return (float) ($tarif ?? $lap->harga_per_jam);
    }

    private function daftarJamOperasional(Modeldatalapangan $lap): array
    {
        $buka = (int) substr($lap->jam_buka, 0, 2);
        $tutup = (int) substr($lap->jam_tutup, 0, 2);

        return range($buka, $tutup - 1);
    }

    private function jamTerpakai(string $kodeLapangan, string $tanggal, ?string $kecuali = null): array
    {
        return Modelslotpemesanan::where('kode_lapangan', $kodeLapangan)
            ->whereDate('tanggal_pemesanan', $tanggal)
            ->when($kecuali, fn($q, $k) => $q->where('kode_pemesanan', '!=', $k))
            ->pluck('jam_mulai')
            ->map(fn($j) => (int) substr($j, 0, 2))
            ->all();
    }


    /** Jam terpilih, dalam urutan naik dan tanpa duplikat. */
    private function ambilJamTerpilih(): array
    {
        $jam = array_values(array_unique($this->jamDipilih));
        sort($jam);

        return $jam;
    }
    /** Untuk tanggal hari ini, jam yang sudah mulai atau lewat tidak bisa dipesan. */
    private function jamSudahLewat(array $jam): bool
    {
        if (! Carbon::parse($this->tanggal)->isToday()) {
            return false;
        }

        return (bool) array_filter($jam, fn($h) => $h <= now()->hour);
    }

    //edit kode
    public function bukaEdit(string $kode): void
    {
        $p = $this->cariPesanan($kode);

        if (! $p->bisaDiubah()) {
            session()->flash('error', 'Hanya pesanan yang menunggu pembayaran yang bisa diubah.');
            return;
        }

        $this->resetErrorBag();
        $this->kodeEdit = $kode;
        $this->kodeGor = $p->kode_gor;
        $this->kodeLapangan = $p->kode_lapangan;
        $this->kodePengguna = $p->kode_pengguna;
        $this->tanggal = $p->tanggal_pemesanan->toDateString();
        // $this->totalJam = (int) $p->total_jam;
        $this->kodeSkema = $p->ref_skema_pelunasan ?? '';
        $this->kodeDiskon = $p->ref_diskon ?? '';
        $this->jamDipilih = $p->slots()
            ->pluck('jam_mulai')
            ->map(fn($j) => (int) substr($j, 0, 2))
            ->sort()
            ->values()
            ->all();

        // Diisi paling akhir supaya tidak tertimpa oleh hook updated*
        $jamAwal = (string) $p->slots()->min('jam_mulai');
        // $this->jamMulai = (int) substr($jamAwal, 0, 2);

        $this->dispatch('show-transaksi-modal');
    }

    /* ---------- scope admin ---------- */

    private function gorTerkunci(): ?string
    {
        // $admin = auth('admin')->user();

        // if (! $admin || $admin->peran === 'super_admin') {
        //     return null;
        // }

        // return $admin->kode_gor;
        return null;
    }

    private function adminKode(): string
    {
        // return auth('admin')->user()?->kode ?? 'SYSTEM';
        return 'SYSTEM';
    }

    private function cariPesanan(string $kode): Modelbookinglapangan
    {
        return Modelbookinglapangan::where('kode', $kode)
            ->when($this->gorTerkunci(), fn($q, $g) => $q->where('kode_gor', $g))
            ->firstOrFail();
    }

    /* ---------- render ---------- */

    public function render()
    {
        $gorKunci = $this->gorTerkunci();

        $lap = $this->kodeLapangan !== ''
            ? Modeldatalapangan::where('kode', $this->kodeLapangan)->first()
            : null;

        $jamSlot = [];
        $rincian = null;
        $errorRincian = null;
        $konflik = false;
        $ringkasanJam = '';
        $dipilih = $this->ambilJamTerpilih();

        if ($lap) {
            $terpakai = $this->jamTerpakai($lap->kode, $this->tanggal, $this->kodeEdit);
            $konflik = (bool) array_intersect($dipilih, $terpakai);
            $hariIni = Carbon::parse($this->tanggal)->isToday();

            foreach ($this->daftarJamOperasional($lap) as $h) {
                $jamSlot[] = [
                    'jam'      => $h,
                    'label'    => sprintf('%02d:00', $h),
                    'terpakai' => in_array($h, $terpakai, true),
                    'lewat'    => $hariIni && $h <= now()->hour,
                    'dipilih'  => in_array($h, $dipilih, true),
                ];
            }

            if ($dipilih !== []) {
                $ringkasanJam = implode(', ', array_map(fn($h) => sprintf('%02d:00', $h), $dipilih))
                    . ' (' . count($dipilih) . ' jam)';
            }

            if ($dipilih !== [] && $this->kodeSkema !== '' && ! $konflik) {
                try {
                    $rincian = $this->hitungRincian($lap, $this->kodeEdit);
                } catch (InvalidArgumentException $e) {
                    $errorRincian = $e->getMessage();
                }
            }
        }

        $detail = $this->kodeDetail !== ''
            ? $this->cariPesanan($this->kodeDetail)->load([
                'pengguna:kode,nama',
                'gor:kode,nama',
                'lapangan:kode,nama',
                'skema:kode,nama',
                'slots' => fn($q) => $q->orderBy('jam_mulai'),
            ])
            : null;

        $orders = Modelbookinglapangan::query()
            ->with(['pengguna:kode,nama', 'gor:kode,nama', 'lapangan:kode,nama'])
            ->when($gorKunci, fn($q, $g) => $q->where('kode_gor', $g))
            ->when($this->search, fn($q) => $q->where(fn($w) => $w
                ->where('kode', 'like', "%{$this->search}%")
                ->orWhere('nama_pemesan', 'like', "%{$this->search}%")))
            ->when($this->filterTanggal, fn($q) => $q->whereDate('tanggal_pemesanan', $this->filterTanggal))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->latest('created_at')
            ->paginate(10);

        return view('livewire.transaksi.transaksibooking', [
            'orders'        => $orders,
            'gors'          => Modeldatagor::where('aktif', true)
                ->when($gorKunci, fn($q, $g) => $q->where('kode', $g))
                ->orderBy('nama')->get(['kode', 'nama']),
            'lapangans'     => $this->kodeGor !== ''
                ? Modeldatalapangan::where('kode_gor', $this->kodeGor)->where('aktif', true)
                ->orderBy('nama')->get(['kode', 'nama'])
                : collect(),
            'members'       => Modelpengguna::orderBy('nama')->get(['kode', 'nama']),
            'skemas'        => Modelskemapelunasan::where('aktif', true)->orderBy('urutan')->get(),
            'statusOptions' => Modelbookinglapangan::STATUS_LABEL,
            'gorTerkunci'   => $gorKunci !== null,
            'maksJam'       => self::MAKS_JAM,
            'jamSlot'       => $jamSlot,
            'ringkasanJam'  => $ringkasanJam,
            'rincian'       => $rincian,
            'errorRincian'  => $errorRincian,
            'konflik'       => $konflik,
            'detail'        => $detail,
        ])->layout('layouts.app');
    }
}
