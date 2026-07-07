@extends('layouts.admin')
@section('title', 'Sesi & Log')

@section('content')
<div class="mb-4">
    <h1 class="card-title" style="font-size: 24px;">Riwayat Sesi Loker</h1>
    <p class="card-subtitle">Log aktivitas penitipan barang</p>
</div>

<div class="glass-card" style="animation: fadeInUp 0.5s ease backwards; animation-delay: 0.1s;">
    <div class="card-header">
        <h2 class="card-title">Riwayat Sesi</h2>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Loker ID</th>
                    <th>UID Kartu</th>
                    <th>Pemilik</th>
                    <th>Email</th>
                    <th>Berat (g)</th>
                    <th>Status Barang</th>
                    <th>Email Notif</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $session->locker_id }}</strong></td>
                        <td><code>{{ $session->rfid_uid }}</code></td>
                        <td>{{ $session->owner_name ?? '-' }}</td>
                        <td>{{ $session->email ?? '-' }}</td>
                        <td>{{ $session->weight }}</td>
                        <td>
                            @if($session->has_items)
                                <span class="badge badge-warning">Ada Barang</span>
                            @else
                                <span class="badge badge-gray">Kosong</span>
                            @endif
                        </td>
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
                        <td colspan="9" class="text-center" style="padding: 40px;">
                            <div style="font-size: 40px; margin-bottom: 10px;">📋</div>
                            <div style="color: var(--text-muted);">Belum ada log aktivitas loker</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
