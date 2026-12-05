# SOFTWARE REQUIREMENT SPECIFICATION (SRS)
## Website Agenda Kegiatan Organisasi (HARUNA) — HIMEDIAJKT Polimedia

* **Nomor Dokumen:** SRS-HARUNA-2026-01
* **Versi:** 1.0
* **Tanggal Terbit:** 02 Oktober 2026
* **Status:** Final untuk Ditinjau

---

## Riwayat Revisi Dokumen

| Versi | Tanggal | Deskripsi Perubahan | Disusun Oleh |
| :--- | :--- | :--- | :--- |
| 0.1 | 2 Oktober 2026 | Draf final — hasil elisitasi, analisis kebutuhan, dan spesifikasi arsitektur | Tim CrushPop Tech |
| 0.2 | 10 Oktober 2026 | Pembaruan spesifikasi modul dan arsitektur serverless | Tim CrushPop Tech |
| 1.0 | 15 Oktober 2026 | Finalisasi dokumen SRS untuk persetujuan stakeholder | Tim CrushPop Tech |
| 1.1 | 06 Oktober 2026 | | Tim CrushPop Tech |
| 1.2 | 17 November 2026 | Penambahan fitur Admin (Ketua Himpunan, Wakil Ketua Himpunan, dan Ketua Divisi): pembedaan peran dan pembatasan hak akses pengelolaan kegiatan | |

---

## Lembar Persetujuan

Dokumen ini menjadi dasar kesepakatan formal antara **HIMEDIAJKT Kabinet Haruna** (Politeknik Negeri Media Kreatif Jakarta) dan **Tim Pengembang CrushPop Tech** sebelum tahap perancangan (desain) dan implementasi dilanjutkan.

| Peran | Nama | Tanda Tangan | Tanggal |
| :--- | :--- | :--- | :--- |
| Ketua Himpunan / BPH HIMEDIAJKT | Ramadhan Haidar Esa | [Tanda Tangan Digital] | 15 Oktober 2026 |
| Product Owner / Perwakilan BPH | Riana Anggun Khairunisa | [Tanda Tangan Digital] | 15 Oktober 2026 |
| Project Manager / Tim Pengembang | Riana Anggun Khairunisa, Azmi Zainab | [Tanda Tangan Digital] | 15 Oktober 2026 |
| [Lead System Analyst & Penyusun Dokumen SRS ] | Ahmad Davi Ariyanto | [Tanda Tangan Digital] | 15 Oktober 2026 |

---

## Daftar Isi

