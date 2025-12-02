<x-app-layout>
    <x-slot name="header">Detail Role</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Detail Role</h1>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Role</label>
                <div class="form-display">{{ $role->name }}</div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('roles.index') }}" class="btn-cancel">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>