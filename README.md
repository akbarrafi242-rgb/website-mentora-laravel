# Mentora - Platform Mentoring Perlombaan Mahasiswa

## Deskripsi
Mentora adalah platform yang menghubungkan mahasiswa dengan mentor berpengalaman di bidang perlombaan. Pengguna dapat memilih mentor sesuai kebutuhan perlombaan mereka.

## Fitur
**Peserta**
- Mencari paket mentoring berdasarkan bidang lomba atau nama mentor
- Mengirim permintaan booking, mengatur jadwal, dan membatalkan sesi
- Chat dengan mentor, termasuk mengirim lampiran
- Melihat riwayat sesi, serta memberi dan mengubah ulasan bintang

**Mentor**
- Dashboard berisi permintaan baru, jadwal hari ini, dan rata-rata ulasan
- Menerima atau menolak permintaan. Sesi dibuat otomatis sesuai isi paket
- Mengelola paket, sesi, dan profil
- Memantau perkembangan tiap peserta

## Tech Stack
- **Framework**: Laravel 12
- **Language**: PHP 8.2
- **Database**: MySQL
- **CSS Framework**: Tailwind CSS
- **Local Server**: XAMPP
- **Build Tool**: Vite

## Cara Menjalankan
Perlu PHP 8.2, Composer, Node.js, dan MySQL (misalnya dari XAMPP).

1. Clone repository ini, lalu jalankan `composer install`
2. Salin `.env.example` menjadi `.env`
3. Buat database kosong, lalu isi `DB_CONNECTION=mysql` dan `DB_DATABASE` di `.env`
4. Jalankan `php artisan key:generate`
5. Jalankan `php artisan migrate`
6. Jalankan `php artisan storage:link` supaya foto dan lampiran bisa dibuka
7. Jalankan `npm install` lalu `npm run dev`
8. Di terminal lain, jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000`

## Developer
- Nama: Rafi Akbar, Faris Rasyid Setiyono, Savira Fithry Az Zahrah
- NIM: 24082010269, 24082010259, 24082010227
