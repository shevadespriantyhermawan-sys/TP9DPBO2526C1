# TP9 DPBO - MVP Rekrutmen (Kandidat & Lowongan)

Aplikasi PHP dengan pola **Model-View-Presenter (Strict Passive View)** untuk mengelola data kandidat dan lowongan pekerjaan.

Saya Sheva Desprianty Hermawan dengan NIM [2511645] mengerjakan Tugas Praktikum 9 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin


## Desain Program

### Tabel (database `mvp_kandidat_db`)
| Tabel | Kolom |
|---|---|
| `kandidat` | id, nama, posisi, domisili, skorTes, pengalamanTahun |
| `lowongan` | id, judul, departemen, tipe, lokasi, kuota, batasLamaran |

Kedua tabel berdiri sendiri (tanpa foreign key).

### Komponen
| Lapisan | Kandidat | Lowongan | Tugas |
|---|---|---|---|
| Kontrak Model | `KontrakModel` | `KontrakModelLowongan` | Daftar method akses data |
| Model | `TabelKandidat`, `Kandidat` | `TabelLowongan`, `Lowongan` | Query dengan prepared statement dan mapping ke objek |
| Kontrak View | `KontrakView` | `KontrakViewLowongan` | Daftar method render |
| View | `ViewKandidat` | `ViewLowongan` | Membaca template HTML dan mengganti token |
| Kontrak Presenter | `KontrakPresenter` | `KontrakPresenterLowongan` | Daftar aksi |
| Presenter | `PresenterKandidat` | `PresenterLowongan` | Validasi, memanggil Model, merakit baris tabel |

`DB` adalah kelas induk koneksi PDO. `index.php` berperan sebagai router.

View tidak memuat Model/Entity, tidak memakai `foreach`, dan tidak memakai `count()`.

## Alur Program
1. `index.php` membaca `module` (`kandidat` bawaan, atau `lowongan`) lalu membuat Model, View, dan Presenter.
2. **Read**: Presenter mengambil data dari Model, menghitung total, merakit baris `<tr>`, lalu View mengisi `{{TABLE_ROWS}}` dan `{{TOTAL_DATA}}`.
3. **Create**: `screen=add` menampilkan form. Saat disimpan (POST `action=tambah`), Presenter memvalidasi lalu Model menjalankan `INSERT`.
4. **Update**: `screen=edit&id=N` menampilkan form berisi data lama. POST `action=ubah` menjalankan `UPDATE`.
5. **Delete**: tombol Hapus meminta konfirmasi, lalu POST `action=hapus` menjalankan `DELETE`.
6. Setelah Create/Update/Delete, halaman diarahkan kembali ke daftar. Input yang tidak valid ditolak dengan pesan.

## Cara Menjalankan
1. Salin folder `project/` ke `htdocs/` (XAMPP) atau `www/` (Laragon), beri nama `MVP_Kandidat`.
2. Import `mvp_db.sql` lewat phpMyAdmin.
3. Buka `http://localhost/MVP_Kandidat`.

Membutuhkan PHP 8.1 atau lebih baru.

## Dokumentasi
Screen record: [dokumentasi/demo.mp4](dokumentasi/demo.mp4)
