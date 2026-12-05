import os
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, HRFlowable
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle

pdf_path = "C:/laragon/www/kabinet-haruna-main/rangkuman_presentasi_haruna.pdf"
doc = SimpleDocTemplate(pdf_path, pagesize=A4,
                        rightMargin=36, leftMargin=36,
                        topMargin=36, bottomMargin=36)

styles = getSampleStyleSheet()

title_style = ParagraphStyle(
    'DocTitle',
    parent=styles['Heading1'],
    fontName='Helvetica-Bold',
    fontSize=15,
    leading=18,
    textColor=colors.HexColor('#1E3A8A'),
    spaceAfter=3
)

subtitle_style = ParagraphStyle(
    'DocSubTitle',
    parent=styles['Normal'],
    fontName='Helvetica',
    fontSize=9.5,
    leading=13,
    textColor=colors.HexColor('#4B5563'),
    spaceAfter=8
)

h2_style = ParagraphStyle(
    'SectionHeading',
    parent=styles['Heading2'],
    fontName='Helvetica-Bold',
    fontSize=11,
    leading=14,
    textColor=colors.HexColor('#1E3A8A'),
    spaceBefore=8,
    spaceAfter=3
)

body_style = ParagraphStyle(
    'BodyTextCustom',
    parent=styles['Normal'],
    fontName='Helvetica',
    fontSize=8.5,
    leading=12,
    textColor=colors.HexColor('#1F2937'),
    spaceAfter=3
)

bullet_style = ParagraphStyle(
    'BulletCustom',
    parent=body_style,
    leftIndent=8,
    spaceAfter=2
)

story = []

story.append(Paragraph("MATERI PRESENTASI: WEBSITE AGENDA ORGANISASI HARUNA (UPDATE TERBARU)", title_style))
story.append(Paragraph("HIMEDIAJKT Kabinet Haruna (Polimedia Jakarta) — Panduan 4 Poin Utama Presentasi & Update Sistem", subtitle_style))
story.append(HRFlowable(width="100%", thickness=1.2, color=colors.HexColor('#1E3A8A'), spaceBefore=2, spaceAfter=6))

# 1. SRS Alignment
story.append(Paragraph("1. Highlight SRS Alignment (Kesesuaian Dokumen SRS)", h2_style))
story.append(Paragraph("• <b>Fokus Utama:</b> Murni mengikuti SRS Kelompok Crushpop, fokus transparansi kegiatan & profil pengurus.", bullet_style))
story.append(Paragraph("• <b>Kesesuaian Fungsional:</b> Menjawab kebutuhan HIMEDIAJKT mendokumentasikan & mempublikasikan agenda terpusat.", bullet_style))
story.append(Paragraph("• <b>Fitur Pendukung SRS:</b> Kalender interaktif, filter status (Akan Datang, Berlangsung, Selesai), daftar kegiatan, profil pengurus, serta dokumentasi setup lengkap pada <code>README.md</code> yang baru.", bullet_style))

# 2. Keamanan & RBAC
story.append(Paragraph("2. Tekankan Keamanan & RBAC (Role-Based Access Control)", h2_style))
story.append(Paragraph("• <b>Pemisahan Peran Tegas:</b> Admin/Pengurus Inti & Ketua Divisi memiliki hak penuh untuk CRUD kegiatan & akses Dashboard Admin. Member/Guest read-only.", bullet_style))
story.append(Paragraph("• <b>Proteksi Sesi & Logout:</b> Dilindungi middleware <code>CheckUserSession</code> & <code>AdminMiddleware</code>. Proses logout kini menggunakan metode <b>POST</b> dengan proteksi token CSRF.", bullet_style))
story.append(Paragraph("• <b>Logika Role:</b> Helper <code>App\\Support\\Role::isAdmin($jabatan)</code> memverifikasi jabatan struktural atau prefix. Unauthorized akses berujung <code>403 Forbidden</code>.", bullet_style))

# 3. Pengujian Otomatis
story.append(Paragraph("3. Pengujian Otomatis (Automated Testing - PHPUnit)", h2_style))
story.append(Paragraph("• <b>Bukti Keandalan Sistem:</b> Fungsionalitas, otorisasi keamanan, dan validasi form telah diuji otomatis via PHPUnit (Feature Tests).", bullet_style))
story.append(Paragraph("• <b>Cakupan Skenario Tes:</b> Menguji guest redirection, read-only member, penyembunyian CTA admin, sukses CRUD admin, validasi form kegiatan (<code>KegiatanRequest</code>), serta validasi parameter kalender.", bullet_style))
story.append(Paragraph("• <b>Hasil:</b> Test suite kini mencakup <b>11 tes lengkap dengan 54 assertions</b> (passing rate 100%) tanpa celah otorisasi atau validasi.", bullet_style))

# 4. Skalabilitas Arsitektur
story.append(Paragraph("4. Skalabilitas Arsitektur (Laravel 12, Blade, & Tailwind CSS)", h2_style))
story.append(Paragraph("• <b>Standar Industri:</b> Laravel 12 (PHP 8.2), Blade Engine, dan Tailwind CSS v4.", bullet_style))
story.append(Paragraph("• <b>Arsitektur Bersih:</b> Pemisahan MVC modular, konfigurasi terpusat (<code>config/haruna.php</code>), serta penambahan script <code>dev</code> di <code>package.json</code> untuk kelancaran development lokal.", bullet_style))
story.append(Paragraph("• <b>Siap Kembangkan:</b> Struktur rapi, teruji, terdokumentasi, dan siap deployment ke production.", bullet_style))

doc.build(story)
print("Updated presentation PDF generated successfully at:", pdf_path)
