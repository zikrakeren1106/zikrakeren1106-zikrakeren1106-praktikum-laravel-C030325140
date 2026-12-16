# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar Belakang dan Tujuan

Portal profil resmi Politeknik Negeri Banjarmasin sebagai pusat informasi mengenai institusi, program studi, fasilitas, berita, dan pengumuman yang kontennya dikelola oleh admin.

## 2. Pengguna

- Pengunjung: calon mahasiswa, mahasiswa, orang tua, dan mitra.
- Editor: mengelola berita dan pengumuman.
- Admin: mengelola seluruh konten dan pengguna.

## 3. Fitur Publik

- Beranda (hero slider, sambutan pimpinan, berita, pengumuman, testimoni).
- Profil institusi (visi dan misi).
- Program studi.
- Fasilitas.
- Detail dan pencarian berita.
- Footer berisi tautan sistem informasi.

## 4. Fitur Admin

- Login.
- Dashboard.
- CRUD hero slider.
- CRUD sambutan.
- CRUD visi dan misi.
- CRUD berita.
- CRUD pengumuman.
- CRUD program studi.
- CRUD fasilitas.
- CRUD testimoni.
- CRUD tautan.
- CRUD pengguna.

## 5. Hak Akses

- Admin: memiliki akses ke seluruh modul.
- Editor: hanya memiliki akses untuk mengelola berita dan pengumuman.

## 6. Data

- users
- posts
- pages
- study_programs
- facilities
- hero_slides
- testimonials
- site_links

## 7. Kebutuhan Non-Fungsional

- Tampilan responsif.
- Validasi di server.
- CSRF protection.
- Password menggunakan hash.
- Paginasi.
- Slug unik.

## 8. Teknologi

- Laravel 13.
- Blade.
- Tailwind CSS.
- Alpine.js.
- MySQL (lokal).

Kode harus portabel ke PostgreSQL dengan menggunakan Eloquent dan menghindari SQL khusus MySQL.

## 9. Di Luar Lingkup

- PMB online.
- SIAKAD.
- Pembayaran.

## 10. Kriteria Selesai

- Konten yang disimpan admin tampil di halaman publik.
- Editor mendapatkan akses ditolak (403) ketika membuka manajemen pengguna.
- Tampilan rapi pada lebar layar 360 px dan 1366 px.

## 11. Fitur Khas Institusi

- Informasi kegiatan dan prestasi mahasiswa.

Kriteria selesai:
- Admin dapat menambahkan informasi kegiatan dan prestasi mahasiswa.
- Informasi yang disimpan dapat ditampilkan pada halaman publik.