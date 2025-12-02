<x-app-layout>
    <x-slot name="header">Tambah Produk</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Tambah Produk Baru</h1>
            </div>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <!-- Nomor produk otomatis, tidak perlu input manual -->
                <!-- Jika ingin menampilkan nomor urut berikutnya, bisa tambahkan di sini sebagai readonly -->
                <div class="form-group">
                    <label for="no" class="form-label">Nomor Produk</label>
                    <input type="number" id="no" name="no" class="form-input" value="{{ (\App\Models\Product::max('no') ?? 0) + 1 }}" readonly>
                </div>
                <div class="form-group">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" id="name" name="name" class="form-input" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="category" class="form-label">Kategori</label>
                    <input type="text" id="category" name="category" class="form-input">
                    @error('category')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="price" class="form-label">Harga</label>
                    <input type="number" id="price" name="price" class="form-input" step="0.01" required>
                    @error('price')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" id="stock" name="stock" class="form-input" required>
                    @error('stock')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Simpan</button>
                    <a href="{{ route('products.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>