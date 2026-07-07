<?php

namespace App\Http\Controllers;

use App\Models\RegisteredCard;
use App\Models\LockerSession;

class DashboardController extends Controller
{
    /**
     * Halaman overview dashboard admin
     */
    public function index()
    {
        $totalCards = RegisteredCard::count();
        $activeCards = RegisteredCard::where('is_active', true)->count();
        $activeSessions = LockerSession::count();
        $emailsSent = LockerSession::where('email_notified', 1)->count();

        // Sesi aktif saat ini
        $currentSessions = LockerSession::orderBy('created_at', 'desc')->get();

        return view('dashboard.index', compact(
            'totalCards',
            'activeCards',
            'activeSessions',
            'emailsSent',
            'currentSessions'
        ));
    }

    /**
     * Halaman sesi & log aktivitas
     */
    public function sessions()
    {
        $sessions = LockerSession::orderBy('created_at', 'desc')->get();
        return view('sessions.index', compact('sessions'));
    }
}
