# Requirements Document

## Introduction

E-Sert adalah aplikasi generator sertifikat berbasis Laravel 12 yang saat ini berjalan sebagai aplikasi publik tanpa autentikasi. Fitur ini mengembangkan E-Sert menjadi platform SaaS berlangganan: pelanggan mendaftar, mengelola template sertifikat sendiri, menghasilkan sertifikat satu per satu atau bulk dari CSV, dan membayar langganan untuk akses fitur. Admin mengelola pelanggan, template publik, dan statistik penggunaan.

## Glossary

- **System**: Aplikasi Laravel E-Sert SaaS (seluruh backend, frontend, dan proses batch).
- **Admin**: Pengguna dengan role `admin` yang mengelola pelanggan, template publik, dan statistik.
- **Customer**: Pengguna dengan role `customer` yang berlangganan dan mengelola sertifikat sendiri.
- **Template**: Definisi sertifikat yang terdiri dari gambar latar (PNG/JPG), daftar elemen teks (posisi X/Y relatif, font, ukuran, warna), dan pemilik (customer atau admin/publik).
- **Public_Template**: Template yang dibuat Admin dan dapat dipakai semua Customer.
- **Subscription**: Status akses berbayar Customer dengan paket, tanggal mulai, dan tanggal berakhir.
- **Subscription_Plan**: Paket langganan (nama, harga, durasi dalam hari, batas quota generate per bulan).
- **Generation_Job**: Satu proses generate sertifikat (single atau bulk) yang tercatat di riwayat.
- **CSV_Import**: File CSV berisi daftar nama peserta untuk generate bulk (maks 500 baris, maks 2 MB).
- **Certificate_Image**: File PNG hasil generate untuk satu peserta.
- **Visual_Editor**: Antarmuka web untuk mengatur posisi, font, ukuran, dan warna elemen teks pada Template dengan pratinjau langsung.
- **Quota**: Jumlah maksimum sertifikat yang dapat digenerate Customer per bulan kalender sesuai Subscription_Plan.

## Requirements

### Requirement 1: Autentikasi dan Role

**User Story:** Sebagai pengunjung, saya ingin mendaftar dan login, sehingga saya dapat mengakses fitur sesuai role saya.

#### Acceptance Criteria

1. WHEN seorang pengunjung mendaftar dengan nama (2–100 karakter), email dengan format yang valid dan belum terdaftar, serta password dengan panjang minimal 8 karakter, THEN THE System SHALL membuat akun Customer baru dengan status aktif dan mengarahkan pengunjung ke halaman login.
2. WHEN seorang pengguna login dengan kredensial yang valid, THEN THE System SHALL mengautentikasi pengguna, membuat sesi autentikasi aktif, dan mengarahkan Admin ke dashboard admin dan Customer ke dashboard pelanggan.
3. WHEN seorang pengguna login dengan kredensial yang tidak valid (email tidak terdaftar atau password salah), THEN THE System SHALL menampilkan pesan error umum tanpa membocorkan kolom mana yang salah dan tanpa membuat sesi autentikasi.
4. WHEN seorang pengguna logout, THEN THE System SHALL menghapus sesi autentikasi pengguna dan mengarahkan pengguna ke halaman login.
5. IF seorang pengguna yang belum login mengakses halaman Customer, dashboard pelanggan, dashboard admin, atau halaman khusus Admin, THEN THE System SHALL mengarahkan pengguna ke halaman login.
6. IF seorang Customer mengakses halaman khusus Admin, THEN THE System SHALL menolak akses dengan error 403.
7. IF seorang pengunjung mendaftar dengan email yang sudah terdaftar, THEN THE System SHALL menolak pendaftaran, menampilkan pesan error yang menunjukkan email sudah digunakan, dan tidak membuat akun baru.
8. IF seorang pengunjung mendaftar dengan data yang tidak valid (nama kosong atau kurang dari 2 karakter, email berformat tidak valid, atau password kurang dari 8 karakter), THEN THE System SHALL menolak pendaftaran, menampilkan pesan error yang mengidentifikasi kolom yang tidak valid, dan tidak membuat akun baru.

