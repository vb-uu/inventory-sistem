<x-app-layout>
    <x-slot name="header">Edit Transaksi Stok</x-slot>
    <div class="app-container">
        <div class="form-container">
            <div class="form-header">
                <h1>Edit Transaksi Stok</h1>
            </div>
            <form action="{{ route('stock_transactions.update', $stockTransaction) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="product_id" class="form-label">Produk</label>
                    <select id="product_id" name="product_id" class="form-input" required>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @if($stockTransaction->product_id == $product->id) selected @endif>{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="type" class="form-label">Jenis Transaksi</label>
                    <select id="type" name="type" class="form-input" required>
                        <option value="in" @if($stockTransaction->type == 'in') selected @endif>Stok Masuk</option>
                        <option value="out" @if($stockTransaction->type == 'out') selected @endif>Stok Keluar</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <input type="number" id="quantity" name="quantity" class="form-input" value="{{ $stockTransaction->quantity }}" required>
                </div>
                <div class="form-group">
                    <label for="note" class="form-label">Catatan</label>
                    <textarea id="note" name="note" class="form-textarea">{{ $stockTransaction->note }}</textarea>
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-submit">Update</button>
                    <a href="{{ route('stock_transactions.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>