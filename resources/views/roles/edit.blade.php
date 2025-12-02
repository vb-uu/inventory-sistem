<x-app-layout>
    <x-slot name="header">Edit Role</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Edit Role</h1>
            </div>
            <form action="{{ route('roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name" class="form-label">Nama Role</label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ $role->name }}" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="{{ route('roles.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>