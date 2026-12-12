@extends('layouts.admin')

@section('title', 'Dashboard Kepala Komisi')
@section('page-title', 'Dashboard Utama')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-primary mb-2">Role: Kepala Komisi (Admin)</span>
            <h4 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}!</h4>
            <p class="text-muted mb-0 small">
                Jabatan: <strong>{{ Auth::user()->jabatan ?? 'Belum diatur' }}</strong> |
                No. HP: <strong>{{ Auth::user()->no_hp ?? 'Belum diatur' }}</strong>
            </p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm fw-semibold">
            Lengkapi / Edit Profil
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-muted small fw-semibold">Total Bidang Pengawasan</div>
                <div class="fs-3 fw-bold text-primary mt-1">0</div>
                <div class="small text-muted mt-1">Bidang terdaftar dalam komisi</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-muted small fw-semibold">Agenda Pengawasan Aktif</div>
                <div class="fs-3 fw-bold text-success mt-1">0</div>
                <div class="small text-muted mt-1">Jadwal pengawasan berjalan</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-muted small fw-semibold">Laporan Kegiatan Masuk</div>
                <div class="fs-3 fw-bold text-dark mt-1">0</div>
                <div class="small text-muted mt-1">Total laporan lapangan dari staff</div>
            </div>
        </div>
    </div>
</div>
@endsection