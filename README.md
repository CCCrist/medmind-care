# MedMind Care — Integrated Digital Health, Telemedicine & Psychological Triage Ecosystem

**MedMind Care** adalah platform kesehatan digital terintegrasi (*end-to-end*) berbasis **Laravel 11** dan **PostgreSQL** yang menyatukan skrining triase medis & psikologis berbasis klinis, telekonsultasi *real-time*, *closed-loop E-Pharmacy* (Apotek Mitra), *cashless E-Claim* (Asuransi & TPA), serta analitik kesehatan populasi B2B dalam satu ekosistem yang mematuhi **UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)**.

---

## Arsitektur & Alur Ekosistem Terpadu

MedMind Care menghubungkan **6 peran pengguna (*Role-Based Access Control*)** dalam satu aliran data klinis dan finansial tanpa input ulang (*single source of truth*):

```text
[1. PASIEN]
   │ 1. Skrining Triase Medis / Psikologis + Deteksi Red Flag Darurat
   │ 2. Booking Praktisi (On-Demand / Slot Terjadwal) + Cek Kuota B2B / Polis Asuransi
   ▼
[2. PRAKTISI (Dokter Umum & Psikolog Klinis)]
   │ 3. Tinjau Ringkasan S-O-A-P & Otorisasi Skor Triase (Clinician-Mediated Disclosure)
   │ 4. Telekonsultasi (Chat & Jitsi Meet) + Pilih Obat Formularium + Akhiri Sesi
   ├─────────────────────────────────────────────┐
   ▼                                             ▼
[3. APOTEK MITRA (Pharmacist)]            [4. E-CLAIM ENGINE & ASURANSI (Verifier)]
   │ 5. Pasien Pilih Apotek Tujuan               │ 6. Bundling Biaya Konsultasi + Obat
   │ 7. Validasi Token RX & Dispensing Obat      │ 8. Audit Klinis SOAP & Approval Cashless
   └─────────────────────┬───────────────────────┘
                         ▼
       [5. ADMIN INSTITUSI B2B & SUPER ADMIN]
          9. Analitik Agregat Anonim, Tagihan PDF B2B & Immutable Audit Log (UU PDP)
```

## Fitur Utama

### 1. Automated Digital Triage & Clinical Decision Support
* **Skrining Pra-Konsultasi Terstruktur:** Kuesioner 10 butir adaptasi klinis (PHQ-9 & GAD-7) untuk kategori psikologis serta anamnesis gejala terstruktur untuk medis umum menggunakan bahasa yang mudah dipahami pasien.
* **Deteksi *Red Flag* & Proteksi Darurat:** Memblokir konsultasi daring secara otomatis apabila terdeteksi indikator kegawatdaruratan medis maupun risiko krisis psikologis, lalu mengarahkan pasien ke layanan IGD (119) atau Hotline Krisis Kemenkes (119 ext. 8).
* **Kalkulasi Skor, Probabilitas Prediksi, & AI SOAP Summary:** Mengolah jawaban pasien menjadi skor urgensi, distribusi probabilitas kondisi klinis, dan ringkasan catatan medis format **SOAP** menggunakan **Groq API** (dilengkapi *deterministic fallback* otomatis).

### 2. Privasi Data Klinis & *Clinician-Mediated Disclosure* (UU PDP)
* **Pencegahan *Self-Diagnosis*:** Pasien tidak langsung melihat skor mentah maupun probabilitas prediksi untuk menghindari kepanikan dan salah tafsir mandiri.
* **Otorisasi Pembukaan Skor oleh Praktisi:** Dokter atau psikolog memiliki wewenang klinis untuk membuka/membagikan ringkasan skor awal ke ruang konsultasi pasien **khusus jika skor berada di bawah ambang risiko (`< 12`) dan bebas *Red Flag***.
* **Immutable Audit Log:** Mencatat setiap aktivitas akses rekam medis dan pelepasan data oleh praktisi lengkap dengan waktu akses dan alamat IP.

### 3. Multi-Praktisi, Penjadwalan Fleksibel, & Ruang Telekonsultasi
* **Mode Konsultasi Ganda:** Pasien dapat memilih **Konsultasi Segera (*On-Demand*)** berdasarkan status *online* praktisi, atau memesan **Janji Temu Terjadwal (*Scheduled Slot Booking*)** dengan validasi anti-bentrok (*double-booking prevention*).
* **Manajemen Jadwal Mandiri Praktisi:** Dokter dan psikolog dapat mengatur status *online/offline* serta mengelola hari dan jam praktik rutin secara mandiri.
* **Longitudinal Symptom Tracker:** Grafik perkembangan skor skrining pasien lintas sesi di ruang kerja praktisi untuk memantau efektivitas intervensi.
* **Telekonsultasi Terintegrasi & E-Prescription PDF:** Dilengkapi ruang obrolan sesi, integrasi video call **Jitsi Meet**, serta unduhan dokumen rekomendasi/resep digital berformat **PDF** dengan **QR Code** verifikasi keaslian lokal.

