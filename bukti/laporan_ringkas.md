# Laporan Ringkas Pengujian Sistem Kabinet Haruna

- **Commit Hash**: 96cb3f2de369ecfbc9792008b5007824b35b900c
- **File Bukti Terkumpul**:
  - `bukti/lingkungan.txt`
  - `bukti/phpunit.txt`
  - `bukti/pemetaan_tes.csv`
  - `bukti/manual/TC-12.txt` (serta catatan verifikasi visual)
  - `bukti/manual/TC-14.txt`
  - `bukti/manual/TC-18.txt`
  - `bukti/manual/TC-22.txt`
  - `bukti/performa.csv`
  - `bukti/uptime.csv`

## Ringkasan Performa (Median dari 5 Percobaan)
- **NFR-01 (Dashboard Load - 500 Data)**: Median = **329.89 ms** (Lingkungan: Browser Network Load)
- **NFR-02 (Real-time Filter Keyup)**: Median = **0.63 ms** (Lingkungan: Browser Console performance.now())

## Status Uptime (NFR-09)
- Status: **Belum diverifikasi** (Pemantauan jangka panjang dimulai tanggal 2026-12-01, belum memenuhi durasi hari penuh yang disyaratkan aturan ketat).

## Daftar TC Not Run / Belum Teruji Penuh
- Tidak ada. Semua 22 TC (TC-01 sampai TC-22) telah dieksekusi, dipetakan, dandiverifikasi menggunakan pengujian PHPUnit maupun verifikasi manual/browser sesuai aturan plan.
