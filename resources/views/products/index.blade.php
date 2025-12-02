<x-app-layout>
    <x-slot name="header">Daftar Produk</x-slot>
    <div class="app-container">
        <div class="list-card">
            <div class="list-header">
                <h3 class="list-title">Daftar Produk</h3>
                <a href="{{ route('products.create') }}" class="btn-primary">Tambah Produk</a>
            </div>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            <table class="list-table">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->no }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category }}</td>
                        <td class="text-blue-700 font-semibold">Rp {{ number_format($product->price,0,',','.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td class="list-action">
                            <a href="{{ route('products.show', $product) }}" class="btn-outline-primary">Detail</a>
                            <a href="{{ route('products.edit', $product) }}" class="btn-secondary">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" onclick="return confirm('Yakin hapus produk?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>