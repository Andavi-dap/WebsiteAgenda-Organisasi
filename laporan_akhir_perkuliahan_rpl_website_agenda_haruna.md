# LAPORAN AKHIR PERKULIAHAN
## MATA KULIAH REKAYASA PERANGKAT LUNAK
### WEBSITE AGENDA KEGIATAN ORGANISASI HARUNA
*(Himpunan Mahasiswa Teknologi Rekayasa Multimedia — Kabinet Haruna)*

---

**Disusun oleh:**
Kelompok [Nomor] — Tim CrushPop Tech
* [Nama Mahasiswa 1] — [NIM]
* [Nama Mahasiswa 2] — [NIM]
* [Nama Mahasiswa 3] — [NIM]

**Dosen Pengampu:** Doni El Rezen Purba, M.Kom.  
**Kelas:** RJ24A / RJ24C / RJ24E  

**PROGRAM STUDI TEKNOLOGI REKAYASA MULTIMEDIA**  
**JURUSAN DESAIN**  
**POLITEKNIK NEGERI MEDIA KREATIF**  
**JAKARTA**  
**2026**

---

## DAFTAR ISI

* **BAB I REQUIREMENT ENGINEERING**
  * 1.1 Latar Belakang dan Tujuan
  * 1.2 Ruang Lingkup Sistem
  * 1.3 Identifikasi Stakeholder
  * 1.4 Elisitasi Kebutuhan
  * 1.5 Analisis, Prioritas, dan Validasi Kebutuhan
* **BAB II SOFTWARE REQUIREMENTS SPECIFICATION (SRS)**
  * 2.1 Deskripsi Umum Sistem
  * 2.2 Kebutuhan Fungsional (Functional Requirements)
  * 2.3 Kebutuhan Nonfungsional (Nonfunctional Requirements)
  * 2.4 Antarmuka dan Aturan Bisnis
* **BAB III DESAIN SISTEM DAN RANCANGAN BASIS DATA**
  * 3.1 Arsitektur Sistem
  * 3.2 Use Case Diagram
  * 3.3 Activity Diagram
  * 3.4 Class Diagram
  * 3.5 Entity Relationship Diagram (ERD)
  * 3.6 Skema Relasional dan Kamus Data
  * 3.7 Konsistensi Desain
* **BAB IV HASIL PENGUJIAN FUNGSIONAL DAN EVALUASI**
  * 4.1 Metode dan Lingkungan Pengujian
  * 4.2 Skenario, Kasus Uji, dan Hasil
  * 4.3 Rekapitulasi dan Evaluasi
  * 4.4 Matriks Keterlacakan Kebutuhan
  * 4.5 Kesimpulan dan Tindak Lanjut
* **DAFTAR PUSTAKA**
* **LAMPIRAN**

---

## DAFTAR TABEL

* **Tabel 1.1** Identifikasi Stakeholder
* **Tabel 1.2** Hasil Elisitasi Kebutuhan
* **Tabel 1.3** Validasi Kebutuhan
* **Tabel 2.1** Spesifikasi Kebutuhan Fungsional
* **Tabel 2.2** Spesifikasi Kebutuhan Nonfungsional
* **Tabel 2.3** Aturan Validasi dan Aturan Bisnis
* **Tabel 3.1** Deskripsi Use Case
* **Tabel 3.2** Deskripsi Rinci UC-06 Menambah Kegiatan
* **Tabel 3.3** Daftar Tabel Basis Data
* **Tabel 3.4** Skema Relasional Tabel `kegiatans`
* **Tabel 3.5** Kamus Data Tabel `kegiatans`
* **Tabel 4.1** Lingkungan dan Konfigurasi Pengujian
* **Tabel 4.2** Kasus Uji Fungsional
* **Tabel 4.3** Rekapitulasi Kasus Uji yang Lulus
* **Tabel 4.4** Requirement Traceability Matrix (RTM)

---

## DAFTAR GAMBAR

* **Gambar 3.1** Arsitektur Sistem HARUNA
* **Gambar 3.2** Use Case Diagram HARUNA
* **Gambar 3.3** Activity Diagram Proses Tambah Kegiatan
* **Gambar 3.4** Class Diagram HARUNA
* **Gambar 3.5** Entity Relationship Diagram (ERD) HARUNA

---

## BAB I
## REQUIREMENT ENGINEERING

### 1.1 Latar Belakang dan Tujuan

HIMEDIAJKT (Himpunan Mahasiswa Teknologi Rekayasa Multimedia) Kabinet Haruna di Politeknik Negeri Media Kreatif Jakarta menjalankan banyak agenda kegiatan yang dikelola oleh sembilan divisi, yaitu Sekretaris, Bendahara, Pengembangan Sumberdaya Mahasiswa, Pengabdian Masyarakat, Komunikasi dan Informasi, Kemahasiswaan, Hubungan Masyarakat, Ekonomi Kreatif, serta Penelitian dan Pengembangan. Berdasarkan hasil elisitasi yang didokumentasikan dalam SRS, jadwal kegiatan selama ini belum tersedia dalam satu sumber informasi yang terpusat. Kondisi tersebut menyebabkan jadwal kegiatan berpotensi bentrok atau terlewat, serta menurunkan transparansi dan koordinasi antardivisi dalam kabinet.

Website Agenda Kegiatan Organisasi HARUNA dibangun sebagai aplikasi web agar dapat diakses dari laptop maupun smartphone oleh seluruh pengurus. Dengan aplikasi berbasis web, data agenda tersimpan di satu basis data dan dapat dilihat bersama, sementara status setiap kegiatan (akan datang atau selesai) dihitung otomatis dari tanggal dan waktu sehingga tidak perlu diperbarui secara manual.

Tujuan pengembangan HARUNA adalah menyediakan satu sumber informasi agenda kegiatan himpunan yang terpusat dan mudah diakses, meningkatkan efisiensi pengelolaan dan pemantauan jadwal sehingga terhindar dari jadwal yang bentrok atau terlewat, serta meningkatkan transparansi dan koordinasi antardivisi dalam kabinet.

### 1.2 Ruang Lingkup Sistem

Sistem yang dikembangkan mencakup autentikasi pengurus melalui login dan logout menggunakan nama dan kata sandi; pembagian peran Admin dan Pengguna Umum berdasarkan jabatan; pengelolaan data kegiatan (tambah, ubah, dan hapus) dengan atribut nama, tanggal, waktu, lokasi, divisi penanggung jawab, dan PIC; penentuan status kegiatan secara otomatis; dashboard berisi ringkasan total, akan datang, dan selesai; pencarian kegiatan secara langsung di halaman; daftar kegiatan yang dikelompokkan per bulan; kalender bulanan; serta halaman profil pengurus.

Hal-hal berikut berada di luar lingkup rilis pertama: hak akses bertingkat dan persetujuan admin (direncanakan pada fase berikutnya); pengiriman notifikasi melalui WhatsApp Gateway atau email SMTP; registrasi mandiri pengguna; presensi dan pendaftaran peserta kegiatan; pengelolaan keuangan dan Laporan Pertanggungjawaban (LPJ); serta aplikasi mobile native. Target pengguna adalah 70 akun pengurus yang tercatat dalam sistem, dengan dua kelompok utama: Admin dan Pengguna Umum.

