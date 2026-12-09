<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function index()
{
    $totalPeminjaman = Peminjaman::count();
    $totalBuku = Buku::count();
    $totalAnggota = \App\Models\User::where('role', 'anggota')->count();

    $peminjaman = Peminjaman::with('user', 'buku')
        ->latest()
        ->paginate(10);

        // 1. Peminjaman per bulan (tahun berjalan)
$peminjamanBulanan = Peminjaman::selectRaw('MONTH(tanggal_pinjam) as bulan, COUNT(*) as total')
    ->whereYear('tanggal_pinjam', date('Y'))
    ->groupByRaw('MONTH(tanggal_pinjam)')
    ->orderBy('bulan')
    ->get();

$namaBulan = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar',
    4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
    7 => 'Jul', 8 => 'Agu', 9 => 'Sep',
    10 => 'Okt', 11 => 'Nov', 12 => 'Des'
];

$chartBulan = [];
$chartJumlah = [];

foreach ($namaBulan as $nomor => $nama) {
    $chartBulan[] = $nama;

    $data = $peminjamanBulanan->firstWhere('bulan', $nomor);
    $chartJumlah[] = $data ? $data->total : 0;
}


// 2. Status peminjaman
$statusPeminjaman = Peminjaman::select('status', DB::raw('COUNT(*) as total'))
    ->groupBy('status')
    ->get();

$chartStatus = $statusPeminjaman->pluck('status');
$chartStatusJumlah = $statusPeminjaman->pluck('total');


// 3. Lima buku paling sering dipinjam
$bukuTerpopuler = DB::table('peminjaman')
    ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
    ->select('buku.judul', DB::raw('COUNT(peminjaman.id) as total'))
    ->groupBy('buku.id', 'buku.judul')
    ->orderByDesc('total')
    ->limit(5)
    ->get();

$chartBuku = $bukuTerpopuler->pluck('judul');
$chartBukuJumlah = $bukuTerpopuler->pluck('total');

   return view('admin.dashboard', compact(
    'chartBulan',
    'chartJumlah',
    'chartStatus',
    'chartStatusJumlah',
    'chartBuku',
    'chartBukuJumlah',
    'totalPeminjaman',
    'totalBuku',
    'totalAnggota',
    'peminjaman'
    ));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
