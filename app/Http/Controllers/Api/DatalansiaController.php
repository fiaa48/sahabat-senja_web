<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Datalansia;

class DatalansiaController extends Controller
{
    // 📋 Ambil semua data lansia
    public function index()
    {
        $data = Datalansia::all();
        return response()->json($data, 200);
    }

    // ➕ Tambah data lansia baru
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_lansia' => 'required|string|max:255',
                'umur_lansia' => 'nullable|integer',
                'tempat_lahir_lansia' => 'nullable|string|max:255',
                'tanggal_lahir_lansia' => 'required|date',
                'jenis_kelamin_lansia' => 'nullable|string|max:50',
                'gol_darah_lansia' => 'nullable|string|max:5',
                'riwayat_penyakit_lansia' => 'nullable|string',
                'alergi_lansia' => 'nullable|string',
                'obat_rutin_lansia' => 'nullable|string',
                'nama_anak' => 'nullable|string|max:255',
                'alamat_lengkap' => 'nullable|string',
                'no_hp_anak' => 'nullable|string|max:20',
                'email_anak' => 'nullable|email|max:255',
                'no_kamar_lansia' => 'nullable|string|max:50',
                'status_lansia' => 'nullable|string|max:50',
                'id_keluarga' => 'nullable|integer',
            ]);

            $data = Datalansia::create($validated);

            return response()->json([
                'success' => true,
                'message' => '✅ Data lansia berhasil ditambahkan',
                'data' => $data,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '❌ Gagal menambahkan data lansia',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // 🔍 Ambil data lansia berdasarkan ID
    public function show($id)
    {
        $data = Datalansia::find($id);
        return $data ? response()->json($data, 200)
                     : response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    // ✏️ Update data lansia
    public function update(Request $request, $id)
    {
        $data = Datalansia::find($id);
        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama_lansia' => 'required|string|max:255',
            'umur_lansia' => 'nullable|integer',
            'tempat_lahir_lansia' => 'nullable|string|max:255',
            'tanggal_lahir_lansia' => 'required|date',
            'jenis_kelamin_lansia' => 'nullable|string|max:50',
            'gol_darah_lansia' => 'nullable|string|max:5',
            'riwayat_penyakit_lansia' => 'nullable|string',
            'alergi_lansia' => 'nullable|string',
            'obat_rutin_lansia' => 'nullable|string',
            'nama_anak' => 'nullable|string|max:255',
            'alamat_lengkap' => 'nullable|string',
            'no_hp_anak' => 'nullable|string|max:20',
            'email_anak' => 'nullable|email|max:255',
            'no_kamar_lansia' => 'nullable|string|max:50',
            'status_lansia' => 'nullable|string|max:50',
            'id_keluarga' => 'nullable|integer',
        ]);

        $data->update($validated);
        return response()->json(['success' => true, 'data' => $data], 200);
    }

    // 🗑️ Hapus data lansia
    public function destroy($id)
    {
        $data = Datalansia::find($id);
        if (!$data) return response()->json(['message' => 'Data tidak ditemukan'], 404);

        $data->delete();
        return response()->json(['message' => '✅ Data lansia berhasil dihapus'], 200);
    }

    // 👨‍👩‍👧 Berdasarkan nama anak (fallback untuk keluarga)
    public function getByAnak($nama_anak)
    {
        $data = Datalansia::where('nama_anak', $nama_anak)->get();
        return $data->isEmpty()
            ? response()->json(['message' => 'Tidak ada data untuk anak ini'], 404)
            : response()->json($data, 200);
    }

    // Berdasarkan ID keluarga (utama)
    public function getByKeluarga($id_keluarga)
    {
        $data = Datalansia::where('id_keluarga', $id_keluarga)->get();
        return $data->isEmpty()
            ? response()->json(['message' => 'Tidak ada data lansia untuk keluarga ini'], 404)
            : response()->json($data, 200);
    }
}
