@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<style>
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        margin-bottom: 32px;
    }

    @media (max-width: 768px) {
        .stat-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card {
        padding: 24px;
        display: flex;
        align-items: center;
        border-radius: 16px;
        background: var(--card-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--card-border);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s, box-shadow 0.3s;
        animation: fadeInUp 0.5s ease backwards;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
    }

    .stat-card:nth-child(1) { border-left: 4px solid var(--primary); animation-delay: 0.1s; }
    .stat-card:nth-child(2) { border-left: 4px solid var(--success); animation-delay: 0.2s; }
    .stat-card:nth-child(3) { border-left: 4px solid var(--warning); animation-delay: 0.3s; }
    .stat-card:nth-child(4) { border-left: 4px solid var(--secondary); animation-delay: 0.4s; }

    .stat-icon {
        font-size: 36px;
        margin-right: 20px;
    }

    .stat-info {
        flex-grow: 1;
    }

    .stat-label {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: white;
    }
</style>

<div class="mb-4">
    <h1 class="card-title" style="font-size: 24px;">Dashboard Overview</h1>
    <p class="card-subtitle">Ringkasan status sistem loker pintar</p>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon">💳</div>
        <div class="stat-info">
            <div class="stat-label">Total Kartu Terdaftar</div>
            <div class="stat-value">{{ $totalCards }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-info">
            <div class="stat-label">Kartu Aktif</div>
            <div class="stat-value">{{ $activeCards }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔒</div>
        <div class="stat-info">
            <div class="stat-label">Sesi Aktif</div>
            <div class="stat-value">{{ $activeSessions }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📧</div>
        <div class="stat-info">
            <div class="stat-label">Email Terkirim</div>
            <div class="stat-value">{{ $emailsSent }}</div>
        </div>
    </div>
</div>

<div class="glass-card" style="animation: fadeInUp 0.5s ease backwards; animation-delay: 0.5s;">
    <div class="card-header">
        <h2 class="card-title">Sesi Aktif Saat Ini</h2>
        <p class="card-subtitle">Loker yang sedang digunakan saat ini</p>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Loker ID</th>
                    <th>UID Kartu</th>
                    <th>Pemilik</th>
                    <th>Berat (gram)</th>
                    <th>Status Email</th>
                    <th>Waktu Mulai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($currentSessions as $session)
                    <tr>
                        <td><strong>{{ $session->locker_id }}</strong></td>
                        <td><code>{{ $session->rfid_uid }}</code></td>
                        <td>{{ $session->owner_name }}</td>
                        <td>{{ $session->weight }}</td>
                        <td>
                            @if($session->email_notified == 1)
                                <span class="badge badge-success">Terkirim</span>
                            @else
                                <span class="badge badge-gray">Belum</span>
                            @endif
                        </td>
                        <td>{{ $session->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 40px;">
                            <div style="font-size: 40px; margin-bottom: 10px;">📭</div>
                            <div style="color: var(--text-muted);">Tidak ada sesi aktif saat ini</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
