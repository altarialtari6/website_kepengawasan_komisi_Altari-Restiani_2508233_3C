@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('title', 'Profil & Kata Sandi')
@section('page-title', 'Pengaturan Profil & Kata Sandi')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Update Biodata & Foto Profil -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Informasi Biodata & Foto Profil</h6>
            </div>
            <div class="card-body p-4">
                <!-- enctype hrus ada supaya bisa edit gambar profil, jika tidak akan bernilai false hasFile di ProfileController.php -->
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Pratinjau Foto Profil -->
                    <div class="d-flex align-items-center gap-3 mb-4">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/' . $user->foto_profil) }}"
                                 alt="Foto Profil"
                                 class="rounded-circle border"
                                 style="width: 72px; height: 72px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold fs-4"
                                 style="width: 72px; height: 72px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="small text-muted">
                                Peran Sistem:
                                <span class="badge {{ $user->role === 'admin' ? 'bg-primary' : 'bg-success' }}">
                                    {{ $user->role === 'admin' ? 'Kepala Komisi (Admin)' : 'Staff Komisi (User)' }}
                                </span>
                            </div>
                        </div>
                    </div>
<!-- ini yg berhub dngn ProfileController.php -->
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="jabatan" class="form-label small fw-semibold">Jabatan</label>
                            <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                                   class="form-control @error('jabatan') is-invalid @enderror"
                                   placeholder="Contoh: Staff Pengawas Lapangan">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   placeholder="08xxxxxxxxxx">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
<!-- sampe  sini -->
                    <div class="mb-4">
                        <label for="foto_profil" class="form-label small fw-semibold">Unggah Foto Profil Baru (Opsional)</label>
                        <input type="file" id="foto_profil" name="foto_profil"
                               class="form-control @error('foto_profil') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('foto_profil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Ubah Kata Sandi -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Keamanan — Ubah Kata Sandi</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold">Kata Sandi Saat Ini</label>
                        <input type="password" id="current_password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-dark fw-semibold w-100">
                        Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection