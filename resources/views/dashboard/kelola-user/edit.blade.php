<x-dashboard-layout :title="$title">
    <x-slot name="header">
        {{ $header }}
    </x-slot>
    <x-slot name="header_subtitle">
        {{ $header_subtitle }}
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <form action="{{ route('dashboard.kelola-user.update', $user->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control"
                        value="{{ old('username', $user->username) }}" required>
                    <small class="text-muted">Username sebelumnya: <strong>{{ $user->username }}</strong></small>
                </div>


                <div class="mb-3">
                    <label for="email" class="form-label">Email </label>
                    <input type="email" name="email" id="email" class="form-control"
                        value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="nidn" class="form-label">NIDN / NIM</label>
                    <input type="text" name="nidn" id="nidn" class="form-control"
                        value="{{ old('nidn', $user->lecturer->nidn ?? $user->student->nim ?? '') }}">
                </div>


                <div class="mb-3">
                    <label for="role" class="form-label">Peran</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="lecturer" {{ $user->role === 'lecturer' ? 'selected' : '' }}>Dosen</option>
                        <option value="student" {{ $user->role === 'student' ? 'selected' : '' }}>Mahasiswa</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Reset Password</label>
                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Masukkan password baru (opsional)">
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        required>
                </div>


                <div class="mb-3">
                    <label for="photo" class="form-label">Foto (Opsional)</label>
                    <input type="file" name="photo" id="photo" class="form-control">
                    @if ($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto" class="mt-2 rounded" width="80">
                    @endif
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('dashboard.kelola-user.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-success">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>