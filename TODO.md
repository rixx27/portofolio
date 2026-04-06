# TODO: Aktifkan Edit Data Lengkap via Dashboard Portfolio

Status: Mulai

**Step 1: Update HomeController pass semua data**
- Edit app/Http/Controllers/Frontend/HomeController.php
- Tambah $educations = Education::ordered()->get();
- Tambah $contactLinks = ContactLink::where('is_active', true)->get();

**Step 2: Update routes/web.php pakai controller**
- Ganti closure '/' dengan Route::get('/', [App\\Http\\Controllers\\Frontend\\HomeController::class, 'index'])->name('home');

**Step 3: Clear cache**
- php artisan route:clear config:clear

**Step 4: Test**
- Login admin, edit data
- Cek frontend / 

✓ Step selesai akan dicross