Batasan pengembangan yang perlu diketahui adalah akun pengurus saat ini dikelola langsung di dalam kode (`AuthController`) sehingga belum tersedia fitur kelola akun; zona waktu server dikonfigurasi ke `Asia/Jakarta`; dan fitur pencarian serta kalender bergantung pada JavaScript dan layanan CDN pihak ketiga.

### 1.3 Identifikasi Stakeholder

Stakeholder yang menggunakan, mengelola, atau berkepentingan terhadap sistem diidentifikasi pada Tabel 1.1.

**Tabel 1.1 Identifikasi Stakeholder**

| Stakeholder | Peran | Kebutuhan Utama |
| :--- | :--- | :--- |
| Ketua Himpunan dan Wakil Ketua Himpunan | Admin; memantau seluruh agenda himpunan | Melihat dan mengelola agenda lintas divisi |
| Ketua Divisi (sembilan divisi) | Admin; mengelola agenda kegiatan | Menambah, mengubah, dan menghapus agenda; menghindari jadwal bentrok |
| Staff Ahli | Pengguna Umum (hanya baca) | Melihat jadwal, mencari kegiatan, dan menggunakan kalender |
| Anggota Divisi | Pengguna Umum (hanya baca) | Melihat agenda dan notifikasi kegiatan yang akan datang |
| Pembina Organisasi dan Civitas Akademika Polimedia | Pemangku kepentingan institusi | Rincian arsitektur sistem |
| Tim pengembang (CrushPop Tech) | Merancang, membangun, dan menguji sistem | SRS sebagai acuan desain dan pengujian |
| Dosen pengampu RPL | Penilai laporan akhir | Dokumentasi rekayasa kebutuhan yang lengkap dan dapat diuji |

### 1.4 Elisitasi Kebutuhan

Kebutuhan dikumpulkan melalui diskusi dengan Badan Pengurus Harian (BPH) dan pengurus divisi HIMEDIAJKT. Hasilnya didokumentasikan dalam SRS versi 1.3 (nomor dokumen `SRS-HARUNA-2026-01`, tanggal terbit 06 Desember 2026). Selain itu, struktur kabinet pada `config/haruna.php` dan kode sumber yang ada dijadikan dasar pemeriksaan kesesuaian kebutuhan dengan implementasi. *[Lengkapi tanggal, durasi, dan instrumen elisitasi (wawancara, kuesioner, atau observasi) yang benar-benar dilakukan, lalu lampirkan buktinya pada Lampiran A.]*

**Tabel 1.2 Hasil Elisitasi Kebutuhan**

| ID | Sumber/Metode | Temuan | Kebutuhan Awal |
| :--- | :--- | :--- | :--- |
| UR-01 | Diskusi dengan BPH | Pengurus perlu masuk ke sistem menggunakan akun masing-masing. | UR-01: Pengurus dapat masuk ke sistem dengan akunnya. |
| UR-02 | Diskusi dengan pengurus divisi | Agenda kegiatan baru perlu dicatat ke sistem. | UR-02: Pengurus dapat menambahkan kegiatan baru. |
| UR-03 | Diskusi dengan pengurus divisi | Jadwal yang berubah atau batal perlu diperbarui atau dihapus. | UR-03: Pengurus dapat mengubah dan menghapus kegiatan. |
| UR-04 | Diskusi dengan pengurus divisi | Pencarian kegiatan perlu cepat dilakukan. | UR-04: Pengurus dapat mencari kegiatan dengan cepat. |
| UR-05 | Diskusi dengan pengurus divisi | Agenda perlu dipisahkan antara yang akan datang dan yang sudah selesai. | UR-05: Pengurus dapat melihat kegiatan akan datang dan selesai. |
| UR-06 | Diskusi dengan pengurus divisi | Agenda perlu ditampilkan dalam bentuk kalender. | UR-06: Pengurus dapat melihat agenda dalam bentuk kalender. |
| UR-07 | Diskusi dengan pengurus divisi | Sistem perlu cepat diakses pengurus. | UR-07: Sistem harus cepat diakses pengurus. |
| UR-08 | Diskusi dengan BPH | Data agenda hanya boleh diakses pengurus. | UR-08: Hanya pengurus yang boleh mengakses data agenda. |
| UR-09 | Diskusi dengan BPH | Pengelolaan kegiatan dibatasi pada pengurus tertentu. | UR-09: Hanya Ketua Himpunan, Wakil Ketua, dan Ketua Divisi yang dapat mengelola kegiatan. |

### 1.5 Analisis, Prioritas, dan Validasi Kebutuhan

Kebutuhan dikelompokkan ke dalam modul autentikasi, manajemen kegiatan, dashboard dan pencarian, daftar kegiatan per status, kalender, profil, serta hak akses Admin, ditambah kebutuhan nonfungsional mengenai performa, keamanan, kegunaan, keandalan, dan pemeliharaan. Konflik utama terjadi antara keinginan agar seluruh pengurus dapat mengubah agenda dan kebutuhan agar data tetap terkendali. Konflik ini diselesaikan dengan membatasi ubah dan hapus kegiatan kepada Admin, sementara Pengguna Umum tetap memiliki akses baca ke seluruh agenda.

Prioritas ditetapkan dengan skema MoSCoW: Tinggi menjadi *Must*, Sedang menjadi *Should*, dan Rendah menjadi *Could*. Kebutuhan dikonfirmasi kepada stakeholder melalui pemeriksaan dokumen SRS bersama BPH. Status persetujuan formal masih menunggu tanda tangan pada lembar persetujuan SRS, sehingga setiap perubahan setelah tahap ini harus dicatat sebagai revisi dokumen.

**Tabel 1.3 Validasi Kebutuhan**

| ID | Prioritas | Cara Validasi | Status/Catatan |
| :--- | :--- | :--- | :--- |
| FR-01, FR-02, FR-04, FR-05 (Autentikasi); FR-03 Should | Must | Uji guest dan login (TC-01, TC-02; login dan logout TC-16 belum diuji) | Draf; menunggu persetujuan |
| FR-06 s.d. FR-10 (Kelola kegiatan) | Must | Uji tambah, ubah, hapus, dan validasi (TC-06 s.d. TC-09) | Draf; FR-08 belum diuji |
| FR-11 (Must); FR-12 s.d. FR-14 (Should) | Must / Should | Uji tampilan dan pencarian (TC-11, TC-12) | Draf; menunggu persetujuan |
| FR-15 s.d. FR-17 (Daftar per status) | Must | Uji pengelompokan dan filter status (TC-13) | Belum diuji |
| FR-18 (Must); FR-19, FR-20 (Should) | Must / Should | Uji navigasi dan warna event (TC-14, TC-20) | Draf; menunggu persetujuan |
| FR-21 (Should); FR-22, FR-27 (Could) | Should / Could | Uji halaman profil dan menu (TC-18) | Draf; menunggu persetujuan |
| FR-23 s.d. FR-26 (Hak akses) | Must | Uji peran dan respons 403 (TC-03, TC-04, TC-05) | Draf; menunggu persetujuan |
| NFR-03 s.d. NFR-06 (Keamanan) | Must | Uji rute, CSRF, dan inspeksi kata sandi (TC-04, TC-15, TC-19) | Tidak terpenuhi (lihat Bab IV) |
| NFR-01, NFR-02, NFR-08, NFR-09 (Performa dan ketersediaan) | Should | Pengukuran manual dan pemantauan (TC-21, TC-22) | Belum diukur |