### Requirement 2: Manajemen Template oleh Customer

**User Story:** Sebagai Customer, saya ingin membuat dan mengelola template sertifikat sendiri, sehingga saya dapat menyesuaikan desain sertifikat dengan kebutuhan acara saya.

#### Acceptance Criteria

1. WHEN seorang Customer dengan Subscription aktif membuat Template baru dengan nama Template tidak kosong (maksimum 100 karakter) dan mengunggah gambar latar PNG/JPG berukuran maksimum 5 MB, THEN THE System SHALL menyimpan gambar tersebut dan membuat Template milik Customer.
2. IF seorang Customer dengan Subscription tidak aktif atau tanpa Subscription mencoba membuat Template baru atau menyalin Public_Template, THEN THE System SHALL menolak permintaan, menampilkan pesan error yang menunjukkan Subscription aktif diperlukan, dan tidak membuat Template.
3. WHILE seorang Customer mengedit Template di Visual_Editor, THE System SHALL menampilkan pratinjau yang mencerminkan setiap perubahan posisi, font, ukuran, dan warna elemen teks dalam waktu kurang dari 2 detik setelah perubahan dilakukan.
4. WHEN seorang Customer menyimpan perubahan Template dengan konfigurasi elemen teks valid (maksimum 10 elemen teks per Template, posisi X/Y relatif antara 0 dan 100 persen, ukuran font antara 8 dan 200, warna dalam format kode warna CSS yang valid), THEN THE System SHALL menyimpan konfigurasi elemen teks (posisi X/Y relatif, font, ukuran, warna) bersama Template.
5. IF seorang Customer menyimpan perubahan Template dengan konfigurasi elemen teks di luar batas valid (lebih dari 10 elemen teks, posisi X/Y di luar 0–100 persen, ukuran font di luar 8–200, atau warna bukan kode warna CSS valid), THEN THE System SHALL menolak penyimpanan, menampilkan pesan error validasi yang menunjukkan elemen yang tidak valid, dan mempertahankan konfigurasi Template sebelumnya.
6. WHEN seorang Customer mengunggah file latar yang bukan PNG/JPG, berukuran lebih dari 5 MB, atau gagal dibaca sebagai gambar utuh, THEN THE System SHALL menolak unggahan, menampilkan pesan error, dan tidak menyimpan file.
7. WHEN seorang Customer menghapus Template miliknya, THEN THE System SHALL menghapus Template beserta gambar latarnya dari penyimpanan.
8. IF seorang Customer mencoba mengedit atau menghapus Template milik Customer lain atau Public_Template, THEN THE System SHALL menolak akses dengan error 403 dan tidak mengubah Template tersebut.
9. WHEN seorang Customer dengan Subscription aktif menyalin Public_Template, THEN THE System SHALL membuat salinan Template milik Customer tersebut yang dapat diedit dan tidak terpengaruh oleh perubahan atau penghapusan Public_Template asalnya.

### Requirement 3: Template Publik oleh Admin

**User Story:** Sebagai Admin, saya ingin mengunggah dan mengelola template publik, sehingga semua Customer dapat memakai desain sertifikat standar yang tersedia.

#### Acceptance Criteria

