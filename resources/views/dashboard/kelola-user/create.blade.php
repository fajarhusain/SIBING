<x-dashboard-layout title="Tambah User Baru">
    <x-slot name="header">
        Tambah User
    </x-slot>
    <x-slot name="header_subtitle">
        Form untuk menambahkan pengguna baru ke sistem.
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <form action="{{ route('dashboard.kelola-user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required
                        value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Peran</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin</option>
                        <option value="HoD">Kaprodi</option>
                        <option value="lecturer">Dosen</option>
                        <option value="student">Mahasiswa</option>
                    </select>
                </div>

                {{-- Field NIDN (muncul hanya jika role adalah Dosen atau HoD) --}}
                <div class="mb-3">
                    <label for="nidn" class="form-label">NIDN / NIM</label>
                    <input type="text" name="nidn" id="nidn" class="form-control"
                        value="{{ old('nidn', $user->lecturer->nidn ?? $user->student->nim ?? '') }}">
                </div>


                {{-- Field NIM (muncul hanya jika role adalah Mahasiswa) --}}
                <div class="mb-3" id="nim-field" style="display: none;">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" name="nim" id="nim" class="form-control" value="{{ old('nim') }}">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Foto (Opsional)</label>
                    <input type="file" name="photo" id="photo" class="form-control">
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('dashboard.kelola-user.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-success">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script untuk menampilkan field sesuai role --}}
    <script>
    document.getElementById('role').addEventListener('change', function() {
        const role = this.value;
        document.getElementById('nidn-field').style.display = (role === 'lecturer' || role === 'HoD') ?
            'block' : 'none';
        document.getElementById('nim-field').style.display = (role === 'student') ? 'block' : 'none';
    });
    </script>
</x-dashboard-layout>