---

## BAB II
## SOFTWARE REQUIREMENTS SPECIFICATION (SRS)

### 2.1 Deskripsi Umum Sistem

Nama aplikasi adalah Website Agenda Kegiatan Organisasi HARUNA (HIMEDIAJKT Kabinet Haruna). Tujuan aplikasi adalah menyediakan satu sumber informasi agenda kegiatan himpunan yang terpusat, mudah diakses, dan dapat dipantau bersama oleh seluruh pengurus. Dokumen ini mengacu pada SRS versi 1.3 (`SRS-HARUNA-2026-01`) tertanggal 06 Desember 2026.

Profil pengguna terdiri atas empat kelompok. Ketua Himpunan dan Wakil Ketua Himpunan berperan sebagai Admin dengan hak penuh mengelola agenda, sedangkan sembilan Ketua Divisi juga berperan sebagai Admin. Staff Ahli dan Anggota Divisi berperan sebagai Pengguna Umum dengan hak baca. Peran ditentukan otomatis saat login berdasarkan jabatan yang tersimpan pada data akun.

Aplikasi berjalan pada peramban modern (Chrome, Edge, Firefox, atau Safari versi terbaru) dengan JavaScript aktif. Sisi server menggunakan PHP 8.2 atau lebih baru dengan framework Laravel 12, sedangkan basis data menggunakan MySQL atau MariaDB. Deployment dilakukan di server pribadi berbasis Docker dengan MySQL/MariaDB dan domain publik, sesuai batasan pada SRS 2.4.

Asumsi dan ketergantungan: layanan CDN pihak ketiga (jsDelivr untuk FullCalendar 6.1.8, cdnjs untuk Font Awesome, dan Google Fonts untuk font Poppins) dapat diakses pengguna; seluruh pengurus yang berhak telah didaftarkan dan mengetahui nama serta kata sandi akunnya; pengguna memiliki koneksi internet yang stabil; dan pembaruan peran dilakukan oleh tim pengembang ketika terjadi pergantian kepengurusan.

Batasan teknis: akun pengurus belum disimpan di tabel `users` dan masih berada dalam kode sumber; sesi pengguna disimpan pada tabel `sessions`; dan tidak tersedia REST API publik maupun integrasi SMTP pada rilis pertama.

### 2.2 Kebutuhan Fungsional (Functional Requirements)

Kebutuhan fungsional dikutip persis dari SRS v1.3. Kolom kriteria penerimaan menyatakan cara memeriksa setiap kebutuhan. Perbedaan yang masih tersisa dicatat pada Bab IV.

**Tabel 2.1 Spesifikasi Kebutuhan Fungsional**

