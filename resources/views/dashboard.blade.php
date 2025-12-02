<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="dashboard-container">
        <!-- Stats Grid -->
        <div class="dashboard-grid">
            <!-- Total Produk -->
            <div class="dashboard-card">
                <div class="dashboard-card-icon blue">📦</div>
                <div class="dashboard-card-label">Total Produk</div>
                <div class="dashboard-card-value">{{ $totalProducts }}</div>
                <div class="dashboard-card-subtext">Produk aktif</div>
            </div>

            <!-- Total Stok Value -->
            <div class="dashboard-card">
                <div class="dashboard-card-icon green">💵</div>
                <div class="dashboard-card-label">Nilai Total Stok</div>
                <div class="dashboard-card-value">Rp {{ number_format($totalStockValue ?? 0, 0, ',', '.') }}</div>
                <div class="dashboard-card-subtext">Nilai inventori</div>
            </div>

            <!-- Total Pengguna -->
            <div class="dashboard-card">
                <div class="dashboard-card-icon purple">👥</div>
                <div class="dashboard-card-label">Total Pengguna</div>
                <div class="dashboard-card-value">{{ $totalUsers ?? 0 }}</div>
                <div class="dashboard-card-subtext">Pengguna aktif</div>
            </div>
        </div>

        <!-- Alert Section -->
        @if(isset($lowStockProducts) && count($lowStockProducts) > 0)
            <div class="dashboard-alert">
                <div class="dashboard-alert-title">
                    <span class="dashboard-alert-icon">⚠️</span>
                    Stok Rendah
                </div>
                <div style="color: #7f1d1d; font-size: 0.95rem; margin-bottom: 0.75rem;">
                    Produk berikut memiliki stok ≤ 10 unit:
                </div>
                <ul class="dashboard-alert-list">
                    @foreach($lowStockProducts as $product)
                        <li class="dashboard-alert-item">
                            <strong>{{ $product->name }}</strong> - Stok: {{ $product->stock }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Recent Transactions -->
        <div class="dashboard-section-title">Pergerakan Stok Terbaru</div>
        
        <div class="dashboard-table-card">
            <table class="list-table" style="margin-bottom: 0;">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Pengguna</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions ?? [] as $transaction)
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
                            <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 2rem; color: #9ca3af;">
                                Belum ada transaksi stok
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
