<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD', 'ketua123');
        $defaultPassword = env('SEED_DEFAULT_PASSWORD', 'pengurus123');

        $users = [
            ['nama' => 'Ramadan Haidar Esa', 'password' => $adminPassword, 'jabatan' => 'Ketua Himpunan', 'foto' => 'ramadan_haidar_esa.jpg'],
            ['nama' => 'Riana Anggun Khairunisa', 'password' => $adminPassword, 'jabatan' => 'Wakil Ketua Himpunan', 'foto' => 'riana_anggun_khairunisa.jpg'],
            ['nama' => 'Shahnaz Alya Rafianti', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Sekretaris', 'foto' => 'shahnaz_alya_rafianti.jpg'],
            ['nama' => 'Fauzan Ahmad Melia Putra', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Sekretaris', 'foto' => 'fauzan_ahmad_melia_putra.jpg'],
            ['nama' => 'Friska Andini', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Sekretaris', 'foto' => 'friska_andini.jpg'],
            ['nama' => 'Muhammad Fahry', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Sekretaris', 'foto' => 'muhammad_fahry.jpg'],
            ['nama' => 'Nabila Dwi Maryani', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Sekretaris', 'foto' => 'nabila_dwi_maryani.jpg'],
            ['nama' => 'Annisa Putri Azahra', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Bendahara', 'foto' => 'annisa_putri_azahra.jpg'],
            ['nama' => 'Rakha Maisan', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Bendahara', 'foto' => 'rakha_maisan.jpg'],
            ['nama' => 'Agnesia Putri Adinda', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Bendahara', 'foto' => 'agnesia_putri_adinda.jpg'],
            ['nama' => 'Siti Syifa Nurhayati', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Bendahara', 'foto' => 'siti_syifa_nurhayati.jpg'],
            ['nama' => 'Denisse Christiano Budihardja', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Pengembangan Sumberdaya Mahasiswa', 'foto' => 'denisse_christiano_budihardja.jpg'],
            ['nama' => 'Azmi Zainab', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli PSDM Pengembangan Sumberdaya Mahasiswa', 'foto' => 'azmi_zainab.jpg'],
            ['nama' => 'Ziddane Ath-Thoriq Ruhyana', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengembangan Sumberdaya Mahasiswa', 'foto' => 'ziddane_aththoriq_ruhyana.jpg'],
            ['nama' => 'Ali Ridho', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengembangan Sumberdaya Mahasiswa', 'foto' => 'ali_ridho.jpg'],
            ['nama' => 'Pratama Raca Setiawan', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengembangan Sumberdaya Mahasiswa', 'foto' => 'pratama_raca_setiawan.jpg'],
            ['nama' => 'Yumna', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengembangan Sumberdaya Mahasiswa', 'foto' => 'yumna.jpg'],
            ['nama' => 'Julisca Cindy Larasati', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Pengabdian Masyarakat', 'foto' => 'julisca_cindy_larasati.jpg'],
            ['nama' => 'Nayla Ramadhani', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Pengabdian Masyarakat', 'foto' => 'nayla_ramadhani.jpg'],
            ['nama' => 'Subekti Rahman', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Pengabdian Masyarakat', 'foto' => 'subekti_rahman.jpg'],
            ['nama' => 'Muhammad Zaki Adzani', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Pengabdian Masyarakat', 'foto' => 'muhammad_zaki_adzani.jpg'],
            ['nama' => 'Abidzar Titan Zacky', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengabdian Masyarakat', 'foto' => 'abidzar_titan_zacky.jpg'],
            ['nama' => 'Kayla Salsabilah Agustin', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengabdian Masyarakat', 'foto' => 'kayla_salsabilah_agustin.jpg'],
            ['nama' => 'Mahesa Billah Syawali', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengabdian Masyarakat', 'foto' => 'mahesa_billah_syawali.jpg'],
            ['nama' => 'Muhamad Bagas Al Haqqi', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengabdian Masyarakat', 'foto' => 'muhamad_bagas_al_haqqi.jpg'],
            ['nama' => 'Tanjung Loudry Irawan', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Pengabdian Masyarakat', 'foto' => 'tanjung_loudry_irawan.jpg'],
            ['nama' => 'Hazel Yuri Ardiantoro', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Komunikasi dan Informasi', 'foto' => 'hazel_yuri_ardiantoro.jpg'],
            ['nama' => 'Dealova Aura', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Komunikasi dan Informasi', 'foto' => 'dealova_aura.jpg'],
            ['nama' => 'Muhammad Hisyam Patih M', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Komunikasi dan Informasi', 'foto' => 'muhammad_hisyam_patih_m.jpg'],
            ['nama' => 'Muhana Perdana Putra', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Komunikasi dan Informasi', 'foto' => 'muhana_perdana.jpg'],
            ['nama' => 'Achmad Satrio', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Komunikasi dan Informasi', 'foto' => 'achmad_satrio.jpg'],
            ['nama' => 'Rainer Adityama', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Komunikasi dan Informasi', 'foto' => 'reiner_adityama.jpg'],
            ['nama' => 'Athaya Nabila Kayana', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Komunikasi dan Informasi', 'foto' => 'athaya_nabila_kayana.jpg'],
            ['nama' => 'Fahira Aulia Rizki', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Komunikasi dan Informasi', 'foto' => 'fahira_aulia_rizki.jpg'],
            ['nama' => 'Firlia Khansa Fathinah', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Komunikasi dan Informasi', 'foto' => 'firlia_khansa_fathinah.jpg'],
            ['nama' => 'Haniin Az Zahra', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Komunikasi dan Informasi', 'foto' => 'haniin_az_zahra.jpg'],
            ['nama' => 'Nadhin Galuh Ekania Wijanarko', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Komunikasi dan Informasi', 'foto' => 'nadhin_galuh_ekania_wijanarko.jpg'],
            ['nama' => 'Syifa Aulia Ramadhani', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Komunikasi dan Informasi', 'foto' => 'syifa_aulia_ramadhani.jpg'],
            ['nama' => 'Veby Nurfauziah', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Komunikasi dan Informasi', 'foto' => 'veby_nurfauziah.jpg'],
            ['nama' => 'Ladykeiren Sekawanie Loviandri', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Kemahasiswaan', 'foto' => 'ladykeiren_sekawanie_loviandri.jpg'],
            ['nama' => 'Aufa Ananda Fizla', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Kemahasiswaan', 'foto' => 'aufa_ananda_fizla.jpg'],
            ['nama' => 'Rafif Pandu Putra', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Kemahasiswaan', 'foto' => 'rafif_pandu_putra.jpg'],
            ['nama' => 'Aditya Indrayana', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Kemahasiswaan', 'foto' => 'aditya_indrayana.jpg'],
            ['nama' => 'Annisa Zhafirah', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Kemahasiswaan', 'foto' => 'annisa_zhafirah.jpg'],
            ['nama' => 'Arifah Dwiyanti', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Kemahasiswaan', 'foto' => 'arifah_dwiyanti.jpg'],
            ['nama' => 'Gandes Sausan Maheswari Harjanto', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Kemahasiswaan', 'foto' => 'gandes_sausan_maheswari_harjanto.jpg'],
            ['nama' => 'Miftahkhul Khoir', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Kemahasiswaan', 'foto' => 'miftahkhul_khoir.jpg'],
            ['nama' => 'Irviean Yoga Mahardika', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Hubungan Masyarakat', 'foto' => 'irviean_yoga_mahardika.jpg'],
            ['nama' => 'Siti Nur Azizah', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Hubungan Masyarakat', 'foto' => 'siti_nur_azizah.jpg'],
            ['nama' => 'Andi Andreas Sakhi', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Hubungan Masyarakat', 'foto' => 'andy_andreas_sakhi.jpg'],
            ['nama' => 'Flavine Ferdiansyah', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Hubungan Masyarakat', 'foto' => 'flavine_ferdiansyah.jpg'],
            ['nama' => 'Helena Aurelia Nurlaily', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Hubungan Masyarakat', 'foto' => 'helena_aurelia_nurlaily.jpg'],
            ['nama' => 'Nadjma Khayla Achmad', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Hubungan Masyarakat', 'foto' => 'nadjma_khayla_achmad.jpg'],
            ['nama' => 'Ridho Gagah Indrayana', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Hubungan Masyarakat', 'foto' => 'ridho_gagah_indrayana.jpg'],
            ['nama' => 'Selva Amanda', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Ekonomi Kreatif', 'foto' => 'selva_amanda.jpg'],
            ['nama' => 'Dzazkiyah Aulia K', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Ekonomi Kreatif', 'foto' => 'dzazkiyah_aulia_k.jpg'],
            ['nama' => 'Anisa Safira Putri', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Ekonomi Kreatif', 'foto' => 'anisa_safira_putri.jpg'],
            ['nama' => 'Daaniys Khalila Ramadhan', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Ekonomi Kreatif', 'foto' => 'daaniys_khalila_ramadhan.jpg'],
            ['nama' => 'Farel Abieza Azri', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Ekonomi Kreatif', 'foto' => 'farel_abieza_azri.jpg'],
            ['nama' => 'Nasywa Syakira Ramadhani', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Ekonomi Kreatif', 'foto' => 'nasywa_syakira_ramadhani.jpg'],
            ['nama' => 'Mayrel Zico Fadlan', 'password' => $adminPassword, 'jabatan' => 'Ketua Divisi Penelitian dan Pengembangan', 'foto' => 'mayrel_zico_fadlan.jpg'],
            ['nama' => 'Samuel Pratama Bangun', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Penelitian dan Pengembangan', 'foto' => 'samuel_pratama_bangun.jpg'],
            ['nama' => 'Naufal Akbar Kaffatah Hakim', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Penelitian dan Pengembangan', 'foto' => 'naufal_akbar_kaffatah_hakim.jpg'],
            ['nama' => 'Muhammad Fachri', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Penelitian dan Pengembangan', 'foto' => 'muhammad_fachri.jpg'],
            ['nama' => 'Muhammad Fauzan Haqqi', 'password' => $defaultPassword, 'jabatan' => 'Staff Ahli Penelitian dan Pengembangan', 'foto' => 'muhammad_fauzan_haqqi.jpg'],
            ['nama' => 'Farhan Awalutfi', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Penelitian dan Pengembangan', 'foto' => 'farhan_awalutfi.jpg'],
            ['nama' => 'Ja’far Kholid Al Munawar', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Penelitian dan Pengembangan', 'foto' => 'ja_far_kholid_al_munawar.jpg'],
            ['nama' => 'Muhammad Yasir', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Penelitian dan Pengembangan', 'foto' => 'muhammad_yasir.jpg'],
            ['nama' => 'Siwi Utami Ramadhani', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Penelitian dan Pengembangan', 'foto' => 'siwi_utami_ramadhani.jpg'],
            ['nama' => 'Yoga Cipta Pratama', 'password' => $defaultPassword, 'jabatan' => 'Anggota Divisi Penelitian dan Pengembangan', 'foto' => 'yoga_cipta_pratama.jpg'],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['nama' => $userData['nama']],
                [
                    'jabatan' => $userData['jabatan'],
                    'foto' => $userData['foto'],
                    'password' => Hash::make($userData['password']),
                ]
            );
        }
    }
}
