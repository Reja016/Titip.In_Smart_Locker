<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LockerSession;
use Illuminate\Support\Facades\Mail;

class CheckForgottenItems extends Command
{
    // Ini nama perintah yang akan dijalankan
    protected $signature = 'loker:cek-barang';
    protected $description = 'Mengecek barang yang tertinggal dan mengirimkan email peringatan';

    public function handle()
    {
        // Cari semua sesi di mana pintu terkunci TAPI masih ada barang (has_items = true)
        $forgottenSessions = LockerSession::where('is_locked', true)
                                          ->where('has_items', true)
                                          ->get();

        foreach ($forgottenSessions as $session) {
            
            // Siapkan alamat email tujuan. (Dalam praktiknya, UID RFID harusnya di-link ke tabel Users untuk dapat email aslinya. Untuk testing, kita tembak ke satu email admin dulu)
            $emailTujuan = 'rejadwi016@gmail.com'; // GANTI DENGAN EMAIL TUJUAN TESTING ANDA

            // Kirim Email Sederhana
            Mail::raw('Peringatan: Barang Anda terdeteksi masih tertinggal di dalam loker! (UID: '.$session->rfid_uid.') Segera ambil barang Anda.', function ($message) use ($emailTujuan) {
                $message->to($emailTujuan)
                        ->subject('🚨 PERINGATAN: Barang Tertinggal di Loker Titip.In');
            });

            // Update counter email di database
            $session->increment('email_notified');
            
            $this->info("Email peringatan dikirim untuk UID: " . $session->rfid_uid);
        }

        $this->info("Pengecekan barang tertinggal selesai.");
    }
}