1. WHEN seorang Admin membuat Template baru dengan status publik dan mengunggah gambar latar PNG/JPG berukuran maksimum 10 MB, THEN THE System SHALL menyimpan gambar tersebut dan menampilkan Template tersebut dalam daftar Public_Template untuk semua Customer.
2. IF seorang Admin mengunggah gambar latar yang bukan PNG/JPG atau berukuran lebih dari 10 MB, THEN THE System SHALL menolak unggahan, menampilkan pesan error yang menyebutkan alasan penolakan, dan tidak membuat Public_Template.
3. WHEN seorang Admin mengedit Public_Template, THEN THE System SHALL menerapkan perubahan pada tampilan daftar template publik tanpa mempengaruhi salinan Template yang sudah dibuat Customer dari Public_Template tersebut.
4. WHEN seorang Admin menghapus Public_Template, THEN THE System SHALL menghapus Public_Template dari daftar template publik dan mempertahankan salinan Template yang sudah dibuat Customer dari Public_Template tersebut tanpa perubahan.
5. IF seorang Customer mengakses form pembuatan Public_Template milik Admin, THEN THE System SHALL menolak akses dengan error 403.

### Requirement 4: Generate Sertifikat Single

**User Story:** Sebagai Customer, saya ingin membuat sertifikat satu per satu dengan mengetik nama peserta, sehingga saya dapat langsung mengunduh hasilnya.

#### Acceptance Criteria

1. WHEN seorang Customer dengan Subscription aktif mengirim nama peserta yang valid pada Template miliknya atau pada Public_Template, THEN THE System SHALL menghasilkan Certificate_Image dengan nama peserta dirender sesuai konfigurasi elemen teks (posisi X/Y relatif, font, ukuran, warna) dari Template tersebut.
2. WHILE seorang Customer berada di halaman generate single, THE System SHALL menampilkan pratinjau Certificate_Image yang memuat nama peserta terakhir yang dikirim, sebelum tombol unduhan tersedia.
3. WHEN seorang Customer mengunduh Certificate_Image, THEN THE System SHALL mengirim file PNG sebagai unduhan dengan nama peserta yang sama seperti pada pratinjau yang ditampilkan.
4. WHEN seorang Customer mengirim nama peserta yang kosong, hanya berisi spasi, atau lebih dari 100 karakter, THEN THE System SHALL menolak permintaan sebelum proses generate dijalankan, menampilkan pesan error validasi yang menyebutkan alasannya, dan tidak mengurangi Quota bulanan Customer.
5. IF Subscription Customer tidak aktif atau Quota bulanan Customer telah habis saat Customer mengirim nama peserta, THEN THE System SHALL menolak permintaan generate single, menampilkan pesan error yang menyebutkan Subscription atau Quota sebagai alasannya, dan tidak menjalankan proses generate.
6. IF proses generate Certificate_Image tidak selesai dalam 30 detik setelah nama peserta valid dikirim, THEN THE System SHALL menampilkan pesan error kegagalan generate, tidak mengirim file untuk diunduh, dan tidak mengurangi Quota bulanan Customer.

### Requirement 5: Generate Sertifikat Bulk dari CSV

**User Story:** Sebagai Customer, saya ingin menghasilkan banyak sertifikat sekaligus dari file CSV, sehingga saya tidak perlu mengetik nama satu per satu.

#### Acceptance Criteria