### 4. Skema B2C, Student Pricing, & Portal Analitik B2B
* **Billing Resolver Otomatis:** Mendukung tarif reguler B2C (`Rp25.000` Dokter Umum, `Rp120.000` Psikolog Klinis), *Student Pricing* (`Rp45.000`), serta subsidi penuh (`Rp0`) bagi anggota kampus/perusahaan mitra sesuai kuota bulanan.
* **Klaim Kode Akses Mitra:** Pasien dengan email pribadi dapat menautkan akunnya ke institusi mitra menggunakan kode akses (misal `UNPAM2026`, `CORP2026`).
* **Portal Institusi B2B:** Menyajikan analitik kesehatan anggota secara **agregat anonim** (tanpa membuka identitas individu), ekspor laporan tagihan bulanan (PDF), dan pemantauan log audit UU PDP.

---

## Arsitektur & Teknologi

* **Backend Framework:** Laravel 11 (PHP 8.3+)
* **Database:** PostgreSQL (JSONB untuk jawaban triase, probabilitas klinis, & metadata audit)
* **Frontend & Autentikasi:** Laravel Breeze, Blade Templates, Tailwind CSS, Alpine.js
* **Integrasi Eksternal & Pustaka:**
  * **Groq API (`llama-3.3-70b-versatile`):** Generator ringkasan klinis pra-konseling (SOAP)
  * **Jitsi Meet:** Ruang video konsultasi terenkripsi
  * **`barryvdh/laravel-dompdf` & `simplesoftwareio/simple-qrcode`:** Penerbitan dokumen PDF klinis dan laporan B2B dengan QR verifikasi lokal

---

## Struktur Peran Pengguna (RBAC)

| Role | Hak Akses Utama |
| :--- | :--- |
| `patient` | Mengisi skrining triase, memilih praktisi & slot jadwal, melakukan pembayaran/klaim kode mitra, mengikuti sesi chat/video, dan mengunduh PDF rekomendasi. |
| `doctor` | Mengelola status online & jadwal praktik, melihat hasil triase medis & AI SOAP, melacak riwayat skor pasien, memberi rekomendasi/resep, serta mengotorisasi pembukaan skor `< 12`. |
| `psychologist` | Mengelola jadwal praktik, mengevaluasi skrining PHQ-9/GAD-7 & AI SOAP, memantau *longitudinal tracker*, serta memberikan catatan intervensi psikologis. |
| `institution_admin` | Memantau statistik pemanfaatan kuota dan distribusi urgensi secara agregat anonim, meninjau log audit UU PDP, dan mengunduh invoice PDF bulanan. |

---

## Akun Demo (Hasil Database Seeder)

Seluruh akun demo menggunakan kata sandi yang sama: **`password123`**

| Peran / Segmen | Email | Keterangan |
| :--- | :--- | :--- |
| **Pasien Umum (B2C)** | `pasien@test.com` | Tarif reguler / dapat mengklaim kode `UNPAM2026` |
| **Mahasiswa Mitra (UNPAM)** | `mahasiswa@unpam.ac.id` | Kuota gratis 2 sesi/bulan (Universitas Pamulang) |
| **Mahasiswa Mitra (UNIV)** | `mahasiswa@univ.ac.id` | Kuota gratis 2 sesi/bulan (Universitas Mitra Nusantara) |
| **Karyawan Mitra (B2B)** | `karyawan@corp.com` | Kuota gratis 3 sesi/bulan (PT Teknologi Maju Bersama) |
| **Dokter Umum 1** | `dokter@healthtech.com` | dr. Andi Pratama, M.Kes (Online, Jadwal 08:00–14:00) |
| **Dokter Umum 2** | `dokter2@healthtech.com` | dr. Nadia Larasati (Online, Jadwal 13:00–20:00) |
| **Psikolog Klinis 1** | `psikolog@healthtech.com` | Sarah Kusuma, M.Psi., Psikolog (Online, Jadwal 09:00–15:00) |
| **Psikolog Klinis 2** | `psikolog2@healthtech.com` | Dimas Ardiansyah, M.Psi., Psikolog (Online, Jadwal 13:00–19:00) |
| **Admin HR Korporasi** | `admin@corp.com` | Portal analitik & tagihan PT Teknologi Maju Bersama |
| **Admin Kampus UNPAM** | `admin@unpam.ac.id` | Portal analitik & tagihan Universitas Pamulang |

---

## Panduan Instalasi Lokal

### Prasyarat
* PHP >= 8.3 & Composer
* PostgreSQL >= 14
* Node.js & NPM

### Langkah Instalasi

1. **Clone repositori dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/USERNAME/medmind-care.git
   cd medmind-care
   ```

2. **Pasang dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi `.env` dan buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi koneksi PostgreSQL dan Groq API di file `.env`:**
   ```env
   APP_NAME="MedMind Care"
   APP_URL=http://medmind-care.test

   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=medmind_care
   DB_USERNAME=postgres
   DB_PASSWORD=password_anda

   GROQ_API_KEY=gsk_xxxxxxxxxxxxx
   ```

5. **Jalankan migrasi database beserta data seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Kompilasi aset frontend dan jalankan server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000` (atau `http://medmind-care.test` jika menggunakan Laravel Herd).

---

## Lisensi & Catatan Klinis

Proyek ini dikembangkan untuk tujuan demonstrasi sistem *HealthTech & Digital Triage*. Seluruh algoritme triase awal berfungsi sebagai pendukung keputusan klinis (*Clinical Decision Support*) bagi tenaga profesional berizin dan **tidak menggantikan penanganan gawat darurat tatap muka (IGD)**.