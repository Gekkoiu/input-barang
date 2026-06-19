# Dokumentasi Struktur Database - Input Barang

Dokumen ini berisi spesifikasi teknis dan pemetaan field untuk modul Input Barang yang digunakan sebagai referensi pembuatan kode PHP.

## [cite_start]1. Struktur Tabel: `Tabel Barang` [cite: 2]

Berikut adalah detail kolom, tipe data, dan pemetaan field dari dokumen sumber:

| Nama Kolom | Tipe Data | Pemetaan Field (UI) | Keterangan / Formula |
| :--- | :--- | :--- | :--- |
| `Idbarang` | `char(15)` | [cite_start]No Barang [cite: 2] | ID unik barang (Primary Key) |
| `Nama` | `char(40)` | [cite_start]Nama Barang [cite: 2] | Nama lengkap produk |
| `Kelompok` | `char(3)` | [cite_start]Kelompok [cite: 2] | Kategori atau kelompok barang |
| `Stok` | `integer(8)` | [cite_start]Jumlah Stok [cite: 2] | Sisa stok di gudang |
| `Harga` | `integer(8)` | [cite_start]Harga Pokok [cite: 2] | Harga modal awal |
| `Satuan` | `char(5)` | [cite_start]Satuan [cite: 2] | Satuan barang (pcs, pack, dll) |
| `perdus` | `integer(8)` | [cite_start]Jumlah Perdus [cite: 2] | Konversi jumlah dalam dus |
| `Margin1` | `integer(8)` | [cite_start]Margin % [cite: 2] | Persentase keuntungan |
| `Harga1` | [cite_start]`integer(8)` | harga Rp [cite: 2] | [cite_start]Formula: (margin1 / harga * 100) [cite: 2] |
| `Jual` | `integer(8)` | [cite_start]Jual reguler [cite: 2] | [cite_start]Formula: (harga + harga1) [cite: 2] |
| `Supplyer` | `char(5)` | [cite_start]Suplyer [cite: 2] | Kode atau ID supplier |
| `Batas_diskon` | `integer(8)` | [cite_start]Batas Diskon Barang [cite: 2] | Batas minimal untuk diskon |
| `Jumlah_diskon`| `integer(8)` | [cite_start]Jumlah diskon Rupiah [cite: 2]| Potongan harga dalam Rupiah |

> [cite_start]**Catatan Tambahan:** > Beberapa field pada dokumen fisik (Page 1) mengalami salah pembacaan teks (*OCR error*) seperti 'Felompok', 'Junkah Stock', dan 'Supler'[cite: 1]. [cite_start]Struktur di atas telah disesuaikan dengan skema database yang valid pada sistem[cite: 2].