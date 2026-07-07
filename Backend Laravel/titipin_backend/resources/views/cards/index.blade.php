@extends('layouts.admin')
@section('title', 'Kelola Kartu')

@section('content')
<div class="mb-4">
    <h1 class="card-title" style="font-size: 24px;">Kelola Kartu RFID</h1>
    <p class="card-subtitle">Daftarkan dan kelola akses kartu loker</p>
</div>

<div class="glass-card mb-4" style="animation: fadeInUp 0.5s ease backwards; animation-delay: 0.1s;">
    <div class="card-header">
        <h2 class="card-title">Daftarkan Kartu Baru</h2>
    </div>

    <form action="{{ route('admin.cards.store') }}" method="POST">
        @csrf
        <div class="grid-3" style="align-items: end;">
            <div class="form-group mb-0">
                <label class="form-label">UID Kartu RFID</label>
                <input type="text" name="rfid_uid" class="form-control" style="text-transform: uppercase;" placeholder="Contoh: A1B2C3D4" value="{{ old('rfid_uid') }}">
                @error('rfid_uid') <span class="error-text">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group mb-0">
                <label class="form-label">Nama Pemilik</label>
                <input type="text" name="owner_name" class="form-control" placeholder="Nama lengkap" value="{{ old('owner_name') }}">
                @error('owner_name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group mb-0">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="{{ old('email') }}">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="mt-4 text-right" style="text-align: right;">
            <button type="submit" class="btn btn-primary">+ Daftarkan Kartu</button>
        </div>
    </form>
</div>

<div class="glass-card" style="animation: fadeInUp 0.5s ease backwards; animation-delay: 0.2s;">
    <div class="card-header">
        <h2 class="card-title">Kartu Terdaftar</h2>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>UID Kartu</th>
                    <th>Nama Pemilik</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Terdaftar Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cards as $card)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $card->rfid_uid }}</code></td>
                        <td>{{ $card->owner_name }}</td>
                        <td>{{ $card->email }}</td>
                        <td>
                            @if($card->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>{{ $card->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.cards.destroy', $card->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" onclick="return confirm('Yakin ingin menghapus kartu ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 40px;">
                            <div style="font-size: 40px; margin-bottom: 10px;">💳</div>
                            <div style="color: var(--text-muted);">Belum ada kartu terdaftar</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
