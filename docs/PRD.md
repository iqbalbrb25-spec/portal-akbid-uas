# Product Requirements Document (PRD)

**Nama Proyek:** Portal Institusi Akademi Kebidanan
**Pengembang:** Muhammad Iqbal (C030325146)
**No. Absen / Proyek:** 12
**Stack Teknologi:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL & Storage (Supabase), Vercel

---

## 1. Gambaran Umum

Portal web resmi untuk **Akademi Kebidanan** yang menyajikan informasi profil kampus, berita, pengumuman, program studi, fasilitas, serta modul khusus **Kegiatan Pengabdian Masyarakat** (penyuluhan kesehatan ibu & anak, posyandu, bakti sosial, dll.). Sistem dilengkapi panel admin berbasis _role_ untuk mengelola seluruh konten.

## 2. Fitur Halaman Publik (Tanpa Login)

1. **Hero Section:** Banner utama, tagline kampus, dan tombol aksi cepat (Lihat Program Studi / Kegiatan Pengabdian).
2. **Sambutan Direktur:** Foto direktur, nama, dan pesan singkat sambutan.
3. **Visi & Misi:** Ringkasan visi, misi, dan tujuan institusi.
4. **Program Studi:** Daftar program studi (contoh: D3 Kebidanan) lengkap dengan detail kurikulum singkat dan prospek kerja.
5. **Fasilitas:** Daftar fasilitas kampus (Laboratorium Kebidanan, Perpustakaan, Ruang Kelas, Asrama) dengan gambar.
6. **Berita:** Daftar berita kampus dengan paginasi, pencarian, dan halaman detail berbasis `slug` unik.
7. **Pengumuman:** Daftar pengumuman akademik/kemahasiswaan dengan tanggal dan halaman detail berbasis `slug` unik.
8. **Modul Khusus — Kegiatan Pengabdian Masyarakat:** Daftar kegiatan pengabdian masyarakat (judul, lokasi, tanggal pelaksanaan, kategori, dosen/mahasiswa penanggung jawab, dokumentasi foto, ringkasan hasil) dengan filter kategori/tahun, paginasi, dan halaman detail berbasis `slug` unik.
9. **Footer:** Alamat kampus, kontak, tautan cepat, dan hak cipta.

## 3. Fitur Admin Panel (Wajib Login)

- **Autentikasi:** Login dan Logout aman.
- **Dashboard:** Ringkasan jumlah berita, pengumuman, fasilitas, prodi, dan kegiatan pengabdian masyarakat.
- **CRUD Manajemen Pengguna** _(Khusus Admin)_: Tambah, ubah, hapus akun serta atur role (`admin` atau `editor`).
- **CRUD Program Studi & Fasilitas** _(Admin)_: Kelola data prodi dan fasilitas kampus beserta unggah gambar.
- **CRUD Berita & Pengumuman** _(Admin & Editor)_: Kelola konten berita dan pengumuman beserta unggah gambar.
- **CRUD Kegiatan Pengabdian Masyarakat** _(Admin & Editor)_: Kelola data kegiatan pengabdian masyarakat (`community_services`) beserta unggah gambar dokumentasi.
- **Validasi Server & Slug Unik:** Semua form divalidasi di sisi server dan `slug` otomatis dibuat unik untuk konten publik.

## 4. Hak Akses (Role-Based Access Control)

| Modul                                                 | Admin |        Editor         |
| :---------------------------------------------------- | :---: | :-------------------: |
| Manajemen Pengguna                                    |  Ya   | Tidak (403 Forbidden) |
| Program Studi & Fasilitas                             |  Ya   | Tidak (403 Forbidden) |
| Berita & Pengumuman                                   |  Ya   |          Ya           |
| Kegiatan Pengabdian Masyarakat (`community_services`) |  Ya   |          Ya           |

## 5. Rancangan Tabel Database Utama

Selain tabel bawaan Laravel (`users`, `sessions`, dll.), aplikasi memiliki minimal 5 tabel utama:

1. **`users`**: `id`, `name`, `email`, `password`, `role` (`admin` / `editor`), `timestamps`.
2. **`programs`** (Program Studi): `id`, `name`, `slug` (unique), `degree`, `description`, `image_path`, `timestamps`.
3. **`facilities`** (Fasilitas): `id`, `name`, `slug` (unique), `description`, `image_path`, `timestamps`.
4. **`news`** (Berita): `id`, `user_id` (FK), `title`, `slug` (unique), `excerpt`, `content`, `image_path`, `published_at`, `timestamps`.
5. **`announcements`** (Pengumuman): `id`, `user_id` (FK), `title`, `slug` (unique), `content`, `event_date`, `is_active`, `timestamps`.
6. **`community_services`** _(Modul Khusus)_: `id`, `user_id` (FK), `title`, `slug` (unique), `category`, `location`, `activity_date`, `lead_name`, `summary`, `content`, `image_path`, `timestamps`.

## 6. Kebutuhan Non-Fungsional & Kriteria Selesai

- **Responsif:** Tampilan rapi dan tidak pecah/overflow pada lebar layar **360 px** (mobile) dan **1366 px** (desktop).
- **Paginasi:** Daftar berita, pengumuman, dan kegiatan pengabdian masyarakat memakai paginasi.
- **Testing:** Minimal 5 _feature test_ berjalan lulus (`php artisan test`), termasuk pengujian bahwa `editor` ditolak dengan status **403** saat mengakses halaman manajemen pengguna.
- **Database Cloud & Deployment:** Berjalan di PostgreSQL Supabase, file gambar tersimpan di Supabase Storage, **Data API Supabase dinonaktifkan**, dan ter-deploy online di **Vercel**.
