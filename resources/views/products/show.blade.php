<x-app-layout>
    <x-slot name="header">Detail Produk</x-slot>
    <div class="app-container" style="display:flex; justify-content:center; align-items:center; min-height:70vh;">
        <div style="background:#fff; border-radius:18px; box-shadow:0 6px 32px rgba(0,0,0,0.10); padding:2.5rem 2rem; max-width:900px; width:100%;">
            <div style="display:flex; gap:2.5rem; flex-wrap:wrap; align-items:flex-start;">
                <div style="flex:1 1 350px; min-width:280px;">
                    <div style="text-align:left; margin-bottom:2rem;">
                        <h1 style="font-size:2.1rem; font-weight:700; color:#2d3748; margin-bottom:0.5rem; letter-spacing:0.5px;">Detail Produk</h1>
                        <span style="display:inline-block; background:#e2e8f0; color:#4a5568; border-radius:8px; padding:0.3rem 1.2rem; font-size:1.05rem; font-weight:500; box-shadow:0 1px 4px rgba(0,0,0,0.04);">No. {{ $product->no }}</span>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:2.5rem; margin-bottom:1.5rem; align-items:start;">
                        <div>
                            <label style="font-weight:600; color:#4a5568;">Nama Produk</label>
                            <div style="font-size:1.13rem; color:#2d3748; font-weight:500; margin-top:0.2rem; word-break:break-word;">{{ $product->name }}</div>
                            <div style="margin-top:2.2rem;"></div>
                            <label style="font-weight:600; color:#4a5568;">Harga</label>
                            <div style="font-size:1.13rem; color:#3182ce; font-weight:600; margin-top:0.2rem;">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                        <div style="text-align:left; padding-left:1.5rem;">
                            <label style="font-weight:600; color:#4a5568;">Kategori</label>
                            <div style="font-size:1.01rem; color:#4a5568; margin-top:0.2rem; word-break:break-word;">{{ $product->category }}</div>
                            <div style="margin-top:2.2rem;"></div>
                            <label style="font-weight:600; color:#4a5568;">Stok</label>
                            <div style="font-size:1.13rem; color:#2d3748; font-weight:600; margin-top:0.2rem;">{{ $product->stock }}</div>
                        </div>
                    </div>
                    <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                        <a href="{{ route('products.index') }}" class="btn-cancel" style="padding:0.6rem 1.7rem; border-radius:10px; background:#3182ce; color:#fff; font-weight:600; text-decoration:none; transition:background 0.2s; box-shadow:0 2px 8px rgba(49,130,206,0.08); text-align:center; display:flex; align-items:center; justify-content:center;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3182ce'">Kembali</a>
                        <button onclick="window.print()" class="btn-submit" style="padding:0.6rem 1.7rem; border-radius:10px; background:#38a169; color:#fff; font-weight:600; border:none; cursor:pointer;">Cetak</button>
                        <button id="download-qr" class="btn-submit" style="padding:0.6rem 1.7rem; border-radius:10px; background:#f6ad55; color:#fff; font-weight:600; border:none; cursor:pointer;">Unduh PNG QR</button>
                    </div>
                </div>
                <div style="flex:0 0 220px; min-width:220px; text-align:center;">
                    <label style="font-weight:600; color:#4a5568; margin-bottom:0.5rem; display:block;">QR Code Produk</label>
                    <div id="qr-container" style="display:inline-block; background:#f7fafc; padding:1rem; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                        {!! QrCode::format('svg')->size(180)->generate($product->no . ' - ' . $product->name) !!}
                    </div>
                </div>
                <script>
                document.getElementById('download-qr').onclick = function() {
                        var svg = document.querySelector('#qr-container svg');
                        if (!svg) return alert('QR code tidak ditemukan!');
                        var xml = new XMLSerializer().serializeToString(svg);
                        var canvas = document.createElement('canvas');
                        var img = new Image();
                        img.onload = function() {
                                canvas.width = img.width;
                                canvas.height = img.height;
                                var ctx = canvas.getContext('2d');
                                ctx.drawImage(img, 0, 0);
                                var png = canvas.toDataURL('image/png');
                                var a = document.createElement('a');
                                a.href = png;
                                a.download = 'qr-produk-{{ $product->no }}.png';
                                document.body.appendChild(a);
                                a.click();
                                document.body.removeChild(a);
                        };
                        img.src = 'data:image/svg+xml;base64,' + btoa(xml);
                };
                </script>
                <style>
                @media print {
                    body * {
                        visibility: hidden !important;
                    }
                    .app-container, .app-container * {
                        visibility: visible !important;
                        color: #222 !important;
                        background: #fff !important;
                        box-shadow: none !important;
                    }
                    .btn-cancel, .btn-submit, button, nav, header, footer {
                        display: none !important;
                    }
                    .app-container {
                        position: static !important;
                        width: 100% !important;
                        max-width: 100% !important;
                        padding: 0 !important;
                        margin: 0 !important;
                        border-radius: 0 !important;
                        box-shadow: none !important;
                    }
                    .form-label {
                        font-weight: bold !important;
                        color: #222 !important;
                    }
                    #qr-container {
                        background: #fff !important;
                        box-shadow: none !important;
                        padding: 0.5rem !important;
                        border-radius: 0 !important;
                        margin-top: 1rem !important;
                    }
                }
                </style>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>