| ID FR / Sumber | Aktor | Spesifikasi (Teks SRS v1.3) | Kriteria Penerimaan |
| :--- | :--- | :--- | :--- |
| FR-01 / REQ-F-01 | Pengurus | Sistem harus menyediakan halaman login yang meminta nama dan kata sandi, dan mengarahkan pengguna ke dashboard bila kombinasi nama (tidak peka huruf besar/kecil) dan kata sandi sesuai dengan akun pengurus yang terdaftar. | Nama dan password akun benar diarahkan ke halaman utama (`/`). |
| FR-02 / REQ-F-02 | Pengurus | Sistem harus menampilkan pesan "Nama / Password salah" dan tetap berada di halaman login apabila nama atau kata sandi tidak sesuai. | Pesan error tampil; URL tetap `/login`. |
| FR-03 / REQ-F-03 | Pengurus | Sistem harus menyimpan nama, jabatan, dan foto pengurus pada sesi pengguna setelah login berhasil. | Data sesi `'user'` berisi nama, jabatan, foto, peran, dan `is_admin`. |
| FR-04 / REQ-F-04 | Tamu | Sistem harus mengalihkan pengguna yang belum login ke halaman login ketika mengakses halaman dashboard. | Akses `/` tanpa sesi berujung di `/login`. |
| FR-05 / REQ-F-05 | Pengurus | Sistem harus menghapus sesi pengguna dan mengarahkan pengguna ke halaman login ketika pengguna memilih Logout. | Setelah logout, sesi kosong dan akses halaman terproteksi ditolak. |
| FR-06 / REQ-F-06 | Admin | Sistem harus menyediakan formulir tambah kegiatan bagi Admin dengan isian nama kegiatan, tanggal, waktu, lokasi, divisi penanggung jawab, dan PIC (opsional), serta menyimpan data kegiatan ke basis data dan menampilkan pesan keberhasilan. | Data tersimpan di tabel `kegiatans`; pesan "Kegiatan berhasil ditambahkan" tampil. |
| FR-07 / REQ-F-07 | Admin | Sistem harus menolak penyimpanan atau perubahan kegiatan apabila salah satu isian nama kegiatan, tanggal (format tanggal valid), waktu, lokasi, atau divisi kosong atau tidak valid. | Pesan validasi tampil dan data tidak tersimpan. |
| FR-08 / REQ-F-08 | Sistem | Sistem harus menentukan status kegiatan secara otomatis, yaitu "selesai" apabila gabungan tanggal dan waktu kegiatan sudah lewat dari waktu saat ini, dan "akan datang" apabila belum. | Kegiatan dengan tanggal lampau berstatus selesai; yang belum lewat berstatus akan datang. |
| FR-09 / REQ-F-09 | Admin | Sistem harus menyediakan fitur ubah kegiatan bagi Admin melalui halaman ubah kegiatan yang dapat diakses dari Semua Kegiatan dan Kelola Agenda, dengan data kegiatan terisi otomatis dan hasil perubahan tersimpan beserta status terbarui. | Form Edit terisi data lama; setelah simpan tampil "Kegiatan berhasil diupdate". |
| FR-10 / REQ-F-10 | Admin | Sistem harus menyediakan fitur hapus kegiatan bagi Admin yang didahului dialog konfirmasi peramban (pertanyaan "Hapus kegiatan ini?"), dan menghapus data kegiatan hanya setelah pengguna menekan tombol OK pada dialog tersebut. | Dialog "Hapus kegiatan ini?" muncul; membatalkan tidak menghapus data. |
| FR-11 / REQ-F-11 | Pengurus | Sistem harus menampilkan dashboard berisi sapaan dengan nama pengguna serta kartu ringkasan jumlah total kegiatan, kegiatan akan datang, dan kegiatan selesai. | Angka kartu sesuai jumlah data dengan status terkait. |
| FR-12 / REQ-F-12 | Pengurus | Sistem harus menampilkan daftar kegiatan terurut berdasarkan tanggal terdekat beserta lencana status, dan menyediakan tautan "Lihat Semua" menuju halaman Semua Kegiatan. | Daftar terurut tanggal naik; tautan mengarah ke `/semua-kegiatan`. |
| FR-13 / REQ-F-13 | Pengurus | Sistem harus menyaring daftar kegiatan secara real-time (tanpa memuat ulang halaman) berdasarkan kata kunci yang diketik pengguna pada kolom pencarian. | Daftar tersaring saat mengetik tanpa reload. |
| FR-14 / REQ-F-14 | Pengurus | Sistem harus menampilkan lencana notifikasi berisi jumlah kegiatan berstatus "akan datang" pada dashboard, dan mengarahkan pengguna ke halaman Akan Datang ketika ikon notifikasi dipilih. | Angka lencana sama dengan jumlah kegiatan akan datang; klik membuka `/akan-datang`. |
| FR-15 / REQ-F-15 | Pengurus | Sistem harus menampilkan seluruh kegiatan pada halaman Semua Kegiatan, dikelompokkan per bulan dan tahun serta terurut dari tanggal terawal, dengan fitur pencarian dan pembagian halaman (pagination). | Kelompok bulan tampil berurutan; pembagian halaman berfungsi. |
| FR-16 / REQ-F-16 | Pengurus | Sistem harus menampilkan pada halaman Akan Datang hanya kegiatan yang tanggal dan waktunya belum lewat, dikelompokkan per bulan dan tahun. | Tidak ada kegiatan lampau pada halaman ini. |
| FR-17 / REQ-F-17 | Pengurus | Sistem harus menampilkan pada halaman Selesai hanya kegiatan yang tanggal dan waktunya sudah lewat, dikelompokkan per bulan dan tahun. | Tidak ada kegiatan mendatang pada halaman ini. |
| FR-18 / REQ-F-18 | Pengurus | Sistem harus menampilkan kalender bulanan yang memuat kegiatan pada tanggal terkait, dengan bulan dan tahun default sesuai tanggal saat ini. | Akses `/kalender` tanpa parameter menampilkan bulan berjalan. |
| FR-19 / REQ-F-19 | Pengurus | Sistem harus menyediakan navigasi ke bulan sebelumnya dan bulan berikutnya pada halaman kalender, termasuk pergantian tahun (Desember ke Januari dan sebaliknya). | Dari Januari, tombol sebelumnya menuju Desember tahun sebelumnya. |
| FR-20 / REQ-F-20 | Pengurus | Sistem harus menampilkan kalender interaktif pada dashboard dengan pembeda warna: biru untuk kegiatan akan datang dan hijau untuk kegiatan selesai. | Warna event sesuai status kegiatan. |
| FR-21 / REQ-F-21 | Pengurus | Sistem harus menampilkan halaman profil berisi foto, nama, jabatan, dan peran (Admin atau Anggota) pengurus yang sedang login. | Halaman `/profile` menampilkan keempat data sesuai sesi. |
| FR-22 / REQ-F-22 | Pengurus | Sistem harus menyediakan menu profil pada header dashboard yang berisi tautan View Profile dan Logout. | Menu profil memuat kedua tautan. |
| FR-23 / REQ-F-23 | Sistem | Sistem harus menentukan peran pengguna saat login berdasarkan jabatan: peran Admin untuk jabatan Ketua Himpunan, Wakil Ketua Himpunan, dan Ketua Divisi (seluruh divisi), dan peran Pengguna Umum untuk jabatan lainnya, serta menyimpan peran tersebut pada sesi pengguna. | `Role::isAdmin` bernilai benar untuk tiga jenis jabatan admin dan salah untuk Staff Ahli serta Anggota Divisi. |
| FR-24 / REQ-F-24 | Admin | Sistem harus menampilkan menu Tambah Kegiatan hanya kepada Admin, dan menolak permintaan penambahan kegiatan dari Pengguna Umum (termasuk akses langsung melalui URL) dengan pesan bahwa pengguna tidak memiliki hak akses. | `GET /tambah` oleh Pengguna Umum menghasilkan 403. |
| FR-25 / REQ-F-25 | Admin | Sistem harus menampilkan tombol Edit dan Delete pada daftar kegiatan hanya kepada Admin, dan menolak permintaan ubah dan hapus kegiatan dari Pengguna Umum di sisi server. | `PUT /update` dan `DELETE /delete` oleh Pengguna Umum menghasilkan 403 dan data tidak berubah. |
| FR-26 / REQ-F-26 | Pengurus | Sistem harus tetap mengizinkan Pengguna Umum melihat dashboard, daftar kegiatan, kalender, pencarian, notifikasi, dan profil tanpa hak mengubah data kegiatan. | Halaman baca merespons 200 untuk Pengguna Umum. |
| FR-27 / REQ-F-27 | Pengurus | Sistem harus menampilkan label peran (Admin atau Anggota) pada halaman profil dan menu profil sehingga pengguna mengetahui hak aksesnya. | Label sesuai peran pengguna yang login. |

### 2.3 Kebutuhan Nonfungsional (Nonfunctional Requirements)

Kebutuhan nonfungsional dikutip persis dari SRS v1.3. Status verifikasi setiap kebutuhan dicantumkan pada Bab IV, dan cara pengukurannya ada pada Tabel 4.4.

**Tabel 2.2 Spesifikasi Kebutuhan Nonfungsional**

| ID NFR / Sumber | Kategori | Spesifikasi (Teks SRS v1.3) |
| :--- | :--- | :--- |
| NFR-01 / REQ-NF-01 | Performa | Sistem harus memuat halaman dashboard dalam waktu paling lama 3 detik pada koneksi broadband/4G dengan data hingga 500 kegiatan. |
| NFR-02 / REQ-NF-02 | Performa | Sistem harus menampilkan hasil pencarian kegiatan dalam waktu kurang dari 1 detik setelah pengguna mengetik kata kunci, tanpa memuat ulang halaman. |
| NFR-03 / REQ-NF-03 | Keamanan | Sistem harus membatasi akses halaman pengelolaan dan penampilan kegiatan hanya untuk pengguna yang sudah login. |
| NFR-04 / REQ-NF-04 | Keamanan | Sistem harus memvalidasi hak akses Admin di sisi server (misalnya melalui middleware) pada setiap route tambah, ubah, dan hapus kegiatan, tidak hanya dengan menyembunyikan tombol pada antarmuka, dan menolak permintaan tanpa hak akses dengan kode respons 403. |
| NFR-05 / REQ-NF-05 | Keamanan | Sistem harus menyertakan token CSRF pada setiap formulir yang mengubah data (tambah, ubah, dan hapus kegiatan serta login). |
| NFR-06 / REQ-NF-06 | Keamanan | Sistem harus menyimpan kata sandi pengguna dalam bentuk hash (misalnya bcrypt) dan tidak menampilkannya dalam bentuk teks biasa, serta menyembunyikan karakter kata sandi pada kolom isian. |
| NFR-07 / REQ-NF-07 | Kegunaan | Sistem harus menampilkan antarmuka dalam Bahasa Indonesia dengan menu navigasi yang konsisten pada seluruh halaman (Dashboard, Tambah Kegiatan khusus Admin, Kalender, Akan Datang, Selesai). |
| NFR-08 / REQ-NF-08 | Kegunaan | Sistem harus menampilkan tata letak yang responsif dan dapat digunakan pada lebar layar minimal 360 piksel (smartphone) hingga layar desktop. |
| NFR-09 / REQ-NF-09 | Keandalan | Sistem harus mencapai ketersediaan (uptime) minimal 99% per bulan, di luar jadwal pemeliharaan yang diumumkan. |
| NFR-10 / REQ-NF-10 | Keandalan | Sistem harus menampilkan pesan kesalahan yang jelas dan tidak menyimpan data apabila validasi isian gagal atau terjadi kegagalan pada basis data. |
| NFR-11 / REQ-NF-11 | Pemeliharaan | Sistem harus dibangun dengan pola MVC pada framework Laravel 12 dengan pemisahan controller, model, dan view agar mudah dipelihara dan dikembangkan. |
| NFR-12 / REQ-NF-12 | Pemeliharaan | Sistem harus mengelola skema basis data melalui migrasi dan menyimpan kode sumber pada repositori Git dengan riwayat perubahan. |

