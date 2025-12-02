<x-app-layout>
    <x-slot name="header">Tambah Role</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Tambah Role Baru</h1>
            </div>
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name" class="form-label">Nama Role</label>
                    <input type="text" id="name" name="name" class="form-input" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Simpan</button>
                    <a href="{{ route('roles.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>