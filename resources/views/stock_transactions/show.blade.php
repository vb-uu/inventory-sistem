<x-app-layout>
    <x-slot name="header">Detail Transaksi Stok</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Detail Transaksi Stok</h1>
            </div>
            <div class="form-group">
                <label class="form-label">Produk</label>
                <div class="form-display">{{ $stockTransaction->product->name }}</div>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis</label>
                <div class="form-display">{{ $stockTransaction->type == 'in' ? 'Masuk' : 'Keluar' }}</div>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah</label>
                <div class="form-display">{{ $stockTransaction->quantity }}</div>
            </div>
            <div class="form-group">
                <label class="form-label">User</label>
                <div class="form-display">{{ $stockTransaction->user->name ?? '-' }}</div>
            </div>
            <div class="form-group">
                <label class="form-label">Catatan</label>
                <div class="form-display">{{ $stockTransaction->note }}</div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('stock_transactions.index') }}" class="btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>