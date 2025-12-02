<x-app-layout>
    <x-slot name="header">Daftar Transaksi Stok</x-slot>
    <div class="app-container">
        <div class="list-card">
            <div class="list-header">
                <h3 class="list-title">Daftar Transaksi Stok</h3>
                <a href="{{ route('stock_transactions.create') }}" class="btn-primary">Tambah Transaksi Stok</a>
            </div>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            <table class="list-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>User</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->product->name }}</td>
                        <td>
                            @if($transaction->type == 'in')
                                <span class="list-badge list-badge-in">Masuk</span>
                            @else
                                <span class="list-badge list-badge-out">Keluar</span>
                            @endif
                        </td>
                        <td>{{ $transaction->quantity }}</td>
                        <td>{{ $transaction->user->name ?? '-' }}</td>
                        <td>{{ $transaction->note }}</td>
                        <td class="list-action">
                            <a href="{{ route('stock_transactions.show', $transaction) }}" class="btn-outline-primary">Detail</a>
                            <a href="{{ route('stock_transactions.edit', $transaction) }}" class="btn-secondary">Edit</a>
                            <form action="{{ route('stock_transactions.destroy', $transaction) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" onclick="return confirm('Yakin hapus transaksi?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