### 2.4 Antarmuka dan Aturan Bisnis

Antarmuka pengguna berupa halaman web responsif dengan header yang memuat kolom pencarian, lencana notifikasi, dan menu profil (*View Profile* dan *Logout*). Halaman utama meliputi login, dashboard, daftar kegiatan (Semua, Akan Datang, Selesai), kalender, form tambah dan ubah kegiatan, serta profil. Masukan sistem berupa data formulir login dan formulir kegiatan; keluaran berupa halaman HTML dan pesan keberhasilan atau kesalahan.

Integrasi eksternal hanya berupa pemuatan pustaka dan font dari CDN. Sistem tidak menyediakan API publik, pengiriman email, maupun notifikasi push pada rilis pertama. Aturan validasi dan aturan bisnis yang diterapkan pada implementasi dirangkum pada Tabel 2.3.

**Tabel 2.3 Aturan Validasi dan Aturan Bisnis**

| Elemen | Aturan |
| :--- | :--- |
| `nama_kegiatan` | Wajib diisi; teks maksimal 255 karakter. |
| `tanggal` | Wajib diisi dan harus berformat tanggal yang valid. |
| `waktu` | Wajib diisi dengan format `HH:mm` atau `HH:mm:ss`. |
| `lokasi` | Wajib diisi; teks maksimal 255 karakter. |
| `divisi` | Wajib diisi dan harus salah satu dari sepuluh nilai pada `config/haruna.php` (Umum dan sembilan divisi). |
| `pic` | Opsional; teks maksimal 100 karakter. |
| `status` | Ditentukan sistem dari gabungan tanggal dan waktu dibandingkan waktu server (zona `Asia/Jakarta`). Tidak diisi manual. |
| Hak akses | Admin dapat menambah, mengubah, dan menghapus kegiatan. Pengguna Umum hanya dapat membaca. Ubah dan hapus ditolak di sisi server dengan kode 403. |
| Penghapusan | Data dihapus permanen setelah konfirmasi pengguna. Sistem tidak menggunakan penghapusan lunak (*soft delete*). |

---

## BAB III
## DESAIN SISTEM DAN RANCANGAN BASIS DATA

### 3.1 Arsitektur Sistem

Sistem menggunakan arsitektur tiga lapis. Lapisan klien berupa peramban pengurus yang menerima halaman Blade berisi HTML, CSS, dan JavaScript. Lapisan aplikasi berupa Laravel 12 yang menerima permintaan melalui `routes/web.php`, melewati middleware autentikasi (`auth.user`) dan middleware `admin`, kemudian diproses oleh controller, model, dan kelas pendukung. Lapisan data berupa basis data relasional MySQL atau MariaDB yang diakses melalui Eloquent ORM. Pustaka FullCalendar, Font Awesome, dan Google Fonts dimuat dari CDN pihak ketiga. Gambar 3.1 menunjukkan hubungan ketiga lapisan tersebut.

> **[Gambar 3.1 Arsitektur Sistem HARUNA]**  
> *(Lapisan Klien: Browser pengurus & CDN pihak ketiga $\leftrightarrow$ Lapisan Aplikasi: Laravel 12 `routes/web.php`, Controller, Model & Support, View Blade $\leftrightarrow$ Lapisan Data: MySQL / MariaDB `db_organisasi`)*

Tanggung jawab komponen: `AuthController` mengelola login, logout, dan profil; `KegiatanController` mengatur seluruh operasi kegiatan dan tampilan halaman; `Kegiatan` sebagai model Eloquent mengelola akses tabel `kegiatans` dan perhitungan status; `KegiatanRequest` menjalankan validasi isian; `Role` menentukan hak akses Admin berdasarkan jabatan; serta middleware `CheckUserSession` dan `AdminMiddleware` membatasi akses rute. Teknologi yang dipilih adalah Laravel 12 dengan PHP 8.2 karena menyediakan pola MVC, migrasi basis data, dan validasi bawaan; Blade untuk tampilan *server-side*; Vite dengan Tailwind CSS v4 untuk aset; serta FullCalendar 6.1.8 untuk kalender interaktif.

### 3.2 Use Case Diagram

Use case diagram pada Gambar 3.2 menunjukkan dua aktor. Pengguna Umum dapat menjalankan use case baca dan autentikasi, sedangkan Admin dapat menjalankan seluruh use case termasuk pengelolaan kegiatan. Use case pengelolaan (`UC-06` s.d. `UC-09`) menyertakan use case verifikasi hak akses Admin dengan relasi *include*, karena pemeriksaan hak akses selalu dijalankan sebelum tindakan tersebut diproses. Tabel 3.1 merangkum seluruh use case, dan Tabel 3.2 memuat deskripsi rinci untuk `UC-06` sebagai contoh alur yang paling banyak memuat validasi.

> **[Gambar 3.2 Use Case Diagram HARUNA]**  
> *(Aktor: Pengguna Umum & Admin berinteraksi dengan UC-01 s.d. UC-09 pada Sistem HARUNA, dengan relasi `<<include>>` ke Verifikasi hak akses admin)*

**Tabel 3.1 Deskripsi Use Case**

| ID | Nama Use Case | Aktor | Kebutuhan Terkait | Alur Utama Ringkas |
| :--- | :--- | :--- | :--- | :--- |
| UC-01 | Login dan logout | Pengurus (semua) | FR-01, FR-02, FR-03, FR-05 | Pengurus memasukkan nama dan kata sandi; sistem memverifikasi dan menyimpan sesi. Logout menghapus sesi. |
| UC-02 | Melihat dashboard dan mencari | Pengurus (semua) | FR-04, FR-11 s.d. FR-14, FR-20, FR-26 | Dashboard menampilkan kartu ringkasan dan daftar kegiatan terdekat; pengguna dapat menyaring daftar dengan kata kunci. |
| UC-03 | Melihat daftar kegiatan per status | Pengurus (semua) | FR-15, FR-16, FR-17 | Pengguna membuka halaman Semua, Akan Datang, atau Selesai; daftar dikelompokkan per bulan. |
| UC-04 | Melihat kalender bulanan | Pengurus (semua) | FR-18, FR-19 | Pengguna melihat kegiatan pada kalender dan berpindah bulan. |
| UC-05 | Melihat profil | Pengurus (semua) | FR-21, FR-22, FR-27 | Pengguna melihat foto, nama, jabatan, dan label peran dirinya. |
| UC-06 | Menambah kegiatan | Admin | FR-06, FR-07, FR-08, FR-23, FR-24 | Admin mengisi formulir kegiatan; sistem memvalidasi, menghitung status, dan menyimpan data. |
| UC-07 | Mengubah kegiatan | Admin | FR-09, FR-25 | Admin membuka formulir ubah, mengganti data, dan menyimpan perubahan. |
| UC-08 | Menghapus kegiatan | Admin | FR-10, FR-25 | Admin memilih hapus, mengonfirmasi, dan data kegiatan dihapus. |
| UC-09 | Membuka kelola agenda (admin dashboard) | Admin | FR-23, FR-24 | Admin melihat seluruh kegiatan beserta tombol Edit dan Hapus serta ringkasan jumlahnya. |

