# Inventory System - Styling Guide

## Overview
Sistem inventory menggunakan Tailwind CSS dan custom CSS classes yang didefinisikan di `resources/css/components.css`.

## Container & Layout

### `.app-container`
Kontainer utama untuk semua halaman list dengan background gradient biru.
- Max-width: 1280px
- Padding: 2rem 1rem
- Background: Linear gradient biru muda ke biru terang

### `.list-card`
Card untuk membungkus konten list/table.
- Background: White
- Border radius: 1.5rem
- Shadow: Modern shadow dengan blur effect
- Border: 1px solid blue-100

## Typography

### `.list-title`
Judul utama halaman dengan gradient text effect.
- Font size: 2rem
- Font weight: 900
- Gradient: Biru gelap ke biru cerah
- Letter spacing: -0.5px

## Tables

### `.list-table`
Table dengan styling modern dan striping.
- Width: 100%
- Border collapse

### `.list-table thead`
Header table dengan gradient biru gelap.
- Background: Gradient biru (#2563eb ke #1d4ed8)
- Position: Sticky untuk scroll
- Text: Uppercase, white color

### `.list-table tbody tr`
Row dengan smooth transition dan hover effect.
- Even rows: Background biru muda (#f9fbff)
- Odd rows: Background putih
- Hover: Background biru dengan inner shadow

## Badges

### `.list-badge`
Badge untuk status atau kategori.
- Border radius: 9999px (fully rounded)
- Padding: 0.375rem 0.875rem
- Font: Uppercase, 0.75rem, weight 700

### `.list-badge-in`
Badge untuk transaksi masuk/pengurangan stok.
- Background: Green light (#dcfce7)
- Color: Green dark (#15803d)
- Border: Green light border

### `.list-badge-out`
Badge untuk transaksi keluar/pengurangan stok.
- Background: Red light (#fee2e2)
- Color: Red dark (#991b1b)
- Border: Red light border

## Buttons

### `.btn-primary`
Tombol utama dengan gradient biru.
- Background: Gradient biru (#2563eb ke #1d4ed8)
- Color: White
- Padding: 0.625rem 1.25rem
- Shadow: 0 4px 15px dengan blur

### `.btn-secondary`
Tombol sekunder dengan background abu-abu.
- Background: Gray light (#f3f4f6)
- Color: Gray dark (#374151)
- Border: 1px gray border
- Hover: Darker gray

### `.btn-danger`
Tombol untuk aksi delete dengan background merah.
- Background: Red light (#fee2e2)
- Color: Red dark (#991b1b)
- Border: Red light border
- Hover: Darker red dengan shadow

### `.btn-outline-primary`
Tombol outline dengan border biru.
- Background: Transparent
- Color: Blue (#2563eb)
- Border: 2px blue border
- Hover: Light blue background

## Utilities

### `.list-action`
Container untuk group button aksi.
- Display: Flex
- Gap: 0.75rem
- Flex wrap: Wrap untuk responsive

### `.inline-form`
Form inline untuk delete button.
- Display: Inline-block

### `.alert-success`
Alert untuk pesan sukses.
- Background: Green light (#dcfce7)
- Color: Green dark (#15803d)
- Border left: 4px green border
- Shadow: Subtle shadow

## Responsive Design

### Mobile (max-width: 768px)
- Container padding dikurangi
- List title: 1.5rem
- Table font size: 0.8rem
- Button padding dikurangi
- Gap di action buttons dikurangi
- List header: Flex direction column

## Color Palette

| Color | HEX | Usage |
|-------|-----|-------|
| Primary Blue | #2563eb | Buttons, headers, accents |
| Blue Dark | #1d4ed8 | Gradient end, hover states |
| Blue Light | #dbeafe | Borders, subtle backgrounds |
| Blue Lighter | #f0f9ff | Hover effects, alternating rows |
| Green | #dcfce7 | Success badge, alerts |
| Red | #fee2e2 | Danger badge, alerts |
| Gray | #f3f4f6 | Secondary buttons, backgrounds |

## File Structure

```
resources/
├── css/
│   ├── app.css (imports components.css)
│   └── components.css (main styles)
├── views/
│   ├── products/
│   │   └── index.blade.php
│   ├── stock_transactions/
│   │   └── index.blade.php
│   └── reports/
│       └── index.blade.php
```

## How to Use

### In Blade Templates

```blade
<div class="app-container">
    <div class="list-card">
        <div class="list-header">
            <h3 class="list-title">Judul Halaman</h3>
            <a href="#" class="btn-primary">Tambah</a>
        </div>
        
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        
        <table class="list-table">
            <thead>
                <tr>
                    <th>Kolom</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="list-action">
                        <a href="#" class="btn-outline-primary">Detail</a>
                        <a href="#" class="btn-secondary">Edit</a>
                        <form method="POST" class="inline-form">
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
```

## Customization

Untuk mengubah warna, edit variabel hex color di `components.css`:

```css
.btn-primary {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  /* Ubah hex codes sesuai kebutuhan */
}
```

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Mobile browsers (iOS Safari, Chrome Mobile)
- CSS features: Flexbox, Grid, Linear Gradient, Backdrop Filter
