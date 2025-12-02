<x-app-layout>
    <x-slot name="header">Daftar Laporan</x-slot>
    <div class="app-container">
        <div class="list-card">
            <div class="list-header">
                <h3 class="list-title">Daftar Laporan</h3>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('reports.create') }}" class="btn-primary no-print">Tambah Laporan</a>
                    <button onclick="window.print()" class="btn-outline-primary no-print" type="button">Print</button>
                </div>
            </div>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            <table class="list-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th class="aksi-col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->title }}</td>
                        <td>{{ $report->description }}</td>
                        <td>{{ $report->date }}</td>
                        <td>{{ $report->user->name ?? '-' }}</td>
                        <td class="list-action-reports aksi-col">
                            <a href="{{ route('reports.show', $report) }}" class="btn-outline-primary no-print">Detail</a>
                            <a href="{{ route('reports.edit', $report) }}" class="btn-secondary no-print">Edit</a>
                            <form action="{{ route('reports.destroy', $report) }}" method="POST" class="inline-form no-print">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger no-print" onclick="return confirm('Yakin hapus laporan?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
<style>
    @media print {
        body * {
            visibility: hidden !important;
        }
        .list-table, .list-table * {
            visibility: visible !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .aksi-col {
            display: none !important;
        }
        .list-table {
            position: static !important;
            width: 100% !important;
            font-size: 1rem !important;
            margin: 0 !important;
            box-shadow: none !important;
            border-collapse: collapse !important;
            border-spacing: 0 !important;
            border: 3px solid #000 !important;
            background: #fff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .list-table th, .list-table td {
            border: 2px solid #000 !important;
            padding: 10px 12px !important;
        }
        .list-table th {
            background: #f4f4f4 !important;
            font-weight: 600 !important;
        }
    }
</style>
</x-app-layout>