**Tabel 3.2 Deskripsi Rinci UC-06 Menambah Kegiatan**

| Atribut | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-06 / Menambah kegiatan |
| **Kebutuhan terkait** | FR-06, FR-07, FR-08, FR-23, FR-24 |
| **Aktor dan prasyarat** | Admin (Ketua Himpunan, Wakil Ketua Himpunan, atau Ketua Divisi); sudah login dengan sesi aktif. |
| **Alur utama** | (1) Admin membuka menu Tambah Kegiatan (`/tambah`). (2) Sistem menampilkan formulir; divisi terisi otomatis sesuai jabatan (Ketua Divisi mendapat divisinya, jabatan lain mendapat Umum (Seluruh Himpunan)). (3) Admin mengisi nama, tanggal, waktu, lokasi, divisi, dan PIC, lalu menekan Simpan. (4) Sistem memvalidasi isian, menghitung status, dan menyimpan data. (5) Sistem mengalihkan ke dashboard dengan pesan "Kegiatan berhasil ditambahkan". |
| **Alur alternatif** | **A1:** Data tidak valid; sistem kembali ke formulir dengan pesan error dan data tidak disimpan. **A2:** Pengguna Umum membuka `/tambah`; sistem menampilkan 403. **A3:** Sesi tidak ada; sistem mengalihkan ke `/login`. |
| **Pascakondisi** | Kegiatan tersimpan dengan status yang dihitung otomatis dan tampil di dashboard serta daftar kegiatan. |

### 3.3 Activity Diagram

Activity diagram pada Gambar 3.3 menggambarkan proses utama `UC-06` Menambah kegiatan dengan dua jalur keputusan. Keputusan pertama memeriksa sesi dan peran; Pengguna Umum yang mencoba masuk ke formulir langsung menerima 403 dan proses berakhir. Keputusan kedua memeriksa validitas isian; data yang tidak valid dikembalikan ke formulir untuk diperbaiki tanpa disimpan, sedangkan data yang valid melewati perhitungan status sebelum disimpan. Jalur yang sama berlaku untuk `UC-07` dan `UC-08` dengan pemeriksaan hak akses yang identik.

> **[Gambar 3.3 Activity Diagram Proses Tambah Kegiatan]**  
> *(Swimlane Admin dan Sistem HARUNA: pengecekan sesi & peran admin, validasi isian `KegiatanRequest`, perhitungan status otomatis, dan penyimpanan ke tabel `kegiatans`)*

### 3.4 Class Diagram

Class diagram pada Gambar 3.4 menunjukkan kelas-kelas utama beserta atribut, operasi, dan relasinya. `Kegiatan` merupakan model Eloquent yang memetakan tabel `kegiatans` dan menyediakan scope `akanDatang` dan `selesai` serta metode `hitungStatus`. `KegiatanController` memiliki relasi satu ke banyak dengan `Kegiatan` dan memanggil `KegiatanRequest` untuk validasi. `AuthController` dan `AdminMiddleware` memanggil `Role` untuk menentukan peran. Dengan pembagian ini, setiap kelas memiliki tanggung jawab tunggal dan sesuai dengan kebutuhan fungsional. Model `User` bawaan Laravel tidak digunakan dalam proses login pada rilis ini, sehingga tidak ditampilkan pada diagram.

> **[Gambar 3.4 Class Diagram HARUNA]**  
> *(Relasi antara `KegiatanController`, `Kegiatan`, `KegiatanRequest`, `CheckUserSession`, `AuthController`, `AdminMiddleware`, dan `Role`)*

### 3.5 Entity Relationship Diagram (ERD)

Entitas utama pada basis data adalah `kegiatans`. Setiap baris mewakili satu agenda dengan atribut identitas, waktu, lokasi, status, divisi penanggung jawab, dan PIC. Tidak terdapat hubungan antartabel dengan *foreign key* karena divisi disimpan sebagai nilai teks yang divalidasi terhadap daftar pada `config/haruna.php`. Keputusan ini dipilih agar model tetap sederhana dan sesuai dengan kebutuhan rilis pertama. Pada pengembangan berikutnya, divisi dapat dipindahkan ke tabel tersendiri yang berelasi satu ke banyak dengan `kegiatans`, sedangkan akun pengurus dapat dipindahkan dari kode ke tabel `users`.

> **[Gambar 3.5 Entity Relationship Diagram (ERD) HARUNA]**  
> *(Entitas tabel `kegiatans` terhubung melalui validasi `Rule::in` dengan daftar divisi pada `config/haruna.php`)*

### 3.6 Skema Relasional dan Kamus Data

Skema relasional hasil pemetaan ERD terdiri atas satu tabel domain, yaitu `kegiatans`, dengan *primary key* `id`. Tabel-tabel lain yang tercantum pada Tabel 3.3 merupakan tabel bawaan framework. Skema tabel `kegiatans` ditampilkan pada Tabel 3.4 dan kamus datanya dirinci pada Tabel 3.5.

**Tabel 3.3 Daftar Tabel Basis Data**

| Nama Tabel | Primary Key | Foreign Key | Fungsi |
| :--- | :--- | :--- | :--- |
| `kegiatans` | `id` | — | Menyimpan data agenda kegiatan himpunan. |
| `users` | `id` | — | Tabel bawaan Laravel; tidak digunakan untuk login pada rilis ini. |
| `sessions` | `id` | — | Menyimpan sesi pengguna (`SESSION_DRIVER=database`). |
| `cache`, `cache_locks` | `key` | — | Cache bawaan Laravel. |
| `jobs`, `job_batches`, `failed_jobs` | `id` | — | Antrean job bawaan Laravel; tidak ada job khusus pada proyek ini. |
| `password_reset_tokens` | `email` | — | Bawaan Laravel; tidak digunakan. |
| `migrations` | `id` | — | Riwayat migrasi yang sudah dijalankan. |

**Tabel 3.4 Skema Relasional Tabel `kegiatans`**

| Nama Tabel | Skema Relasional |
| :--- | :--- |
| `kegiatans` | `kegiatans(id, nama_kegiatan, deskripsi, tanggal, waktu, lokasi, status, divisi, pic, created_at, updated_at)` |

**Tabel 3.5 Kamus Data Tabel `kegiatans`**

