# Materi Presentasi Portofolio: Cara Kerja Web, Alur Coding, dan Tahap Pengerjaan

## Slide 1: Pengenalan
- **Judul**: Portofolio Website Saya
- **Tech Stack**: Laravel 11, Tailwind CSS, Vite, MySQL
- **Fitur**: Admin Panel (CRUD Profile, Projects, Skills, Education, Contact), Frontend Portfolio
- **Tujuan Presentasi**: Menjelaskan cara kerja web, alur coding, dan proses pengembangan

## Slide 2: Cara Kerja Web (Client-Server Architecture)
```
Browser (Client)          Server (Laravel)          Database (MySQL)
    |                           |                           |
    |--- HTTP Request --------> |                           |
    |                           |--- Query Data ----------> |
    |                           |<-- Results -------------- |
    |<-- HTML/CSS/JS ---------- |                           |
    |                           |                           |
    |--- Assets (CSS/JS) -----> | (Vite dev server)        |
```
- **HTTP Request**: User akses `localhost:8000` → Request ke `public/index.php`
- **Routing**: `routes/web.php` tentukan controller mana yang handle
- **Processing**: Controller ambil data dari Model/Database
- **Response**: View render HTML + Tailwind CSS + JS
- **Assets**: Vite compile Tailwind/JS on-the-fly

## Slide 3: Alur Coding Laravel (MVC Pattern)
```
Request → routes/web.php → Controller → Model → Database
                                    ↑
                              Eloquent ORM
                                    ↓
View (Blade) → Render HTML → Response ke Browser
```
- **Model**: `app/Models/` (Profile, Project, Skill, etc.) → Eloquent ORM
- **View**: `resources/views/` (admin/frontend layouts, CRUD forms)
- **Controller**: `app/Http/Controllers/` (Admin/ProjectController.php, etc.)
- **Routes**: 
  
```php
  Route::middleware('auth')->prefix('admin')->group(function () {
      Route::resource('projects', ProjectController::class);
  });
  
```
- **Blade Components**: Reusable UI (nav-link, modal, buttons)

## Slide 4: Tahap Pengerjaan Proyek (Development Stages)
### 1. **Perencanaan (Planning)**
   - Tentukan fitur: Portfolio showcase + Admin CMS
   - Database design: Users, Profiles, Projects, Skills, Educations, ContactLinks
   - Wireframe: Frontend home/about/projects, Admin dashboard/CRUD

### 2. **Setup Environment**
   
```
   composer create-project laravel/laravel portofolio
   cd portofolio
   php artisan migrate
   npm install && npm run dev
   php artisan serve
   
```

### 3. **Database & Models (Backend Foundation)**
   
```
   php artisan make:model Project -mcr
   // Migration: create_projects_table.php
   // Model: Project.php (fillable, casts)
   // Controller: ProjectController.php (index, create, store, etc.)
   
```

### 4. **Admin Panel Development**
   - Auth: Laravel Breeze/Built-in
   - Layouts: `admin/layouts/app.blade.php`, sidebar/navbar
   - CRUD: Index/Create/Edit forms untuk setiap model
   - Validation: Form Requests (LoginRequest.php)

### 5. **Frontend Development**
   - HomeController: `resources/views/frontend/layouts/home.blade.php`
   - Responsive: Tailwind CSS classes
   - Components: Reusable Blade components

### 6. **Styling & Assets**
   - Tailwind: `tailwind.config.js`, `resources/css/app.css`
   - Vite: `vite.config.js`, `npm run dev/build`
   - Images: `storage/app/public/image/`

### 7. **Testing & Deployment**
   - Local: `php artisan serve`
   - XAMPP: `c:/xampp/htdocs/portofolio`
   - Production: Forge/Vapor, `php artisan optimize`

## Slide 5: Demo Live
```
php artisan serve
# Buka localhost:8000 → Frontend Portfolio
# Login admin → CRUD Projects/Skills/etc.
```

## Slide 6: Struktur Folder Project
```
portofolio/
├── app/Http/Controllers/Admin/     # CRUD Controllers
├── app/Models/                     # Eloquent Models
├── database/migrations/            # Schema
├── resources/views/admin/          # Admin Views
├── resources/views/frontend/       # Public Views
├── routes/web.php                  # Routes
├── tailwind.config.js              # Styling
└── vite.config.js                 # Build
```

## Slide 7: Kesimpulan & Q&A
- **Achievements**: Full CRUD Admin Panel, Responsive Design, Clean Code
- **Learnings**: Laravel MVC, Blade Templating, Tailwind, Eloquent
- **Next Steps**: API endpoints, Deployment ke VPS, Unit Tests
- **Terima Kasih!** Pertanyaan?

---

**Cara Penggunaan:**
1. Copy ke PowerPoint/Google Slides atau gunakan sebagai Markdown
2. Demo: Jalankan `php artisan serve` dan buka localhost:8000
3. Customize sesuai kebutuhan!

**File ini siap dipresentasikan!**
