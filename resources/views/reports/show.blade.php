<x-app-layout>
    <x-slot name="header">Detail Laporan</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Detail Laporan</h1>
            </div>
            <div class="form-group">
                <label class="form-label">Judul</label>
                <div class="form-display">{{ $report->title }}</div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <div class="form-display">{{ $report->description }}</div>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <div class="form-display">{{ $report->date }}</div>
            </div>
            <div class="form-group">
                <label class="form-label">User</label>
                <div class="form-display">{{ $report->user->name ?? '-' }}</div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('reports.index') }}" class="btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>