1. WHEN seorang Customer dengan Subscription aktif mengunggah CSV_Import beserta pilihan Template, THEN THE System SHALL membaca setiap nama dari kolom nama peserta dan membuat satu Generation_Job untuk setiap nama yang valid (tidak kosong, tidak melebihi 500 baris).
2. WHILE Generation_Job bulk sedang diproses, THE System SHALL menampilkan status progres kepada Customer berupa jumlah sertifikat yang selesai dan total sertifikat, diperbarui setiap kali satu Certificate_Image selesai dibuat.
3. WHEN semua sertifikat dalam Generation_Job selesai dibuat, THEN THE System SHALL mengemas Certificate_Image ke dalam satu file ZIP dan menyediakan tautan unduhan yang tetap dapat diakses dari riwayat Generation_Job selama minimal 24 jam setelah dibuat.
4. WHEN CSV_Import berisi baris tanpa nama atau nama kosong, THEN THE System SHALL melewati baris tersebut, tidak mengurangi Quota untuk baris yang dilewati, dan menampilkan jumlah baris yang dilewati kepada Customer saat proses selesai.
5. WHEN CSV_Import tidak berisi nama peserta sama sekali, THEN THE System SHALL menolak file dan menampilkan pesan error yang menyebutkan bahwa file tidak berisi nama peserta.
6. WHEN jumlah nama dalam CSV_Import melebihi sisa Quota Customer, THEN THE System SHALL memproses nama sebanyak sisa Quota sesuai urutan baris CSV (nama pertama sampai kuota habis) dan menampilkan kepada Customer jumlah nama yang diproses dan jumlah nama yang ditolak.
7. IF CSV_Import tidak valid (bukan file CSV, melebihi 2 MB, atau rusak), THEN THE System SHALL menolak file dan menampilkan pesan error yang menyebutkan alasan penolakan.
8. IF Subscription Customer tidak aktif pada saat mengunggah CSV_Import, THEN THE System SHALL menolak unggahan, menampilkan pesan error yang menyebutkan Subscription tidak aktif, dan tidak membuat Generation_Job.
9. WHEN jumlah baris nama dalam CSV_Import melebihi 500, THEN THE System SHALL menolak file dan menampilkan pesan error yang menyebutkan batas maksimum 500 baris nama.

### Requirement 6: Riwayat Generate Sertifikat

**User Story:** Sebagai Customer, saya ingin melihat riwayat generate sertifikat, sehingga saya dapat mengunduh kembali hasil sebelumnya.

#### Acceptance Criteria

1. WHEN status akhir sebuah Generation_Job ditetapkan, THE System SHALL mencatat satu entri riwayat berisi tanggal generate, jenis (single/bulk), nama Template yang dipakai, jumlah sertifikat yang berhasil, jumlah sertifikat yang gagal, dan status akhir dengan nilai salah satu dari: berhasil, berhasil sebagian, atau gagal.
2. WHEN seorang Customer membuka halaman riwayat, THEN THE System SHALL menampilkan hanya entri riwayat Generation_Job milik Customer tersebut, diurutkan dari yang paling baru, dengan maksimum 20 entri per halaman.
3. WHEN seorang Customer mengunduh kembali hasil dari entri riwayat bulk, THE System SHALL menyediakan file ZIP yang berisi Certificate_Image yang berhasil dibuat pada Generation_Job tersebut, termasuk ZIP kosong apabila jumlah sertifikat yang berhasil dibuat nol.
4. WHEN seorang Customer mengunduh kembali hasil dari entri riwayat single, THE System SHALL menyediakan satu file Certificate_Image dalam format PNG hasil generate tersebut.
5. WHERE Subscription Customer sedang tidak aktif, THE System SHALL tetap menyediakan akses melihat riwayat dan mengunduh kembali hasil generate sebelumnya milik Customer tersebut.
6. IF seorang Customer mengakses entri riwayat Generation_Job milik Customer lain, THEN THE System SHALL menolak akses dengan error 403 tanpa menampilkan data riwayat tersebut.
7. IF seorang Customer mengakses entri riwayat dengan pengenal Generation_Job yang tidak ditemukan di dalam sistem, THEN THE System SHALL menolak akses dengan error 404 dan tidak menampilkan entri apa pun.

### Requirement 7: Langganan (Subscription)

**User Story:** Sebagai Customer, saya ingin berlangganan agar saya dapat mengakses fitur generate sertifikat, dan sebagai Admin saya ingin mengelola paket langganan.

#### Acceptance Criteria

