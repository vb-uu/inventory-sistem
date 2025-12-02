<x-app-layout>
    <x-slot name="header">Edit Laporan</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Edit Laporan</h1>
            </div>
            <form action="{{ route('reports.update', $report) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" id="title" name="title" class="form-input" value="{{ $report->title }}" required>
                    @error('title')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" class="form-textarea">{{ $report->description }}</textarea>
                    @error('description')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="date" class="form-label">Tanggal</label>
                    <input type="date" id="date" name="date" class="form-input" value="{{ $report->date }}" required>
                    @error('date')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="{{ route('reports.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>