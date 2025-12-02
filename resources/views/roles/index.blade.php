<x-app-layout>
    <x-slot name="header">Daftar Role</x-slot>
    <div class="app-container">
        <div class="list-card">
            <div class="list-header">
                <h3 class="list-title">Daftar Role</h3>
                <a href="{{ route('roles.create') }}" class="btn-primary">Tambah Role</a>
            </div>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            <table class="list-table">
                <thead>
                    <tr>
                        <th>Nama Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>{{ $role->name }}</td>
                        <td class="list-action">
                            <a href="{{ route('roles.show', $role) }}" class="btn-outline-primary">Detail</a>
                            <a href="{{ route('roles.edit', $role) }}" class="btn-secondary">Edit</a>
                            <form action="{{ route('roles.destroy', $role) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" onclick="return confirm('Yakin hapus role?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>