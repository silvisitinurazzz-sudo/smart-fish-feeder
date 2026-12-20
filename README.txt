SMART FISH FEEDER - VERSI AWAL PHP + MYSQL

CARA MENJALANKAN DI XAMPP
1. Ekstrak folder smart-fish-feeder ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih tab Import, pilih file database.sql dari folder proyek, lalu klik Import/Go.
   Alternatif: buka tab SQL, salin isi database.sql, lalu jalankan.
5. Pastikan config.php memakai username root dan password kosong (default XAMPP).
6. Buka http://localhost/smart-fish-feeder/

ISI APLIKASI
- Dashboard
- Persediaan pakan (tambah stok)
- Jadwal pakan (tambah, aktif/nonaktif, hapus)
- Riwayat pakan (menampilkan catatan)
- Notifikasi (tandai dibaca)
- Pengaturan dasar

CATATAN PENTING
- Angka awal pada database adalah data contoh, silakan sesuaikan dengan kondisi alat/kolam.
- Tombol dan halaman ini belum mengirim perintah ke ESP32.
- Riwayat belum otomatis diisi oleh alat.
- Sebelum dipasang ke VPS/hosting, sesuaikan konfigurasi database, keamanan, dan akses.
- Jangan unggah password server atau file rahasia ke GitHub.
