<x-app-layout>
    <x-slot name="header">Tambah Transaksi Stok</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Tambah Transaksi Stok</h1>
            </div>
            <form action="{{ route('stock_transactions.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="product_id" class="form-label">Produk</label>
                    <select id="product_id" name="product_id" class="form-select" required>
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                    @error('product_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="type" class="form-label">Jenis Transaksi</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="">Pilih Jenis</option>
                        <option value="in">Stok Masuk</option>
                        <option value="out">Stok Keluar</option>
                    </select>
                    @error('type')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <input type="number" id="quantity" name="quantity" class="form-input" required>
                    @error('quantity')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="note" class="form-label">Catatan</label>
                    <textarea id="note" name="note" class="form-textarea"></textarea>
                    @error('note')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Simpan</button>
                    <a href="{{ route('stock_transactions.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>