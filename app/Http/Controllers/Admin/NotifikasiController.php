<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    // Menampilkan halaman notifikasi dengan jumlah unread
    public function index()
    {
        $user = Auth::user();
        $count = Notifikasi::where('user_id', $user->id)
                            ->where('status', 'unread')
                            ->count();

        return view('notifikasi.index', compact('count'));
    }

    // Mengubah semua notifikasi jadi read (saat diklik)
    public function markAsRead(Request $request)
    {
        $user = Auth::user();

        Notifikasi::where('user_id', $user->id)
                    ->where('status', 'unread')
                    ->update(['status' => 'read']);

        return response()->json(['success' => true]);
    }
}