1. WHEN seorang Customer memilih Subscription_Plan dan pembayaran dikonfirmasi berhasil, THEN THE System SHALL mengaktifkan Subscription Customer dengan tanggal mulai sama dengan tanggal pembayaran berhasil dan tanggal berakhir sesuai durasi paket (dihitung dalam hari kalender dari tanggal mulai).
2. WHILE Subscription Customer aktif, THE System SHALL mengizinkan Customer mengakses fitur generate single, generate bulk, dan manajemen Template.
3. WHEN tanggal berakhir Subscription tercapai, THEN THE System SHALL menonaktifkan akses fitur generate dan manajemen Template dalam waktu paling lambat 1 hari, serta menampilkan ajakan memperpanjang langganan ketika Customer login atau mencoba mengakses fitur tersebut.
4. WHILE Subscription Customer tidak aktif, THE System SHALL tetap mengizinkan Customer login, melihat riwayat, dan melihat Template, namun menolak generate baru dan pembuatan Template baru.
5. WHEN jumlah Quota terpakai Customer dalam bulan berjalan mencapai batas Quota bulanan paketnya, THEN THE System SHALL menolak generate berikutnya dan menampilkan pesan bahwa Quota telah habis, sampai Quota direset pada awal bulan kalender berikutnya atau Customer melakukan upgrade paket.
6. WHEN seorang Admin membuat atau mengubah Subscription_Plan (nama, harga, durasi, Quota), THEN THE System SHALL memvalidasi bahwa nama tidak kosong (maksimum 100 karakter), harga berupa angka lebih dari 0, durasi antara 1 sampai 365 hari, dan Quota antara 0 sampai 100.000; IF validasi gagal, THEN THE System SHALL menolak perubahan dan menampilkan pesan kesalahan.
7. IF terjadi kegagalan atau pembatalan pembayaran, THEN THE System SHALL mempertahankan status Subscription sebelumnya dan menampilkan pesan kegagalan.
8. WHEN seorang Customer dengan Subscription aktif membeli paket sebelum tanggal berakhir, THEN THE System SHALL memperpanjang Subscription dari tanggal berakhir Subscription saat ini dan menambahkan Quota bulanan pada periode berikutnya.

### Requirement 8: Manajemen Pelanggan oleh Admin

**User Story:** Sebagai Admin, saya ingin mengaktifkan dan menonaktifkan akun pelanggan, sehingga saya dapat mengendalikan akses platform.

#### Acceptance Criteria

1. WHEN seorang Admin membuka halaman kelola pelanggan, THEN THE System SHALL menampilkan daftar semua Customer, diurutkan berdasarkan waktu pembuatan akun terbaru, beserta status akun (aktif/nonaktif), status Subscription (aktif/tidak aktif), dan Quota terpakai bulan ini relatif terhadap batas Quota paket Customer.
2. WHEN seorang Admin menonaktifkan seorang Customer, THEN THE System SHALL memblokir login Customer tersebut, mengakhiri semua sesi aktif Customer dalam waktu maksimal 60 detik, dan menampilkan konfirmasi kepada Admin bahwa Customer berhasil dinonaktifkan.
3. WHEN seorang Admin mengaktifkan kembali seorang Customer yang dinonaktifkan, THEN THE System SHALL mengaktifkan akses login Customer, memulihkan akses fitur generate dan manajemen Template hanya jika Subscription Customer berstatus aktif, dan menampilkan konfirmasi kepada Admin.
4. IF seorang Customer yang dinonaktifkan mencoba login, THEN THE System SHALL menolak login dengan pesan bahwa akun dinonaktifkan.
5. WHILE seorang Customer berstatus nonaktif, THE System SHALL mempertahankan data Template dan riwayat Customer tersebut tanpa perubahan maupun penghapusan.
6. IF Subscription Customer telah berakhir selama akun Customer dinonaktifkan, THEN THE System SHALL mengizinkan Customer login setelah diaktifkan kembali namun tetap menolak fitur generate dan pembuatan Template sesuai ketentuan Subscription tidak aktif.
7. IF seorang Customer yang sesinya masih aktif mengakses halaman platform dalam waktu kurang dari 60 detik setelah dinonaktifkan, THEN THE System SHALL mengakhiri sesi tersebut dan mengarahkan Customer ke halaman login dengan pesan bahwa akun dinonaktifkan.

