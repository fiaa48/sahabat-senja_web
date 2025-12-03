<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Grafik;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // === LAPORAN PEMASUKAN ===
    public function laporanpemasukan()
    {
        $pemasukan = Pemasukan::orderBy('tanggal', 'desc')->get();

        // Data dummy jika tabel kosong
        if ($pemasukan->isEmpty()) {
            $pemasukan = collect([
                (object)['tanggal' => '2025-10-01', 'sumber' => 'Donasi A', 'jumlah' => 1500000],
                (object)['tanggal' => '2025-10-05', 'sumber' => 'Donasi B', 'jumlah' => 2000000],
            ]);
        }

        return view('admin.laporanpemasukan.index', compact('pemasukan'));
    }

    // === LAPORAN PENGELUARAN ===
    public function laporanpengeluaran()
    {
        $pengeluaran = Pengeluaran::orderBy('tanggal', 'desc')->get();

        // Data dummy jika tabel kosong
        if ($pengeluaran->isEmpty()) {
            $pengeluaran = collect([
                (object)['tanggal' => '2025-10-03', 'keterangan' => 'Pembelian Obat', 'jumlah' => 500000],
                (object)['tanggal' => '2025-10-07', 'keterangan' => 'Makanan Lansia', 'jumlah' => 700000],
            ]);
        }

        return view('admin.laporanpengeluaran.index', compact('pengeluaran'));
    }

    // === GRAFIK KESELURUHAN ===
    public function grafikKeseluruhan()
    {
        // Ambil data dari model Pemasukan dan Pengeluaran
        $pemasukanData = Pemasukan::selectRaw('MONTH(tanggal) as bulan, SUM(jumlah) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $pengeluaranData = Pengeluaran::selectRaw('MONTH(tanggal) as bulan, SUM(jumlah) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Konversi ke array dengan key bulan
        $pemasukan = [];
        $pengeluaran = [];

        foreach ($pemasukanData as $item) {
            $pemasukan[$item->bulan] = $item->total;
        }

        foreach ($pengeluaranData as $item) {
            $pengeluaran[$item->bulan] = $item->total;
        }

        // Label bulan
        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Siapkan data untuk 12 bulan
        $dataPemasukan = [];
        $dataPengeluaran = [];

        for ($i = 1; $i <= 12; $i++) {
            $dataPemasukan[] = $pemasukan[$i] ?? 0;
            $dataPengeluaran[] = $pengeluaran[$i] ?? 0;
        }

        // Hitung total
        $totalPemasukan = array_sum($dataPemasukan);
        $totalPengeluaran = array_sum($dataPengeluaran);
        $saldoBersih = $totalPemasukan - $totalPengeluaran;

        // Jika tidak ada data, berikan data contoh
        if ($totalPemasukan == 0 && $totalPengeluaran == 0) {
            $dataPemasukan = [5250000, 4800000, 5200000, 5100000, 5300000, 5500000, 0, 0, 0, 0, 0, 0];
            $dataPengeluaran = [3100000, 2850000, 2800000, 2950000, 3000000, 2900000, 0, 0, 0, 0, 0, 0];
            $totalPemasukan = 31150000;
            $totalPengeluaran = 17600000;
            $saldoBersih = 13550000;
        }

        // Kirim data ke view
        return view('admin.grafikkeseluruhan.index', compact(
            'bulanLabels',
            'dataPemasukan',
            'dataPengeluaran',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoBersih'
        ));
    }

    // === METHOD UNTUK MENGISI DATA GRAFIK (Opsional) ===
    public function syncGrafikData()
    {
        // Hapus data grafik lama
        Grafik::truncate();

        // Ambil data pemasukan per bulan
        $pemasukanPerBulan = Pemasukan::selectRaw('MONTH(tanggal) as bulan, SUM(jumlah) as total, MAX(tanggal) as last_date')
            ->groupBy('bulan')
            ->get();

        foreach ($pemasukanPerBulan as $item) {
            Grafik::create([
                'kategori' => 'pemasukan',
                'jumlah' => $item->total,
                'bulan' => Carbon::createFromDate(null, $item->bulan, 1)->format('Y-m-d'),
            ]);
        }

        // Ambil data pengeluaran per bulan
        $pengeluaranPerBulan = Pengeluaran::selectRaw('MONTH(tanggal) as bulan, SUM(jumlah) as total, MAX(tanggal) as last_date')
            ->groupBy('bulan')
            ->get();

        foreach ($pengeluaranPerBulan as $item) {
            Grafik::create([
                'kategori' => 'pengeluaran',
                'jumlah' => $item->total,
                'bulan' => Carbon::createFromDate(null, $item->bulan, 1)->format('Y-m-d'),
            ]);
        }

        return redirect()->route('admin.grafikkeseluruhan')
            ->with('success', 'Data grafik berhasil disinkronisasi!');
    }
}
