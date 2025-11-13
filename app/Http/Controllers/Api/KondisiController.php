<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kondisi;
use App\Models\Datalansia;

class KondisiController extends Controller
{
    // 🔹 Simpan kondisi baru
    public function store(Request $request)
{
    $validated = $request->validate([
        'id_lansia' => 'required|exists:datalansia,id',
        'tanggal' => 'required|date',
        'tekanan_darah' => 'nullable|string',
        'nadi' => 'nullable|string',
        'nafsu_makan' => 'nullable|string',
        'status_obat' => 'nullable|string',
        'catatan' => 'nullable|string',
        'status' => 'nullable|string',
    ]);

    $kondisi = Kondisi::create($validated);

    // 🔹 Update status lansia di tabel datalansia
    $lansia = Datalansia::find($request->id_lansia);
    if ($lansia) {
        $lansia->status_lansia = $request->status; // atau nama kolommu
        $lansia->save();
    }

    return response()->json([
        'message' => 'Kondisi berhasil disimpan',
        'data' => $kondisi
    ], 201);
}

    // 🔹 Ambil semua kondisi berdasarkan id_lansia
    public function show($id_lansia)
    {
        $lansia = Datalansia::find($id_lansia);

        if (!$lansia) {
            return response()->json(['message' => 'Data lansia tidak ditemukan'], 404);
        }

        $riwayat = $lansia->kondisi()->orderBy('tanggal', 'desc')->get();

        return response()->json($riwayat);
    }

    // 🔹 Tambahan opsional: ambil kondisi terbaru hari ini
    public function today($nama_lansia, $tanggal)
    {
        $lansia = Datalansia::where('nama_lansia', $nama_lansia)->first();

        if (!$lansia) {
            return response()->json(['message' => 'Data lansia tidak ditemukan'], 404);
        }

        $kondisi = Kondisi::where('id_lansia', $lansia->id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        return response()->json($kondisi);
    }

    // 🔹 Tambahan opsional: ambil riwayat berdasarkan nama
    public function riwayatByNama($nama_lansia)
    {
        $lansia = Datalansia::where('nama_lansia', $nama_lansia)->first();

        if (!$lansia) {
            return response()->json(['message' => 'Data lansia tidak ditemukan'], 404);
        }

        $riwayat = Kondisi::where('id_lansia', $lansia->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json($riwayat);
    }
    // Ambil semua kondisi + nama lansia
public function index()
{
    $riwayat = Kondisi::with('lansia') // pastikan model Kondisi punya relasi lansia()
        ->orderBy('tanggal', 'desc')
        ->get();

    return response()->json($riwayat);
}
}