### Requirement 9: Statistik Penggunaan oleh Admin

**User Story:** Sebagai Admin, saya ingin melihat statistik penggunaan platform, sehingga saya dapat memantau pertumbuhan dan performa layanan.

#### Acceptance Criteria

1. WHEN seorang Admin membuka halaman statistik, THEN THE System SHALL menampilkan: jumlah Customer dengan status akun aktif, jumlah Customer dengan Subscription yang tanggal berakhirnya lebih besar atau sama dengan hari ini, total sertifikat yang digenerate dalam bulan kalender berjalan (dari hari pertama hingga hari ini), dan total sertifikat yang digenerate sejak platform pertama kali digunakan; semua nilai ditampilkan sebagai angka, termasuk nilai nol.
2. WHEN seorang Admin memfilter statistik berdasarkan rentang tanggal yang valid (tanggal mulai tidak lebih besar dari tanggal akhir), THEN THE System SHALL menampilkan jumlah sertifikat yang berhasil digenerate dan jumlah Generation_Job pada rentang tersebut.
3. IF seorang Admin memasukkan rentang tanggal tidak valid (tanggal mulai lebih besar dari tanggal akhir), THEN THE System SHALL menampilkan pesan error validasi dan tidak memperbarui data statistik yang ditampilkan.
4. IF seorang pengguna bukan Admin mengakses halaman statistik, THEN THE System SHALL menolak akses dengan error 403.

### Requirement 10: Keamanan dan Validasi Umum

**User Story:** Sebagai Admin platform, saya ingin mekanisme akses dan input yang aman, sehingga data antar pelanggan terisolasi dan input berbahaya ditolak.

#### Acceptance Criteria

1. WHEN THE System menyimpan file milik seorang Customer (gambar latar Template, CSV_Import, Certificate_Image, atau file ZIP hasil generate), THEN THE System SHALL menyimpan file tersebut pada lokasi penyimpanan yang teridentifikasi secara unik milik Customer tersebut, sehingga setiap file yang tersimpan terhubung dengan tepat satu Customer.
2. THE System SHALL memvalidasi setiap unggahan file sebelum menyimpannya dengan tiga aturan: (a) tipe file sesuai konteks unggahan (PNG atau JPG untuk gambar latar Template, CSV untuk CSV_Import), (b) ukuran file tidak lebih dari batas masing-masing konteks, dan (c) isi file benar-benar sesuai dengan tipe yang diklaim.
3. IF salah satu dari ketiga validasi pada kriteria 2 gagal, THEN THE System SHALL menolak unggahan, menampilkan pesan error yang menyebutkan penyebab penolakan, dan tidak menyimpan file tersebut ke penyimpanan.
4. IF seorang pengguna meminta file milik Customer lain (Certificate_Image, file ZIP, gambar latar, atau CSV_Import), THEN THE System SHALL menolak akses dengan error 403 dan tidak menampilkan isi file.
5. WHEN seorang Customer yang telah login meminta file miliknya sendiri, THEN THE System SHALL menyediakan akses file tersebut tanpa penolakan.
6. IF sebuah Generation_Job gagal di tengah proses untuk satu atau lebih peserta, THEN THE System SHALL mencatat setiap kegagalan pada status Generation_Job, melanjutkan memproses peserta berikutnya, mempertahankan Certificate_Image yang telah berhasil dibuat, dan menampilkan kepada Customer pemilik job daftar nama peserta yang gagal beserta jumlah peserta yang berhasil dan yang gagal.

## Catatan Tambahan

- Seluruh label antarmuka ditampilkan dalam Bahasa Indonesia.
- Pembayaran fase pertama menggunakan verifikasi manual (transfer bank) sebelum integrasi gateway otomatis.
- Fitur existing (generate single, preview, bulk) dipertahankan dan diadaptasi ke konteks per-Template.
