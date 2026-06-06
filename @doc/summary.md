# 💧 Panduan Pengembangan API Sistem Informasi Tagihan Air

File ini berisi instruksi dan arsitektur untuk pengembangan Backend Laravel. Berikan dokumen ini kepada AI Assistant untuk memastikan standar penulisan kode sesuai dengan _best practice_.

<details>
<summary><b>1. Role & Context</b></summary>

**Instruksi untuk AI:**
Bertindaklah sebagai Expert Laravel Backend Developer. Saya sedang membangun API untuk Sistem Informasi Tagihan Air. Frontend (Vue) akan dikerjakan nanti, jadi saat ini **fokus 100% pada pembuatan Backend Laravel**.

**Key Technical Decisions:**

1. **Authentication:** Menggunakan Laravel Sanctum dengan metode **Cookie-based (SPA Authentication)**.
2. **File Storage:** Disimpan di local storage server. Pastikan konfigurasi _symlink_ dan _path_ penyimpanan memperhitungkan struktur proyek di mana folder `public` dipisahkan letaknya di luar direktori utama Laravel.
3. **Denda Keterlambatan:** Tagihan jatuh tempo setiap tanggal 15. Jika lewat dari tanggal tersebut, otomatis dikenakan denda.
4. **Input Meteran:** Mendukung dua cara pencatatan: Upload foto (diproses dengan API OCR pihak ketiga) ATAU ketik manual.

</details>

<details>
<summary><b>2. Architecture Pattern (WAJIB DIIKUTI)</b></summary>

Sistem ini HARUS menggunakan arsitektur berlapis yang ketat: **Controller -> Service -> Repository**.

1. **Repository Layer:** Berisi _hanya_ logika query database (Eloquent). Buatkan _Interface_ untuk setiap Repository, lalu daftarkan (bind) di `RepositoryServiceProvider`.
2. **Service Layer:** Berisi _seluruh_ business logic (kalkulasi pemakaian, denda, pemrosesan upload file). Service hanya boleh berinteraksi dengan database melalui _Repository Interfaces_.
3. **Controller Layer:** Harus "kurus" (Thin Controller). Hanya bertugas menerima request, memanggil `FormRequest` untuk validasi, memanggil `Service` untuk proses, dan mengembalikan data menggunakan `JsonResource`.

</details>

<details>
<summary><b>3. Database Schema (DBML)</b></summary>

```dbml
Table pengguna {
  id integer [primary key, increment]
  nama varchar
  email varchar [unique]
  password varchar
  peran varchar [default: 'admin', note: 'contoh: admin, operator']
  foto_profil varchar [note: 'nullable, path gambar profil di local storage']
  created_at timestamp
  updated_at timestamp
}

Table tarif {
  id integer [primary key, increment]
  nama_kategori varchar [note: 'contoh: Tarif Dasar, Tarif Premium']
  harga_per_m3 integer [note: 'contoh: 7090, 8060']
  created_at timestamp
  updated_at timestamp
}

Table pelanggan {
  id integer [primary key, increment]
  id_pelanggan varchar [unique, note: 'contoh: C001, C002']
  nama varchar
  no_hp varchar [note: 'nullable']
  tarif_id integer
  status_aktif boolean [default: true, note: 'Untuk handle rumah kosong']
  created_at timestamp
  updated_at timestamp
}

Table pencatatan_meter {
  id integer [primary key, increment]
  pelanggan_id integer
  tanggal_pencatatan date

  // Data Meteran
  meter_awal integer
  meter_akhir integer
  pemakaian_m3 integer

  // Komponen Biaya (Snapshot)
  tarif_saat_ini integer [note: 'Harga per m3 saat itu dicatat agar tidak berubah jika master tarif diupdate']
  total_tagihan_dasar integer [note: 'pemakaian_m3 * tarif_saat_ini']

  // Penyesuaian & Denda
  denda_persen decimal [note: 'nullable, contoh: 0.1 untuk 10%']
  hasil_pembulatan integer [note: 'nullable']
  hasil_setelah_denda integer [note: 'nullable']

  // Multimedia & Status
  foto_meteran_path varchar [note: 'nullable, path gambar OCR/Manual di local storage']
  status_bayar boolean [default: false]

  created_at timestamp
  updated_at timestamp
}

Table tagihan_pdam_induk {
  id integer [primary key, increment]
  periode_bulan varchar [note: 'contoh: Januari 2026']
  meter_lalu integer
  meter_kini integer
  total_pemakaian_satuan integer
  jumlah_tagihan_rp integer
  created_at timestamp
  updated_at timestamp
}

Table laporan_bulanan {
  id integer [primary key, increment]
  periode_bulan varchar [unique, note: 'contoh: 2026-02']
  tagihan_pdam_induk_id integer [note: 'Link ke tagihan induk PDAM']

  // Agregasi Pelanggan
  total_pemakaian_pelanggan_m3 integer
  total_tagihan_pelanggan_rp integer

  // HASIL SELISIH (Loss/Result)
  selisih_pemakaian_m3 integer [note: 'Air yg hilang/mengendap/dipakai sendiri']
  selisih_keuangan_rp integer [note: 'Tagihan PDAM - Total Tagihan Pelanggan']

  catatan varchar [note: 'nullable']
  created_at timestamp
  updated_at timestamp
}

// -- Relasi (Relationships) --
Ref: pelanggan.tarif_id > tarif.id
Ref: pencatatan_meter.pelanggan_id > pelanggan.id
Ref: laporan_bulanan.tagihan_pdam_induk_id - tagihan_pdam_induk.id


Perhatian untuk AI: Kerjakan secara bertahap. Mulailah dari Step 1, dan tunggu konfirmasi saya sebelum memodifikasi file untuk Step berikutnya.

## Step 1: Database, Models & Auth Config

Buatkan file Migration untuk semua tabel di atas.

Buatkan Eloquent Models beserta relasinya. Sesuaikan config/auth.php karena tabel user menggunakan nama pengguna.

Step 2: Setup Base Architecture & Interfaces

Buatkan struktur folder app/Repositories, app/Repositories/Interfaces, dan app/Services.

Buatkan RepositoryServiceProvider dan daftarkan di konfigurasi provider Laravel.

Step 3: Autentikasi (Sanctum SPA)

Buatkan AuthRepository, AuthService, dan AuthController untuk Login, Logout, dan Get Profile.

Pastikan rute API menggunakan middleware web untuk cookie-based authentication.

Step 4: Master Data CRUD

Buatkan antarmuka (Interface), Repository, Service, dan Controller untuk tarif dan pelanggan.

Step 5: Transaksional (Pencatatan Meter & OCR)

Buat lapisan lengkap (Interface -> Repo -> Service -> Controller) untuk pencatatan_meter.

Logika di Service: Jika ada file gambar, simpan file dan siapkan mock method untuk API OCR. Hitung otomatis pemakaian_m3 = meter_akhir - meter_awal, panggil harga tarif melalui PelangganRepository, lalu hitung total_tagihan_dasar.

Step 6: Cronjob (Scheduler Denda)

Buatkan Laravel Console Command ApplyPenaltyCommand.

Panggil sebuah Service khusus yang mengecek tagihan dengan status_bayar = false setiap tanggal 16, lalu hitung dan simpan pembaruan dendanya menggunakan Repository.
```
