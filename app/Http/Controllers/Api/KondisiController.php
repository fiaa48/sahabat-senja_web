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

        // Simpan kondisi baru
        $kondisi = Kondisi::create($validated);

        // 🔹 Update status_lansia di tabel datalansia
        $lansia = Datalansia::find($request->id_lansia);
        if ($lansia) {
            $lansia->status_lansia = $request->status ?? $lansia->status_lansia;
            $lansia->save();
        }

        return response()->json([
            'message' => 'Kondisi berhasil disimpan',
            'data' => $kondisi,
        ], 201);
    }

    // 🔹 Ambil semua kondisi (semua lansia)
    public function index()
    {
        // pastikan relasi sudah betul di model Kondisi.php
        $riwayat = Kondisi::with('lansia:id,nama_lansia')
            ->orderBy('tanggal', 'desc')
            ->get();

        $data = $riwayat->map(function ($item) {
            return [
                'id' => $item->id,
                'id_lansia' => $item->id_lansia,
                'nama_lansia' => $item->lansia->nama_lansia ?? '-', // ✅ ambil dari relasi
                'tanggal' => $item->tanggal,
                'tekanan_darah' => $item->tekanan_darah,
                'nadi' => $item->nadi,
                'nafsu_makan' => $item->nafsu_makan,
                'status_obat' => $item->status_obat,
                'catatan' => $item->catatan,
                'status' => $item->status,
            ];
        });

        return response()->json($data);
    }

    // 🔹 Ambil semua kondisi berdasarkan id_lansia (riwayat per lansia)
    public function show($id_lansia)
    {
        $lansia = Datalansia::find($id_lansia);

        if (!$lansia) {
            return response()->json(['message' => 'Data lansia tidak ditemukan'], 404);
        }

        $riwayat = $lansia->kondisi()->orderBy('tanggal', 'desc')->get();

        $data = $riwayat->map(function ($item) use ($lansia) {
            return [
                'id' => $item->id,
                'id_lansia' => $item->id_lansia,
                'nama_lansia' => $lansia->nama_lansia,
                'tanggal' => $item->tanggal,
                'tekanan_darah' => $item->tekanan_darah,
                'nadi' => $item->nadi,
                'nafsu_makan' => $item->nafsu_makan,
                'status_obat' => $item->status_obat,
                'catatan' => $item->catatan,
                'status' => $item->status,
            ];
        });

        return response()->json($data);
    }

    // 🔹 Ambil kondisi hari tertentu berdasarkan nama lansia & tanggal
    public function today($nama_lansia, $tanggal)
    {
        $lansia = Datalansia::where('nama_lansia', $nama_lansia)->first();

        if (!$lansia) {
            return response()->json(['message' => 'Data lansia tidak ditemukan'], 404);
        }

        $kondisi = Kondisi::where('id_lansia', $lansia->id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if (!$kondisi) {
            return response()->json(['message' => 'Belum ada data kondisi untuk tanggal ini'], 404);
        }

        return response()->json([
            'id' => $kondisi->id,
            'id_lansia' => $kondisi->id_lansia,
            'nama_lansia' => $lansia->nama_lansia,
            'tanggal' => $kondisi->tanggal,
            'tekanan_darah' => $kondisi->tekanan_darah,
            'nadi' => $kondisi->nadi,
            'nafsu_makan' => $kondisi->nafsu_makan,
            'status_obat' => $kondisi->status_obat,
            'catatan' => $kondisi->catatan,
            'status' => $kondisi->status,
        ]);
    }

    // 🔹 Ambil semua riwayat kondisi berdasarkan nama lansia
    public function riwayatByNama($nama_lansia)
    {
        $lansia = Datalansia::where('nama_lansia', $nama_lansia)->first();

        if (!$lansia) {
            return response()->json(['message' => 'Data lansia tidak ditemukan'], 404);
        }

        $riwayat = Kondisi::where('id_lansia', $lansia->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $data = $riwayat->map(function ($item) use ($lansia) {
            return [
                'id' => $item->id,
                'id_lansia' => $item->id_lansia,
                'nama_lansia' => $lansia->nama_lansia,
                'tanggal' => $item->tanggal,
                'tekanan_darah' => $item->tekanan_darah,
                'nadi' => $item->nadi,
                'nafsu_makan' => $item->nafsu_makan,
                'status_obat' => $item->status_obat,
                'catatan' => $item->catatan,
                'status' => $item->status,
            ];
        });

        return response()->json($data);
    }
}
