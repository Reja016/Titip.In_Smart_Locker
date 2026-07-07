<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\LockerSession;
use App\Models\RegisteredCard;
use App\Mail\ItemLeftBehindMail;

class LockerController extends Controller
{
    /**
     * Handle tap dari ESP32
     * ESP32 mengirim: uid, locker_id, weight, door_status
     */
    public function handleTap(Request $request)
    {
        $request->validate([
            'uid' => 'required|string',
            'locker_id' => 'required|string',
            'weight' => 'required|numeric',
        ]);

        $uid = strtoupper($request->uid);
        $lockerId = $request->locker_id;
        $weight = $request->weight;

        // Cek apakah UID terdaftar
        $card = RegisteredCard::where('rfid_uid', $uid)
                              ->where('is_active', true)
                              ->first();

        if (!$card) {
            return response()->json([
                'action' => 'deny',
                'message' => 'Kartu tidak terdaftar. Hubungi admin.',
            ], 403);
        }

        // Cek apakah ada sesi aktif untuk loker ini
        $session = LockerSession::where('locker_id', $lockerId)->first();

        if (!$session) {
            // SKENARIO 1: BELUM ADA SESI → MULAI TITIP
            return response()->json([
                'action' => 'unlock',
                'message' => 'Silakan masukkan barang. Pintu akan terbuka.',
                'status' => 'new_session',
            ]);
        } else {
            if ($session->rfid_uid === $uid) {
                // SKENARIO 2: PEMILIK TAP → AMBIL BARANG
                return response()->json([
                    'action' => 'unlock',
                    'message' => 'Silakan ambil barang Anda.',
                    'status' => 'owner_pickup',
                ]);
            } else {
                // SKENARIO 3: BUKAN PEMILIK → TOLAK
                return response()->json([
                    'action' => 'deny',
                    'message' => 'Loker sedang digunakan oleh orang lain.',
                ], 403);
            }
        }
    }

    /**
     * Update status loker setelah pintu ditutup kembali
     */
    public function update(Request $request)
    {
        $request->validate([
            'locker_id' => 'required|string',
            'weight' => 'required|numeric',
        ]);

        $lockerId = $request->locker_id;
        $weight = $request->weight;
        $hasItems = $weight > 20.0;
        $uid = strtoupper($request->input('uid', ''));

        $session = LockerSession::where('locker_id', $lockerId)->first();

        if (!$session) {
            if ($hasItems) {
                $card = RegisteredCard::where('rfid_uid', $uid)->first();

                LockerSession::create([
                    'rfid_uid' => $uid,
                    'owner_name' => $card ? $card->owner_name : 'Unknown',
                    'email' => $card ? $card->email : '',
                    'locker_id' => $lockerId,
                    'is_locked' => true,
                    'has_items' => true,
                    'weight' => $weight,
                    'email_notified' => 0,
                ]);

                return response()->json([
                    'status' => 'session_active',
                    'message' => 'Barang terdeteksi. Sesi penitipan dimulai.',
                    'is_locked' => true,
                ]);
            } else {
                return response()->json([
                    'status' => 'no_session',
                    'message' => 'Tidak ada barang, tidak ada sesi.',
                    'is_locked' => false,
                ]);
            }
        } else {
            if ($hasItems) {
                $session->weight = $weight;
                $session->has_items = true;
                $session->is_locked = true;
                $session->save();

                return response()->json([
                    'status' => 'session_active',
                    'message' => 'Barang masih tersimpan. Loker terkunci.',
                    'is_locked' => true,
                ]);
            } else {
                $session->delete();

                return response()->json([
                    'status' => 'session_ended',
                    'message' => 'Barang telah diambil. Sesi selesai.',
                    'is_locked' => false,
                ]);
            }
        }
    }

    /**
     * Notifikasi barang tertinggal
     */
    public function notifyLeftBehind(Request $request)
    {
        $request->validate([
            'locker_id' => 'required|string',
            'uid' => 'required|string',
            'weight' => 'required|numeric',
        ]);

        $lockerId = $request->locker_id;
        $uid = strtoupper($request->uid);
        $weight = $request->weight;

        $session = LockerSession::where('locker_id', $lockerId)
                                ->where('rfid_uid', $uid)
                                ->first();

        if (!$session) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sesi tidak ditemukan.',
            ], 404);
        }

        $card = RegisteredCard::where('rfid_uid', $uid)->first();

        if ($card && $card->email && !$session->email_notified) {
            try {
                Mail::to($card->email)->send(new ItemLeftBehindMail(
                    $card->owner_name,
                    $lockerId,
                    $uid,
                    $weight,
                    $session->created_at->format('d/m/Y H:i')
                ));

                $session->email_notified = 1;
                $session->save();

                return response()->json([
                    'status' => 'notified',
                    'message' => 'Email notifikasi terkirim ke ' . $card->email,
                    'is_locked' => true,
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'email_error',
                    'message' => 'Gagal kirim email: ' . $e->getMessage(),
                    'is_locked' => true,
                ], 500);
            }
        }

        return response()->json([
            'status' => 'already_notified',
            'message' => 'Email sudah pernah dikirim sebelumnya.',
            'is_locked' => true,
        ]);
    }

    /**
     * Status loker saat ini
     */
    public function status(Request $request)
    {
        $lockerId = $request->query('locker_id', 'LOKER-01');
        $session = LockerSession::where('locker_id', $lockerId)->first();

        if ($session) {
            return response()->json([
                'locker_id' => $lockerId,
                'status' => 'occupied',
                'rfid_uid' => $session->rfid_uid,
                'owner_name' => $session->owner_name,
                'weight' => $session->weight,
                'is_locked' => $session->is_locked,
                'has_items' => $session->has_items,
                'email_notified' => $session->email_notified,
                'session_start' => $session->created_at,
            ]);
        }

        return response()->json([
            'locker_id' => $lockerId,
            'status' => 'available',
            'is_locked' => false,
        ]);
    }

    /**
     * Heartbeat dari ESP32
     */
    public function heartbeat(Request $request)
    {
        return response()->json([
            'status' => 'ok',
            'server_time' => now()->toDateTimeString(),
        ]);
    }
}