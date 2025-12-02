<x-app-layout>
    <x-slot name="header">Tambah Laporan</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Tambah Laporan Baru</h1>
            </div>
            <form action="{{ route('reports.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" id="title" name="title" class="form-input" required>
                    @error('title')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" class="form-textarea"></textarea>
                    @error('description')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="date" class="form-label">Tanggal</label>
                    <input type="date" id="date" name="date" class="form-input" required>
                    @error('date')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Simpan</button>
                    <a href="{{ route('reports.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>