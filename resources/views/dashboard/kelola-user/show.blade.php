<x-dashboard-layout :title="$title">
    <x-slot name="header">
        {{ $header }}
    </x-slot>

    <x-slot name="header_subtitle">
        {{ $header_subtitle }}
    </x-slot>

    <div class="container py-4">
        <div class="card shadow-sm p-4">
            <h5>Detail Pengguna</h5>
            <table class="table table-bordered mt-3">
                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Username</th>
                    <td>{{ $user->username }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Peran</th>
                    <td>{{ ucfirst($user->role) }}</td>
                </tr>
                <tr>
                    <th>NIDN / NIM</th>
                    <td>{{ $user->nidn ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Foto</th>
                    <td>
                        @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto" width="100"
                            class="rounded shadow-sm">
                        @else
                        <em>Tidak ada foto</em>
                        @endif
                    </td>
                </tr>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('dashboard.kelola-user.edit', $user->id) }}" class="btn btn-success">Edit</a>
                <a href="{{ route('dashboard.kelola-user.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</x-dashboard-layout>