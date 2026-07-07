<?php

namespace App\Http\Controllers;

use App\Models\RegisteredCard;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Tampilkan daftar kartu terdaftar + form tambah
     */
    public function index()
    {
        $cards = RegisteredCard::orderBy('created_at', 'desc')->get();
        return view('cards.index', compact('cards'));
    }

    /**
     * Simpan kartu baru dari form dashboard
     */
    public function store(Request $request)
    {
        $request->validate([
            'rfid_uid' => 'required|string|unique:registered_cards,rfid_uid',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ], [
            'rfid_uid.required' => 'UID kartu RFID wajib diisi.',
            'rfid_uid.unique' => 'UID kartu ini sudah terdaftar.',
            'owner_name.required' => 'Nama pemilik wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        RegisteredCard::create([
            'rfid_uid' => strtoupper($request->rfid_uid),
            'owner_name' => $request->owner_name,
            'email' => $request->email,
            'is_active' => true,
        ]);

        return redirect()->route('admin.cards')->with('success', 'Kartu berhasil didaftarkan!');
    }

    /**
     * Hapus kartu terdaftar
     */
    public function destroy($id)
    {
        $card = RegisteredCard::findOrFail($id);
        $card->delete();

        return redirect()->route('admin.cards')->with('success', 'Kartu berhasil dihapus!');
    }

    /**
     * API: Cek apakah UID terdaftar (untuk ESP32)
     */
    public function check($uid)
    {
        $card = RegisteredCard::where('rfid_uid', strtoupper($uid))
                              ->where('is_active', true)
                              ->first();

        if ($card) {
            return response()->json([
                'registered' => true,
                'owner_name' => $card->owner_name,
                'email' => $card->email,
            ]);
        }

        return response()->json([
            'registered' => false,
            'message' => 'Kartu tidak terdaftar.',
        ], 404);
    }
}