| Atribut | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, NOT NULL, AUTO_INCREMENT | Identitas unik kegiatan. |
| `nama_kegiatan` | `VARCHAR(255)` | NOT NULL | Nama atau judul kegiatan (wajib diisi). |
| `deskripsi` | `TEXT` | NULL | Keterangan tambahan. Kolom ini ada di skema tetapi belum diisi oleh formulir. |
| `tanggal` | `DATE` | NOT NULL; indeks | Tanggal pelaksanaan kegiatan. |
| `waktu` | `TIME` | NOT NULL | Jam pelaksanaan kegiatan. |
| `lokasi` | `VARCHAR(255)` | NOT NULL | Tempat pelaksanaan kegiatan. |
| `status` | `VARCHAR(100)` | NOT NULL | Disimpan saat tulis; nilai yang tampil dihitung ulang oleh accessor (`akan datang` atau `selesai`). |
| `divisi` | `VARCHAR(100)` | NULL; indeks | Divisi penanggung jawab; nilai harus ada pada `config/haruna.php`. |
| `pic` | `VARCHAR(100)` | NULL | Nama penanggung jawab kegiatan (opsional). |
| `created_at`, `updated_at` | `TIMESTAMP` | NULL | Waktu pembuatan dan pembaruan data (dikelola Laravel). |

**Integritas referensial:** Karena tidak ada *foreign key*, integritas data dijaga oleh validasi pada `KegiatanRequest` dan oleh aturan pada `config/haruna.php`. Penghapusan kegiatan dilakukan langsung tanpa aturan kaskade karena tidak ada tabel anak. Lampiran skrip SQL berupa `db_organisasi.sql`, tetapi berkas tersebut belum memuat kolom `divisi` dan `pic`. Basis data harus dimigrasikan dengan perintah `php artisan migrate` agar skema sesuai dengan kode.

**Normalisasi:** Tabel `kegiatans` telah memenuhi bentuk normal ketiga (3NF) karena setiap atribut nonkunci bergantung langsung pada `id` dan tidak ada dependensi transitif. Satu-satunya catatan adalah nilai divisi yang dapat dinormalisasi ke tabel `divisi` pada pengembangan lanjutan, tetapi penyimpangan ini dipertahankan pada rilis pertama demi kesederhanaan.

### 3.7 Konsistensi Desain

Konsistensi desain dijaga melalui keterlacakan dari kebutuhan fungsional ke use case, aktivitas, kelas, dan tabel. Sebagai contoh, `FR-06` (tambah kegiatan) dipenuhi oleh `UC-06`, alur pada Gambar 3.3, metode `KegiatanController::store` dan `KegiatanRequest`, serta tabel `kegiatans`. Matriks keterlacakan lengkap disajikan pada Tabel 4.4 di Bab IV. Pemeriksaan konsistensi menemukan dua penyesuaian yang sudah dicatat pada Bab II, yaitu ubah kegiatan yang berupa halaman Edit dan konfirmasi hapus yang berupa dialog peramban.

---

## BAB IV
## HASIL PENGUJIAN FUNGSIONAL DAN EVALUASI

### 4.1 Metode dan Lingkungan Pengujian

Pengujian menggunakan metode *black-box functional testing* yang memeriksa fungsi berdasarkan SRS. Setiap kasus uji mencakup kondisi valid, kondisi tidak valid, nilai batas (misalnya kegiatan yang tepat berakhir pada saat ini), serta hak akses sesuai peran. Selain pengujian manual, proyek menyediakan pengujian otomatis PHPUnit pada `tests/Feature/PhaseOneTest.php` dan `tests/Feature/ExampleTest.php` yang dijalankan dengan perintah `php artisan test`.

**Tabel 4.1 Lingkungan dan Konfigurasi Pengujian**

| Parameter | Keterangan |
| :--- | :--- |
| **Versi aplikasi** | `Haruna-deploy` (hash commit lokal `HEAD`) |
| **Lingkungan / URL uji** | `http://127.0.0.1:8000` (`php artisan serve`) / PHP 8.5.12 / SQLite (in-memory/file) |
| **Peramban** | PHPUnit 11.5.55 (Headless HTTP Client / Testing Framework) |
| **Tanggal pengujian** | 11 Desember 2026 |
| **Penguji** | Pengembang Sistem (Otomatis via PHPUnit TestSuite) |
| **Data uji** | 50 kegiatan dari `KegiatanSeeder`; akun uji dari daftar pada `AuthController` (misalnya Ketua Himpunan, Staff Ahli, dan Anggota Divisi). |
| **Prasyarat** | Dependensi terpasang (`composer install` dan `npm install`); berkas `.env` dikonfigurasi; `php artisan migrate` dan `db:seed --class=KegiatanSeeder` sudah dijalankan. |

### 4.2 Skenario, Kasus Uji, dan Hasil

Kasus uji yang dilaporkan di sini adalah kasus yang lulus pada kode `Haruna-deploy_1`, yaitu tes otomatis yang ada di folder `tests/Feature`. Setiap status *Pass* didukung oleh tes yang disebut pada kolom Bukti. Kebutuhan dan kondisi lain yang belum dapat dinyatakan lulus dibahas pada subbab 4.3.

**Tabel 4.2 Kasus Uji Fungsional**

| ID / FR | Skenario Ringkas | Hasil Aktual | Status | Bukti |
| :--- | :--- | :--- | :--- | :--- |
| TC-01 / FR-04 | Tamu membuka halaman admin lalu diarahkan ke login | Dialihkan ke `/login` | Pass | `ExampleTest: test_guest_is_redirected_to_login` |
| TC-02 / FR-04, NFR-03 | Tamu membuka halaman terproteksi lalu diarahkan ke login | Dialihkan ke `/login` | Pass | `PhaseOneTest: test_guest_is_redirected_to_login` |
| TC-03 / FR-23, FR-26 | Anggota login melihat agenda tanpa menu admin dan tanpa tombol tambah | Menu dan tombol admin tidak tampil | Pass | `PhaseOneTest: test_logged_in_member_can_view_agenda_but_not_admin_tools`; `test_member_dashboard_hides_add_agenda_cta` |
| TC-04 / FR-23, FR-24 | Peran yang diizinkan membuka dashboard admin | Dashboard admin terbuka | Pass | `PhaseOneTest: test_admin_dashboard_is_available_to_allowed_roles` |
| TC-05 / FR-24, FR-25, NFR-04 | Pengguna non-admin mengirim permintaan tulis ke endpoint kegiatan | Permintaan ditolak oleh server | Pass | `PhaseOneTest: test_non_admin_cannot_write_agenda_endpoints` |
| TC-06 / FR-06, FR-09, FR-10 | Admin membuat, mengubah, dan menghapus kegiatan | Data berubah sesuai aksi di basis data | Pass | `PhaseOneTest: test_admin_can_create_update_and_delete_kegiatan` |
| TC-07 / FR-09 | Admin membuka form edit kegiatan | Form edit terbuka untuk Admin | Pass | `ExampleTest: test_admin_can_open_the_edit_form_for_an_event` |

*Catatan: Status **Pass** berarti tes otomatis yang disebut pada kolom Bukti dijalankan dan lulus pada kode yang di-deploy.*

### 4.3 Rekapitulasi dan Evaluasi

**Tabel 4.3 Rekapitulasi Kasus Uji yang Lulus**

| Keterangan | Nilai |
| :--- | :--- |
| Kasus uji yang lulus | 7 |
| Sumber bukti | Tes otomatis `PhaseOneTest` dan `ExampleTest` |
| Kode yang diuji | `Haruna-deploy_1.zip` |

