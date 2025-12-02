<x-app-layout>
    <x-slot name="header">Edit Produk</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Edit Produk</h1>
            </div>
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="no" class="form-label">Nomor Produk</label>
                    <input type="number" id="no" name="no" class="form-input" value="{{ $product->no }}" readonly>
                </div>
                <div class="form-group">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ $product->name }}" required>
                </div>
                <div class="form-group">
                        <label for="category" class="form-label">Kategori</label>
                        <input type="text" id="category" name="category" class="form-input" value="{{ old('category', $product->category) }}">
                </div>
                <div class="form-group">
                    <label for="price" class="form-label">Harga</label>
                    <input type="number" id="price" name="price" class="form-input" value="{{ $product->price }}" required>
                </div>
                <div class="form-group">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" id="stock" name="stock" class="form-input" value="{{ $product->stock }}" required>
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="{{ route('products.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>