* [1. Pendahuluan](#1-pendahuluan)
  * [1.1 Tujuan (Purpose)](#11-tujuan-purpose)
  * [1.2 Ruang Lingkup (Scope)](#12-ruang-lingkup-scope)
  * [1.3 Definisi, Akronim, dan Singkatan](#13-definisi-akronim-dan-singkatan)
  * [1.4 Referensi](#14-referensi)
  * [1.5 Ikhtisar Dokumen](#15-ikhtisar-dokumen)
* [2. Deskripsi Umum](#2-deskripsi-umum)
  * [2.1 Perspektif Produk](#21-perspektif-produk)
  * [2.2 Fungsi Produk](#22-fungsi-produk)
  * [2.3 Karakteristik Pengguna](#23-karakteristik-pengguna)
  * [2.4 Batasan (Constraints)](#24-batasan-constraints)
  * [2.5 Asumsi dan Ketergantungan](#25-asumsi-dan-ketergantungan)
* [3. Kebutuhan Khusus](#3-kebutuhan-khusus)
  * [3.1 Kebutuhan Fungsional (Functional Requirements)](#31-kebutuhan-fungsional-functional-requirements)
  * [3.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)](#32-kebutuhan-non-fungsional-non-functional-requirements)
  * [3.3 Kebutuhan Antarmuka Eksternal (External Interface Requirements)](#33-kebutuhan-antarmuka-eksternal-external-interface-requirements)
* [Lampiran A — Requirement Traceability Matrix (RTM)](#lampiran-a--requirement-traceability-matrix-rtm)
* [Lampiran B — Glosarium Tambahan](#lampiran-b--glosarium-tambahan)

---

## 1. Pendahuluan

### 1.1 Tujuan (Purpose)
Dokumen Software Requirement Specification (SRS) ini bertujuan untuk mendeskripsikan secara lengkap dan rinci kebutuhan fungsional maupun non-fungsional dari Website Agenda Kegiatan Organisasi Mahasiswa HARUNA di lingkungan Himpunan Mahasiswa Teknologi Rekayasa Multimedia (HIMEDIAJKT) Kabinet Haruna, Politeknik Negeri Media Kreatif Jakarta. Dokumen ini disusun berdasarkan hasil elisitasi dan analisis kebutuhan bersama Badan Pengurus Harian (BPH) dan pengurus divisi HIMEDIAJKT.

Dokumen ini ditujukan bagi: (1) Tim Pengembang CrushPop Tech sebagai acuan perancangan dan implementasi perangkat lunak; (2) Tim Penguji (QA) sebagai dasar penyusunan skenario dan kasus uji; (3) Pengurus BPH HIMEDIAJKT sebagai dasar kesepakatan formal mengenai lingkup pekerjaan; serta (4) Pembina Organisasi dan Civitas Akademika Polimedia yang membutuhkan rincian arsitektur sistem.

### 1.2 Ruang Lingkup (Scope)
Sistem yang dibangun bernama Website Agenda Kegiatan Organisasi Mahasiswa Himpunan Mahasiswa Multimedia (HimediaJkt) Kabinet HARUNA. HARUNA adalah sistem berbasis web yang berfungsi sebagai pusat informasi, pengelolaan, dan pemantauan seluruh agenda kegiatan Himpunan Mahasiswa Teknologi Rekayasa Multimedia Polimedia.

Secara umum, HARUNA **MENCAKUP** hal-hal berikut:
* **Autentikasi Pengurus:** Login dan logout menggunakan username dan password. Sesi aktif menyimpan data pengurus meliputi nama, foto profil, dan jabatan.
* **Fitur Admin:** yang dipegang oleh Ketua Himpunan, Wakil Ketua Himpunan, dan Ketua Divisi: hanya Admin yang dapat menambah, mengubah, dan menghapus kegiatan, sedangkan pengurus lain (Staff Ahli dan Anggota Divisi) hanya dapat melihat agenda.
* **Pengelolaan Data Agenda (CRUD):** Menambah, mengubah, dan menghapus kegiatan dengan atribut nama, tanggal, waktu, dan lokasi. Status kegiatan ("akan datang" atau "selesai") ditentukan otomatis oleh sistem berdasarkan tanggal dan waktu server.
* **Dashboard Statistik & Notifikasi:** Ringkasan kartu metrik statistik (total kegiatan, kegiatan akan datang, kegiatan selesai), lencana notifikasi kegiatan mendatang pada ikon lonceng, dan widget 5 kegiatan terbaru.
* **Pencarian Real-Time & Pengelompokan Bulanan:** Pencarian kegiatan secara instan di sisi klien (*live search*), filter kegiatan berdasarkan bulan, serta pemisahan tab/halaman status kegiatan mendatang dan kegiatan selesai.
* **Kalender Interaktif & Tampilan Mobile Responsif:** Dashboard menggunakan FullCalendar 6.1.8 dengan indikator warna status, yaitu hijau untuk kegiatan selesai dan biru untuk kegiatan akan datang. Halaman Kalender (`/kalender`) menggunakan tampilan grid bulanan kustom. Ketika pengguna mengklik sebuah tanggal, muncul modal yang menampilkan daftar agenda pada tanggal tersebut beserta nama, waktu, lokasi, dan status. Pada lebar layar 768 piksel atau kurang, panel navigasi samping (*sidebar*) berubah menjadi satu kolom penuh di atas konten. Sistem belum menggunakan menu hamburger atau *drawer*. Infrastruktur deployment berupa server pribadi berbasis Docker dengan aplikasi Laravel 12 dan basis data MySQL/MariaDB, yang dapat diakses publik melalui domain.

HARUNA **TIDAK MENCAKUP** (di luar lingkup) hal-hal berikut pada rilis pertama ini:
* **Hak Akses Berbasis Peran Terperinci (RBAC / Approval Admin):** Pada rilis pertama seluruh pengurus terautentikasi memiliki hak kelola kegiatan yang selevel. Pembatasan persetujuan bertingkat direncanakan pada Fase 2.
* **Pengiriman Notifikasi Eksternal:** Sistem tidak mengirimkan pengingat otomatis via WhatsApp Gateway atau Email SMTP pihak ketiga pada rilis ini.
* **Registrasi Mandiri Pengguna:** Akun pengurus dikelola secara terpusat oleh administrator dan tidak menyediakan halaman pendaftaran publik mandiri.
* **Presensi Kehadiran & Pendaftaran Peserta:** Sistem berfokus pada manajemen agenda kegiatan, bukan pencatatan kehadiran atau pendaftaran peserta event.
* **Manajemen Keuangan & LPJ:** Pengelolaan anggaran, kas, dan Laporan Pertanggungjawaban (LPJ) berada di luar cakupan sistem HARUNA.
* **Aplikasi Mobile Native:** HARUNA dibangun sebagai Web Application responsif dan tidak menyediakan aplikasi Android/iOS native khusus.

Tujuan utama dibangunnya HARUNA adalah menyediakan satu sumber informasi agenda kegiatan himpunan yang terpusat dan mudah diakses oleh seluruh pengurus, meningkatkan efisiensi pengelolaan dan pemantauan jadwal kegiatan sehingga terhindar dari jadwal yang bentrok atau terlewat, dan meningkatkan transparansi serta koordinasi antar divisi dalam kabinet.

### 1.3 Definisi, Akronim, dan Singkatan

| Istilah | Definisi |
| :--- | :--- |
| **HARUNA** | Website Agenda Kegiatan Organisasi Mahasiswa HIMEDIAJKT Kabinet Haruna. |
| **SRS** | *Software Requirement Specification* dokumen kebutuhan perangkat lunak sesuai standar IEEE 830. |
| **RTM** | *Requirement Traceability Matrix* matriks pelacakan keterkaitan requirement terhadap sumber, desain, dan pengujian. |
| **SLA** | *Service Level Agreement* kesepakatan tingkat layanan minimum sistem. |
| **Kabinet** | Susunan pengurus himpunan pada satu periode kepengurusan, terdiri dari ketua, wakil ketua, dan divisi-divisi. |
| **Admin** | Pengguna dengan hak mengelola data kegiatan (tambah, ubah, hapus), yaitu pengurus berjabatan Ketua Himpunan, Wakil Ketua Himpunan, atau Ketua Divisi. |
| **Pengguna Umum** | Pengurus selain Admin (Staff Ahli dan Anggota Divisi) yang hanya dapat melihat agenda kegiatan, tanpa hak tambah, ubah, atau hapus. |
| **Kegiatan** | Agenda atau acara himpunan yang dicatat di sistem dengan atribut nama, tanggal, waktu, lokasi, dan status. |

### 1.4 Referensi
1. IEEE Std 830-1998, *Recommended Practice for Software Requirements Specifications*.
2. ISO/IEC/IEEE 29148:2018, *Systems and software engineering — Life cycle processes — Requirements engineering*.
3. Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (data nama, jabatan, dan foto pengurus).
4. Dokumentasi Laravel 12 ([https://laravel.com/docs/12.x](https://laravel.com/docs/12.x)) dan dokumentasi FullCalendar 6 ([https://fullcalendar.io/docs](https://fullcalendar.io/docs)).
5. Struktur kabinet dan program kerja Himpunan Mahasiswa Teknologi Rekayasa Multimedia.

### 1.5 Ikhtisar Dokumen
Selain bagian Pendahuluan ini, dokumen SRS terdiri dari: Bab 2 (Deskripsi Umum) yang menjelaskan gambaran besar produk, karakteristik pengguna, serta batasan dan asumsi; Bab 3 (Kebutuhan Khusus) yang memuat rincian seluruh kebutuhan fungsional, non-fungsional, dan antarmuka eksternal sistem; serta Lampiran yang memuat *Requirement Traceability Matrix* dan Glosarium tambahan.

---

## 2. Deskripsi Umum

### 2.1 Perspektif Produk
HARUNA dibangun sebagai sistem terpusat berbasis web responsif dengan arsitektur modern 3-tier. Sistem ini berdiri sendiri sebagai platform utama pengelolaan agenda kegiatan HIMEDIAJKT.

Secara arsitektur, HARUNA terdiri dari 3 komponen utama: (1) antarmuka web berbasis template Blade yang memuat halaman login, dashboard, daftar kegiatan, kalender, dan profil; (2) aplikasi server berbasis Laravel 12 (PHP 8.2) yang memuat controller autentikasi dan kegiatan serta model Eloquent; serta (3) basis data relasional MySQL/MariaDB yang menyimpan data kegiatan.

Kombinasi arsitektur ini menjamin skalabilitas tinggi, kemudahan pemeliharaan, dan biaya operasional yang efisien bagi organisasi mahasiswa.

### 2.2 Fungsi Produk
Ringkasan fungsi-fungsi utama sistem HARUNA adalah sebagai berikut:
* Autentikasi pengurus (login dan logout) beserta penentuan peran Admin atau Pengguna Umum.
* Pengelolaan data kegiatan oleh Admin: tambah, ubah, dan hapus, dengan status kegiatan ditentukan otomatis.
* Dashboard berisi ringkasan statistik kegiatan, pencarian *real-time*, dan notifikasi kegiatan akan datang.
* Daftar kegiatan (semua, akan datang, selesai) yang dikelompokkan per bulan.
* Kalender kegiatan bulanan dan kalender interaktif pada dashboard.
* Profil pengguna (foto, nama, jabatan, dan peran pengurus).

### 2.3 Karakteristik Pengguna

| Jenis Pengguna | Karakteristik | Frekuensi Penggunaan |
| :--- | :--- | :--- |
| **Admin — Ketua Himpunan dan Wakil Ketua Himpunan** | Mahasiswa dengan keahlian teknis dasar; mengakses melalui laptop atau smartphone; memiliki hak penuh mengelola (tambah, ubah, hapus) agenda himpunan. | Harian (3-5 kali/minggu) |
| **Admin — Ketua Divisi (9 divisi)** | Mahasiswa dengan keahlian teknis dasar; menggunakan laptop atau smartphone; memiliki hak mengelola agenda kegiatan. | Mingguan (1-3 kali/minggu) |
| **Pengguna Umum — Staff Ahli** | Mahasiswa dengan keahlian teknis dasar; hanya melihat jadwal kegiatan serta menggunakan pencarian dan kalender (hak akses hanya baca). | Insidental / Mingguan |
| **Pengguna Umum — Anggota Divisi** | Mahasiswa dengan keahlian teknis dasar; terutama melihat jadwal kegiatan dan notifikasi kegiatan akan datang (hak akses hanya baca). | Insidental |

### 2.4 Batasan (Constraints)
* Aplikasi deployment di server pribadi berbasis Docker dengan MySQL/MariaDB dan domain publik.
* Data pribadi pengurus (nama, jabatan, dan foto) hanya digunakan untuk keperluan internal himpunan dan harus dikelola sesuai UU Pelindungan Data Pribadi.
* Pengguna harus menggunakan browser modern dengan JavaScript aktif (Chrome, Edge, Firefox, atau Safari versi terbaru) karena pencarian dan kalender berjalan di sisi klien.
* Teknologi yang digunakan: PHP 8.2 atau lebih baru, Laravel 12, basis data MySQL/MariaDB, template Blade, dan FullCalendar 6.1.8.
* Sistem dikembangkan oleh tim mahasiswa dengan memanfaatkan perangkat lunak *open source* dan layanan hosting yang tersedia, dengan jadwal pengembangan mengikuti tenggat proyek perkuliahan.

### 2.5 Asumsi dan Ketergantungan
* Layanan CDN pihak ketiga (jsDelivr untuk FullCalendar dan Google Fonts untuk font Poppins) dapat diakses oleh pengguna.
* Seluruh pengurus yang berhak mengakses sistem telah didaftarkan oleh tim pengembang dan mengetahui nama serta kata sandi akunnya.
* Peran Admin ditetapkan berdasarkan jabatan pada data akun pengurus (Ketua Himpunan, Wakil Ketua Himpunan, dan Ketua Divisi); apabila terjadi pergantian kepengurusan, data akun diperbarui oleh tim pengembang.
* Pengguna memiliki koneksi internet yang stabil, dan server basis data tersedia selama sistem beroperasi.
* Zona waktu server dikonfigurasi ke `Asia/Jakarta` (WIB) agar status kegiatan (akan datang atau selesai) sesuai dengan waktu lokal pengguna.
* Pengguna menerima pengarahan singkat penggunaan sistem sebelum *go-live*.

---

## 3. Kebutuhan Khusus

Bab ini memuat rincian seluruh kebutuhan fungsional, non-fungsional, dan antarmuka eksternal HARUNA secara spesifik dan terukur sesuai standar IEEE 830. Setiap requirement diidentifikasi dengan kode unik untuk keterlacakan pada tahap pengujian.

Format ID: `REQ-F-xx` untuk Fungsional, `REQ-NF-xx` untuk Non-Fungsional. Prioritas dikategorikan menjadi Tinggi, Sedang, dan Rendah.

### 3.1 Kebutuhan Fungsional (Functional Requirements)

#### 3.1.1 Modul Autentikasi Pengguna
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-F-01** | Sistem harus menyediakan halaman login yang meminta nama dan kata sandi, dan mengarahkan pengguna ke dashboard bila kombinasi nama (tidak peka huruf besar/kecil) dan kata sandi sesuai dengan akun pengurus yang terdaftar. | Tinggi |
| **REQ-F-02** | Sistem harus menampilkan pesan *"Nama / Password salah"* dan tetap berada di halaman login apabila nama atau kata sandi tidak sesuai. | Tinggi |
| **REQ-F-03** | Sistem harus menyimpan nama, jabatan, dan foto pengurus pada sesi pengguna setelah login berhasil. | Sedang |
| **REQ-F-04** | Sistem harus mengalihkan pengguna yang belum login ke halaman login ketika mengakses halaman dashboard. | Tinggi |
| **REQ-F-05** | Sistem harus menghapus sesi pengguna dan mengarahkan pengguna ke halaman login ketika pengguna memilih Logout. | Tinggi |

#### 3.1.2 Modul Manajemen Kegiatan
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-F-06** | Sistem harus menyediakan formulir tambah kegiatan bagi Admin dengan isian nama kegiatan, tanggal, waktu, dan lokasi, serta menyimpan data kegiatan ke basis data dan menampilkan pesan keberhasilan. | Tinggi |
| **REQ-F-07** | Sistem harus menolak penyimpanan atau perubahan kegiatan apabila salah satu isian nama kegiatan, tanggal (format tanggal valid), waktu, atau lokasi kosong. | Tinggi |
| **REQ-F-08** | Sistem harus menentukan status kegiatan secara otomatis, yaitu "selesai" apabila gabungan tanggal dan waktu kegiatan sudah lewat dari waktu saat ini, dan "akan datang" apabila belum. | Tinggi |
| **REQ-F-09** | Sistem harus menyediakan fitur ubah kegiatan bagi Admin melalui halaman ubah kegiatan yang dapat diakses dari Semua Kegiatan dan Kelola Agenda, dengan data kegiatan terisi otomatis dan hasil perubahan tersimpan beserta status terbarui. | Tinggi |
| **REQ-F-10** | Sistem harus menyediakan fitur hapus kegiatan bagi Admin yang didahului popup konfirmasi, dan menghapus data kegiatan hanya setelah pengguna menekan tombol Hapus. | Tinggi |

#### 3.1.3 Modul Dashboard dan Pencarian
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-F-11** | Sistem harus menampilkan dashboard berisi sapaan dengan nama pengguna serta kartu ringkasan jumlah total kegiatan, kegiatan akan datang, dan kegiatan selesai. | Tinggi |
| **REQ-F-12** | Sistem harus menampilkan daftar kegiatan terurut berdasarkan tanggal terdekat beserta lencana status, dan menyediakan tautan *"Lihat Semua"* menuju halaman Semua Kegiatan. | Sedang |
| **REQ-F-13** | Sistem harus menyaring daftar kegiatan secara *real-time* (tanpa memuat ulang halaman) berdasarkan kata kunci yang diketik pengguna pada kolom pencarian. | Sedang |
| **REQ-F-14** | Sistem harus menampilkan lencana notifikasi berisi jumlah kegiatan berstatus "akan datang" pada dashboard, dan mengarahkan pengguna ke halaman Akan Datang ketika ikon notifikasi dipilih. | Sedang |

#### 3.1.4 Modul Daftar Kegiatan per Status
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-F-15** | Sistem harus menampilkan seluruh kegiatan pada halaman Semua Kegiatan, dikelompokkan per bulan dan tahun serta terurut dari tanggal terawal, dengan fitur pencarian dan pembagian halaman (*pagination*). | Tinggi |
| **REQ-F-16** | Sistem harus menampilkan pada halaman Akan Datang hanya kegiatan yang tanggal dan waktunya belum lewat, dikelompokkan per bulan dan tahun. | Tinggi |
| **REQ-F-17** | Sistem harus menampilkan pada halaman Selesai hanya kegiatan yang tanggal dan waktunya sudah lewat, dikelompokkan per bulan dan tahun. | Tinggi |

#### 3.1.5 Modul Kalender Kegiatan
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-F-18** | Sistem harus menampilkan kalender bulanan yang memuat kegiatan pada tanggal terkait, dengan bulan dan tahun default sesuai tanggal saat ini. | Tinggi |
| **REQ-F-19** | Sistem harus menyediakan navigasi ke bulan sebelumnya dan bulan berikutnya pada halaman kalender, termasuk pergantian tahun (Desember ke Januari dan sebaliknya). | Sedang |
| **REQ-F-20** | Sistem harus menampilkan kalender interaktif pada dashboard dengan pembeda warna: biru untuk kegiatan akan datang dan hijau untuk kegiatan selesai. | Sedang |

#### 3.1.6 Modul Profil Pengguna
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-F-21** | Sistem harus menampilkan halaman profil berisi foto, nama, jabatan, dan peran (Admin atau Anggota) pengurus yang sedang login. | Sedang |
| **REQ-F-22** | Sistem harus menyediakan menu profil pada header dashboard yang berisi tautan View Profile dan Logout. | Rendah |

#### 3.1.7 Modul Hak Akses Admin
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-F-23** | Sistem harus menentukan peran pengguna saat login berdasarkan jabatan: peran Admin untuk jabatan Ketua Himpunan, Wakil Ketua Himpunan, dan Ketua Divisi (seluruh divisi), dan peran Pengguna Umum untuk jabatan lainnya, serta menyimpan peran tersebut pada sesi pengguna. | Tinggi |
| **REQ-F-24** | Sistem harus menampilkan menu Tambah Kegiatan hanya kepada Admin, dan menolak permintaan penambahan kegiatan dari Pengguna Umum (termasuk akses langsung melalui URL) dengan pesan bahwa pengguna tidak memiliki hak akses. | Tinggi |
| **REQ-F-25** | Sistem harus menampilkan tombol Edit dan Delete pada daftar kegiatan hanya kepada Admin, dan menolak permintaan ubah dan hapus kegiatan dari Pengguna Umum di sisi server. | Tinggi |
| **REQ-F-26** | Sistem harus tetap mengizinkan Pengguna Umum melihat dashboard, daftar kegiatan, kalender, pencarian, notifikasi, dan profil tanpa hak mengubah data kegiatan. | Tinggi |
| **REQ-F-27** | Sistem harus menampilkan label peran (Admin atau Anggota) pada halaman profil dan menu profil sehingga pengguna mengetahui hak aksesnya. | Rendah |

---

### 3.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)

#### 3.2.1 Performa (Performance)
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-NF-01** | Sistem harus memuat halaman dashboard dalam waktu paling lama 3 detik pada koneksi broadband/4G dengan data hingga 500 kegiatan. | Sedang |
| **REQ-NF-02** | Sistem harus menampilkan hasil pencarian kegiatan dalam waktu kurang dari 1 detik setelah pengguna mengetik kata kunci, tanpa memuat ulang halaman. | Sedang |

#### 3.2.2 Keamanan (Security)
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-NF-03** | Sistem harus membatasi akses halaman pengelolaan dan penampilan kegiatan hanya untuk pengguna yang sudah login. | Tinggi |
| **REQ-NF-04** | Sistem harus memvalidasi hak akses Admin di sisi server (misalnya melalui middleware) pada setiap route tambah, ubah, dan hapus kegiatan, tidak hanya dengan menyembunyikan tombol pada antarmuka, dan menolak permintaan tanpa hak akses dengan kode respons 403. | Tinggi |
| **REQ-NF-05** | Sistem harus menyertakan token CSRF pada setiap formulir yang mengubah data (tambah, ubah, dan hapus kegiatan serta login). | Tinggi |
| **REQ-NF-06** | Sistem harus menyimpan kata sandi pengguna dalam bentuk hash (misalnya bcrypt) dan tidak menampilkannya dalam bentuk teks biasa, serta menyembunyikan karakter kata sandi pada kolom isian. | Tinggi |

#### 3.2.3 Kegunaan (Usability)
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-NF-07** | Sistem harus menampilkan antarmuka dalam Bahasa Indonesia dengan menu navigasi yang konsisten pada seluruh halaman (Dashboard, Tambah Kegiatan khusus Admin, Kalender, Akan Datang, Selesai). | Sedang |
| **REQ-NF-08** | Sistem harus menampilkan tata letak yang responsif dan dapat digunakan pada lebar layar minimal 360 piksel (smartphone) hingga layar desktop. | Sedang |

#### 3.2.4 Keandalan dan Ketersediaan (Reliability & Availability)
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-NF-09** | Sistem harus mencapai ketersediaan (*uptime*) minimal 99% per bulan, di luar jadwal pemeliharaan yang diumumkan. | Sedang |
| **REQ-NF-10** | Sistem harus menampilkan pesan kesalahan yang jelas dan tidak menyimpan data apabila validasi isian gagal atau terjadi kegagalan pada basis data. | Tinggi |

#### 3.2.5 Pemeliharaan (Maintainability)
| ID | Deskripsi Requirement | Prioritas |
| :--- | :--- | :--- |
| **REQ-NF-11** | Sistem harus dibangun dengan pola MVC pada framework Laravel 12 dengan pemisahan controller, model, dan view agar mudah dipelihara dan dikembangkan. | Sedang |
| **REQ-NF-12** | Sistem harus mengelola skema basis data melalui migrasi dan menyimpan kode sumber pada repositori Git dengan riwayat perubahan. | Sedang |

---

### 3.3 Kebutuhan Antarmuka Eksternal (External Interface Requirements)

#### 3.3.1 Antarmuka Pengguna (User Interfaces)
* Platform web responsif dengan tata letak menu samping (*sidebar*) dan header berisi pencarian, notifikasi, serta menu profil; font Poppins; dapat diakses melalui Chrome, Edge, Firefox, dan Safari versi terbaru.
* Pada perangkat mobile, sistem diakses melalui browser dengan tampilan responsif; tidak tersedia aplikasi mobile native pada rilis pertama.

#### 3.3.2 Antarmuka Perangkat Keras (Hardware Interfaces)
* Tidak ada perangkat keras khusus; cukup perangkat (PC, laptop, atau smartphone) dengan browser dan koneksi internet.

#### 3.3.3 Antarmuka Perangkat Lunak (Software Interfaces)
* Pustaka FullCalendar 6.1.8 yang dimuat dari CDN jsDelivr untuk kalender interaktif pada dashboard, dan Google Fonts untuk font Poppins.
* Basis data MySQL/MariaDB (skema `db_organisasi`) yang diakses melalui Eloquent ORM Laravel.
* Tidak terdapat integrasi layanan email (SMTP) maupun REST API publik pada rilis pertama.

#### 3.3.4 Antarmuka Komunikasi (Communication Interfaces)
* Komunikasi antara browser dan server menggunakan protokol HTTPS/TLS (disediakan oleh platform hosting) dengan pola request-response HTTP.
* Tidak terdapat layanan notifikasi push (FCM/APNs) pada rilis pertama.

---

## Lampiran A — Requirement Traceability Matrix (RTM)

Tabel berikut melacak keterkaitan requirement kunci dari sumber kebutuhan pengguna (User Requirement), modul desain terkait, hingga identitas kasus uji (Test Case) yang akan disusun pada tahap pengujian. RTM lengkap untuk seluruh requirement dikelola secara terpisah sebagai dokumen hidup (living document) sepanjang siklus proyek.

| ID Req. | Sumber (User Req.) | Modul Desain Terkait | ID Test Case |
| :--- | :--- | :--- | :--- |
| **REQ-F-01** | UR-01: Pengurus dapat masuk ke sistem menggunakan akun masing-masing | Modul Autentikasi (`AuthController`, halaman login) | TC-101, TC-102 |
| **REQ-F-06** | UR-02: Pengurus dapat menambahkan kegiatan baru | Modul Manajemen Kegiatan (`KegiatanController::store`, halaman tambah) | TC-103, TC-104 |
| **REQ-F-09** | UR-03: Pengurus dapat mengubah dan menghapus kegiatan | Modul Manajemen Kegiatan (`update`, `destroy`, halaman Semua Kegiatan) | TC-105, TC-106 |
| **REQ-F-23** | UR-09: Hanya Ketua Himpunan, Wakil Ketua, dan Ketua Divisi yang dapat mengelola kegiatan | Modul Hak Akses Admin (peran pada sesi, pembatasan route dan tampilan) | TC-111, TC-112, TC-113 |
| **REQ-F-13** | UR-04: Pengurus dapat mencari kegiatan dengan cepat | Modul Dashboard dan Pencarian | TC-107 |
| **REQ-F-16** | UR-05: Pengurus dapat melihat kegiatan akan datang dan selesai | Modul Daftar Kegiatan per Status | TC-108, TC-109 |
| **REQ-F-18** | UR-06: Pengurus dapat melihat agenda dalam bentuk kalender | Modul Kalender Kegiatan | TC-110 |
| **REQ-NF-01** | UR-07: Sistem harus cepat diakses oleh pengurus | Antarmuka web dan infrastruktur hosting | TC-201 |
| **REQ-NF-03** | UR-08: Hanya pengurus yang boleh mengakses data agenda | Modul Autentikasi dan sesi pengguna | TC-202 |
| **REQ-NF-04** | UR-09: Hak akses Admin harus tidak dapat dilewati oleh Pengguna Umum | Modul Hak Akses Admin (middleware otorisasi) | TC-203 |

> **Catatan:** RTM ini akan diperbarui secara berkala pada tahap desain dan pengujian.

---

## Lampiran B — Glosarium Tambahan

| Istilah | Penjelasan |
| :--- | :--- |
| **Divisi** | Satuan kerja dalam kabinet himpunan, antara lain Sekretaris, Bendahara, Pengembangan Sumberdaya Mahasiswa, Pengabdian Masyarakat, Komunikasi dan Informasi, Kemahasiswaan, Hubungan Masyarakat, Ekonomi Kreatif, serta Penelitian dan Pengembangan. |
| **Staff Ahli** | Pengurus yang membantu ketua divisi pada divisi tertentu dalam kabinet. |
| **Dashboard** | Halaman utama setelah login yang menampilkan ringkasan kegiatan, pencarian, notifikasi, daftar kegiatan, dan kalender. |
| **CRUD** | *Create, Read, Update, Delete* — operasi dasar pengelolaan data (tambah, lihat, ubah, hapus). |
| **RBAC** | *Role-Based Access Control* — model kontrol akses sistem berdasarkan peran pengguna; pada HARUNA diterapkan dengan dua peran, yaitu Admin dan Pengguna Umum. |
| **Uptime** | Persentase waktu sistem beroperasi normal dan dapat diakses pengguna dalam periode tertentu. |
| **Audit Trail** | Catatan kronologis yang merekam siapa melakukan perubahan apa dan kapan terhadap suatu data dalam sistem. |