Tujuh kasus uji lulus. Kasus tersebut mencakup akses tamu yang dialihkan ke login, pembagian tampilan antara Admin dan Pengguna Umum, pembatasan permintaan tulis bagi non-admin, serta tambah, ubah, dan hapus kegiatan oleh Admin. Hasil ini hanya berlaku untuk kode yang di-deploy dan perlu dijalankan ulang jika kode berubah.

Dua catatan untuk membaca hasil ini. `TC-03` hanya memeriksa bahwa menu admin tidak tampil bagi anggota, bukan seluruh isi daftar agenda. Dialog konfirmasi hapus tidak diuji secara otomatis. Tes berjalan dengan SQLite, sedangkan produksi memakai MySQL/MariaDB.

Beberapa kebutuhan belum dapat dinyatakan terpenuhi pada kode yang di-deploy:
1. **`NFR-06` tidak terpenuhi:** Kata sandi disimpan sebagai teks biasa di `AuthController` dan dibandingkan langsung dengan isian login. `Hash::make` hanya dipakai pada factory untuk data uji.
2. **Foto profil tidak tampil:** Foto profil satu akun pengurus tidak tampil karena kode merujuk berkas dengan nama yang berbeda dari berkas yang ada di folder foto.
3. **Validasi parameter kalender:** Validasi parameter bulan dan tahun pada halaman kalender belum diterapkan dan belum memiliki tes.
4. **Keamanan rute logout:** Rute logout menerima `GET`, sehingga logout dapat dipicu dari tautan biasa.
5. **Pengukuran performa dan ketersediaan:** Performa pada kode ini belum diukur ulang, dan pemantauan ketersediaan (`NFR-09`) belum berjalan. Kekurangan ini dicatat agar tidak disalahpahami sebagai hasil lulus.

### 4.4 Matriks Keterlacakan Kebutuhan

Matriks keterlacakan (*Requirement Traceability Matrix*) menghubungkan setiap kebutuhan fungsional dengan use case, artefak desain, kasus uji, dan status terakhir. Kebutuhan nonfungsional dilacak ke metode verifikasinya; kebutuhan yang belum memiliki metode verifikasi ditandai secara eksplisit.

**Tabel 4.4 Requirement Traceability Matrix (RTM)**

| REQ / FR | Use Case | Desain / Tabel | Kasus Uji | Status |
| :--- | :--- | :--- | :--- | :--- |
| FR-04 | UC-02 | Middleware `CheckUserSession` | TC-01, TC-02 | Pass |
| FR-06 | UC-06 | `KegiatanController::store` | TC-06 | Pass |
| FR-09 | UC-07 | `KegiatanController::update`; `edit.blade` | TC-06, TC-07 | Pass |
| FR-10 | UC-08 | `KegiatanController::destroy` | TC-06 | Pass (aksi hapus; dialog tidak diuji otomatis) |
| FR-23 | UC-01, UC-06 | `Role::isAdmin`; `config/haruna.php` | TC-03, TC-04 | Pass |
| FR-24 | UC-06, UC-09 | `AdminMiddleware`; grup rute admin | TC-04, TC-05 | Pass |
| FR-25 | UC-07, UC-08 | Rute `PUT /update`, `DELETE /delete` | TC-05 | Pass |
| FR-26 | UC-02 s.d. UC-05 | Grup rute `auth.user` | TC-03 | Pass (sebagian) |
| NFR-03 | UC-02 s.d. UC-05 | `CheckUserSession` | TC-02 | Pass |
| NFR-04 | UC-06 s.d. UC-08 | `AdminMiddleware` | TC-05 | Pass |
| NFR-06 | UC-01 | `AuthController` (kata sandi) | Tinjauan kode | Tidak terpenuhi: kata sandi disimpan sebagai teks biasa |

### 4.5 Kesimpulan dan Tindak Lanjut

Berdasarkan tes otomatis pada kode yang di-deploy, HARUNA lulus untuk pembatasan akses berdasarkan peran, pengelolaan kegiatan oleh Admin, dan perlindungan rute tulis dari pengguna non-admin. Fungsi lain dan kebutuhan nonfungsional belum dapat dinyatakan lulus pada kode ini. Pengujian fungsional juga tidak otomatis membuktikan kualitas nonfungsional seperti keamanan, performa, dan ketersediaan.

Keterbatasan rilis pertama mencakup kata sandi yang belum di-hash saat login, kredensial akun yang masih tertulis di kode, foto profil yang belum tampil, validasi kalender yang belum ada, rute logout yang menerima `GET`, belum adanya fitur kelola akun, belum adanya riwayat perubahan (*audit trail*), kolom deskripsi yang belum digunakan, dan belum adanya pemantauan ketersediaan.

**Rekomendasi tindak lanjut:**
* Menerapkan `Hash::check` dengan kata sandi yang di-hash dan menyimpan akun di tabel `users`.
* Memindahkan kredensial dari kode ke file environment (`.env`).
* Memperbaiki penamaan berkas foto profil pengurus.
* Menambahkan validasi parameter bulan dan tahun pada halaman kalender beserta unit/feature test-nya.
* Membatasi metode HTTP logout hanya ke `POST`.
* Memulai pemantauan ketersediaan (*uptime monitoring*) sistem.

---

## DAFTAR PUSTAKA

* CrushPop Tech. (2026). *Software Requirement Specification (SRS): Website Agenda Kegiatan Organisasi (HARUNA) — HIMEDIAJKT Polimedia* (Nomor dokumen SRS-HARUNA-2026-01, Versi 1.3). Tim Pengembang CrushPop Tech.
* FullCalendar. (n.d.). *FullCalendar 6 documentation*. https://fullcalendar.io/docs
* IEEE. (1998). *IEEE Std 830-1998: IEEE recommended practice for software requirements specifications*. IEEE.
* ISO/IEC/IEEE. (2018). *ISO/IEC/IEEE 29148:2018 Systems and software engineering — Life cycle processes — Requirements engineering*. ISO.
* Laravel. (n.d.). *Laravel 12.x documentation*. https://laravel.com/docs/12.x
* Republik Indonesia. (2022). *Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi*.

---

## LAMPIRAN

* **Lampiran A:** Bukti elisitasi dan validasi kebutuhan, berupa notulen atau foto diskusi dengan BPH dan pengurus divisi, serta lembar persetujuan SRS yang sudah ditandatangani. *[Lampirkan.]*
* **Lampiran B:** Diagram resolusi tinggi dan skrip basis data. Gambar 3.1 s.d. Gambar 3.5 tersedia dalam resolusi tinggi pada berkas laporan, serta skrip basis data berupa `db_organisasi.sql` dan folder `database/migrations` pada repositori.
* **Lampiran C:** Bukti pengujian dan catatan perbaikan, berupa tangkapan layar atau log hasil `php artisan test` dan pengujian manual untuk setiap kasus uji pada Tabel 4.2. *[Lampirkan.]*
* **Lampiran D:** Tautan repositori dan kontribusi anggota kelompok. Repositori: https://github.com/Andavi-dap/WebsiteAgenda-Organisasi. Kontribusi setiap anggota: *[Isi pembagian tugas]*.