@extends('layouts.user')

@section('title', 'Beranda Staff Komisi')
@section('page-title', 'Beranda Staff Lapangan')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-success mb-2">Role: Staff Komisi (User)</span>
            <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
            <p class="text-muted mb-0 small">
                Jabatan: <strong>{{ Auth::user()->jabatan ?? 'Belum diatur' }}</strong> |
                No. HP: <strong>{{ Auth::user()->no_hp ?? 'Belum diatur' }}</strong>
            </p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-success btn-sm fw-semibold">
            Lengkapi / Edit Profil
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-1">Daftar Agenda Pengawasan Tersedia</h6>
        <p class="text-muted small mb-0">
            Belum ada jadwal agenda pengawasan yang diterbitkan oleh Kepala Komisi saat ini.
        </p>
    </div>
</div>
@endsection