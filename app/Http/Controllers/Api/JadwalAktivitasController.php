<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JadwalAktivitas;
use Illuminate\Http\Request;

class JadwalAktivitasController extends Controller
{
    public function index()
    {
        $jadwal = JadwalAktivitas::orderBy('tanggal')->get();
        return response()->json($jadwal);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'waktu' => 'required|string|max:50',
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string|max:100',
            'peserta' => 'nullable|string|max:100',
            'tanggal' => 'required|date',
        ]);

        $jadwal = JadwalAktivitas::create($validated);
        return response()->json(['jadwal' => $jadwal], 201);
    }

    public function updateCompleted(Request $request, $id)
    {
        $jadwal = JadwalAktivitas::findOrFail($id);
        $jadwal->completed = $request->input('completed', false);
        $jadwal->save();

        return response()->json(['jadwal' => $jadwal]);
    }
}
