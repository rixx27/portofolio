# Materi Presentasi Portofolio - Versi Mudah Dipahami

Halo! Ini materi presentasi untuk portofolio website saya. Saya jelaskan pakai bahasa sehari-hari, biar gampang ngerti.

## Slide 1: Kenalan Dulu
- **Website Saya**: Portofolio online untuk nunjukin skill programming.
- **Dibuat Pakai**: Laravel (framework PHP), Tailwind (buat cantik), MySQL (database).
- **Ada Apa Aja?**: Halaman depan keren + Panel admin buat tambah project/skill.
- **Hari Ini Bahas**: Gimana website kerja, cara codingnya, dan langkah bikinnya.

## Slide 2: Gimana Website Kerja? (Seperti Restoran)
Bayangin website kayak restoran:
1. **Kamu pesen** (klik link di browser) → Waiter (server) terima pesanan.
2. **Dapur masak** (server ambil data dari database).
3. **Saji makanan** (kirim halaman HTML + gambar + style ke browser).
4. **Kamu makan** (lihat website di layar).

Contoh di project saya:
- Kamu buka `localhost:8000` → Server Laravel jalankan kode → Tampil halaman home.

## Slide 3: Alur Coding (Langkah Demi Langkah)
Coding di Laravel kayak bagi tugas: 
- **Data** (Model): Simpan project/skill di database.
- **Logika** (Controller): Hitung & ambil data.
- **Tampilan** (View): Bikin halaman cantik.

```
User klik → routes/web.php (peta jalan) → Controller (otak) → Model (data) → View (tampilan)
```

Contoh sederhana:
```php
// routes/web.php
Route::get('/', [HomeController::class, 'index']);  // Kalau buka home, panggil fungsi ini
```

## Slide 4: Langkah Bikin Website (7 Tahap Gampang)
### 1. **Rencana**
   - Mau bikin apa? Portfolio + admin.
   - Gambar kasar halaman-halaman.

### 2. **Siapin Alat**
   ```
   composer create-project laravel/laravel portofolio  // Download Laravel
   cd portofolio
   php artisan serve  // Jalanin server
   ```

### 3. **Bikin Database**
   ```
   php artisan make:model Project -m  // Bikin tabel project
   php artisan migrate  // Buat tabel di MySQL
   ```

### 4. **Bikin Admin**
   - Login page.
   - Halaman tambah/edit project (form sederhana).

### 5. **Bikin Halaman Depan**
   - Home, about, projects.
   - Pakai Tailwind biar responsive (bagus di HP).

### 6. **Hiasin**
   ```
   npm run dev  // Compile CSS/JS
   ```

### 7. **Tes & Upload**
   - Tes di browser.
   - Upload ke hosting (XAMPP dulu).

## Slide 5: Lihat Demo!
```
php artisan serve  // Jalankan
Buka browser: localhost:8000
Login admin, tambah project!
```

## Slide 6: Folder Project
```
portofolio/
├── app/Models/     # Data (Project.php)
├── app/Controllers/ # Logika
├── resources/views/ # Halaman HTML
├── routes/         # Peta jalan
└── public/         # File masuk browser
```

## Slide 7: Penutup
- **Yang Saya Pelajari**: Bikin website lengkap dari nol.
- **Paling Susah**: Bikin admin responsive.
- **Makasih!** Ada pertanyaan?

---

**Tips Presentasi**:
- Baca pelan-pelan.
- Tunjukin demo live.
- Copy ke Google Slides kalau mau gambar lebih banyak.

File ini super gampang dipahami! 🎉
