# DEVMP LAYOUT

**Modern Laravel Dashboard Layout**

DEVMP LAYOUT adalah template dashboard berbasis Laravel Blade yang dirancang untuk mempermudah pengembangan antarmuka aplikasi web.

Menggunakan pendekatan Blade Layout Inheritance, template ini memungkinkan developer menggunakan satu layout utama untuk berbagai halaman aplikasi melalui `@extends`, `@section`, dan `@yield`.

Dikembangkan oleh **DEVMP Solutions**, DEVMP LAYOUT mengutamakan desain modern, responsif, konsistensi tampilan, dan kemudahan integrasi ke dalam proyek Laravel yang sudah ada.

---

## ✨ Features

DEVMP LAYOUT menyediakan satu file utama `app.blade.php` dengan berbagai komponen antarmuka.

### 1. Layout & Navigation
- Responsive Dashboard Layout.
- Navbar dan Sidebar.
- Collapsible Sidebar.
- Multi-Level Sidebar Menu.
- Active Menu State berdasarkan Laravel Route.
- Custom Application Branding.
- Breadcrumb Navigation.
- Dynamic Page Title dan Subtitle.
- Custom Header Actions.

### 2. Appearance & Settings
- Light Mode.
- Dark Mode.
- System Theme (mengikuti preferensi perangkat).
- Theme Preference menggunakan Local Storage.
- Fullscreen Mode.
- Responsive Interface.

### 3. Navbar Components
- User Profile Dropdown.
- Notification Dropdown.
- Live Clock.
- Date and Mini Calendar.
- User Avatar dengan Inisial.
- Account Settings Modal.

### 4. UI Components & Utilities
- Loading Overlay.
- Bootstrap Toast Notification.
- Laravel Validation Error Alert.
- SweetAlert2 Confirmation.
- Delete Confirmation melalui `.form-delete`.
- Prevent Double Form Submission.
- Back to Top Button.
- Custom CSS dan JavaScript Section.

### 5. Blade Integration
- Laravel Blade `@extends`.
- Blade `@section` dan `@yield`.
- `@stack('styles')` untuk CSS tambahan.
- `@stack('scripts')` untuk JavaScript tambahan.
- `@section('notifications')` untuk konten notifikasi.

---

## 🛠️ Tech Stack

| Technology | Version / Usage |
|---|---|
| Laravel Blade | Template Engine |
| PHP | 8.2+ |
| Bootstrap | 5.3.3 |
| AdminLTE | Dashboard Layout Framework |
| Bootstrap Icons | 1.11.3 |
| SweetAlert2 | 11 |
| jQuery | 3.6.0 |
| OverlayScrollbars | 2.10.1 |
| Font Inter | 5.0.18 |
| JavaScript | Frontend Interactivity |
| CSS3 | Custom Styling |

---

## 📋 Requirements

Sebelum menggunakan DEVMP LAYOUT, pastikan sudah memiliki:

- PHP 8.2 atau lebih baru.
- Laravel 11 atau Laravel 12.
- Composer 2.x.
- Web browser modern.
- Git (opsional).

**Recommended Development Environment:**
- Windows 10/11.
- Laragon.
- Visual Studio Code.

> DEVMP LAYOUT merupakan template tampilan. Kamu tidak perlu membuat database baru atau menjalankan migration khusus hanya untuk memasang layout ini.

---

## 🚀 Installation Guide

DEVMP LAYOUT dapat diintegrasikan ke dalam proyek Laravel yang sudah ada.

### 1. Clone Repository

Clone repository DEVMP LAYOUT:

```bash
git clone https://github.com/devialdimp/devmp-layout.git
```

Masuk ke direktori repository:

```bash
cd devmp-layout
```

### 2. Copy Layout File

Salin file `app.blade.php` ke dalam direktori views proyek Laravel yang ingin menggunakan template.

Lokasi tujuan:

```text
resources/views/layouts/app.blade.php
```

Jika folder `layouts` belum tersedia, buat folder tersebut terlebih dahulu.

### 3. Copy Public Assets

Salin folder `devmp` dari repository ke direktori `public` pada proyek Laravel.

Struktur yang diharapkan:

```text
your-laravel-project/
│
├── public/
│   └── devmp/
│       └── dist/
│           ├── assets/
│           │   └── img/
│           │       └── DEVMPLogo(or-your-logo).png
│           │
│           ├── css/
│           │   └── devmp.css
│           │
│           └── js/
│               └── devmp.js
│
└── resources/
    └── views/
        └── layouts/
            └── app.blade.php
```

**Important:** Pastikan seluruh file CSS, JavaScript, dan gambar dari folder `devmp` ikut disalin agar tampilan dapat berjalan dengan benar.

### 4. Create a Blade View

Buat halaman baru di:

```text
resources/views/dashboard.blade.php
```

Kemudian gunakan DEVMP LAYOUT melalui `@extends`.

```blade
@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('page-subtitle', 'Selamat datang di aplikasi Anda.')

@section('content')

    <div class="card">
        <div class="card-header">
            Dashboard
        </div>

        <div class="card-body">
            <h5>Welcome to DEVMP LAYOUT!</h5>
            <p class="mb-0">
                Mulai kembangkan aplikasi Anda menggunakan layout ini.
            </p>
        </div>
    </div>

@endsection
```

### 5. Configure Route

Buka file `routes/web.php` dan tambahkan route:

```php
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
```

### 6. Run Application

Jalankan Laravel development server:

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000/dashboard
```

DEVMP LAYOUT sekarang sudah dapat digunakan pada proyek Laravel kamu.

---

## 📖 How to Use

Berikut dokumentasi penggunaan Blade Layout Inheritance yang tersedia pada DEVMP LAYOUT.

### 1. Basic Layout Inheritance

Setiap halaman yang menggunakan DEVMP LAYOUT harus memanggil layout utama menggunakan:

```blade
@extends('layouts.app')
```

Dengan demikian, halaman tersebut akan menggunakan struktur navbar, sidebar, footer, dan komponen lainnya dari `app.blade.php`.

### 2. Available Blade Sections

DEVMP LAYOUT menyediakan beberapa section yang dapat diisi sesuai kebutuhan halaman.

| Section | Description |
|---|---|
| `title` | Mengatur judul browser tab |
| `page-title` | Mengatur judul halaman |
| `page-subtitle` | Mengatur deskripsi halaman |
| `breadcrumb` | Mengatur navigasi breadcrumb |
| `header-actions` | Menambahkan tombol atau aksi pada header |
| `content` | Konten utama halaman |
| `notifications` | Mengganti konten notifikasi bawaan |

Contoh penggunaan:

```blade
@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('page-title', 'Data Pengguna')

@section('page-subtitle', 'Kelola informasi pengguna aplikasi.')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Pengguna</li>
@endsection

@section('header-actions')
    <a href="#" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Pengguna
    </a>
@endsection

@section('content')

    <div class="card">
        <div class="card-body">
            Konten halaman Data Pengguna.
        </div>
    </div>

@endsection
```

### 3. Custom Notifications

Gunakan `@section('notifications')` untuk mengganti notifikasi bawaan dengan konten milik aplikasi.

```blade
@section('notifications')

    <a href="#" class="notif-item">
        <div class="notif-icon bg-success bg-opacity-10 text-success">
            <i class="bi bi-check-circle"></i>
        </div>

        <div>
            <div class="fw-semibold small">Berhasil</div>
            <div class="text-body-secondary small">
                Data berhasil disimpan.
            </div>
        </div>
    </a>

@endsection
```

Jika section tidak diberikan, layout akan menampilkan notifikasi bawaan.

### 4. Additional CSS

Gunakan `@push('styles')` untuk menambahkan CSS khusus pada halaman tertentu.

```blade
@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .custom-card {
            padding: 20px;
            border-radius: 14px;
        }
    </style>
@endpush

@section('content')

    <div class="card custom-card">
        Konten halaman.
    </div>

@endsection
```

### 5. Additional JavaScript

Gunakan `@push('scripts')` untuk menambahkan JavaScript khusus pada halaman tertentu.

```blade
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <button type="button" id="btnExample" class="btn btn-primary">
        Klik Saya
    </button>

@endsection

@push('scripts')
    <script>
        document.getElementById('btnExample').addEventListener('click', function () {
            Swal.fire({
                title: 'Hello!',
                text: 'DEVMP LAYOUT berhasil digunakan.',
                icon: 'success'
            });
        });
    </script>
@endpush
```

### 6. Delete Confirmation

DEVMP LAYOUT menyediakan konfirmasi penghapusan menggunakan SweetAlert2.

Gunakan class `.form-delete` pada form yang ingin diberikan konfirmasi.

```blade
<form action="#" method="POST"
    class="form-delete"
    data-name="Data Pengguna">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger">
        <i class="bi bi-trash"></i>
        Hapus
    </button>

</form>
```

Kamu juga dapat menyesuaikan judul dan pesan konfirmasi:

```blade
<form action="#" method="POST"
    class="form-delete"
    data-title="Hapus Pengguna?"
    data-text="Data ini akan dihapus secara permanen."
    data-name="John Doe">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger">
        Hapus
    </button>

</form>
```

### 7. Toast Notification

Layout sudah mendukung session flash `success` dan `error`.

Kirim pesan dari controller:

```php
return redirect()
    ->back()
    ->with('success', 'Data berhasil disimpan.');
```

Untuk pesan error:

```php
return redirect()
    ->back()
    ->with('error', 'Terjadi kesalahan.');
```

Toast akan ditampilkan secara otomatis ketika halaman dimuat.

---

## 🎨 Customization

Beberapa bagian layout dapat disesuaikan dengan identitas aplikasi.

### Application Name

Buka `app.blade.php`, cari:

```html
<span class="brand-text">NAMA APLIKASI</span>
```

Ganti dengan nama aplikasi:

```html
<span class="brand-text">MY APPLICATION</span>
```

Sesuaikan juga nama aplikasi pada footer.

### Application Logo

Ganti file logo:

```text
public/devmp/dist/assets/img/DEVMPLogo.png
```

Pastikan nama file tetap `DEVMPLogo.png` atau sesuaikan path pada `app.blade.php`.

### Sidebar Menu

Sidebar dapat disesuaikan dengan kebutuhan aplikasi.

Contoh menu sederhana:

```blade
<li class="nav-header">MASTER DATA</li>

<li class="nav-item">
    <a href="{{ route('dashboard') }}"
        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <i class="nav-icon bi bi-speedometer2"></i>
        <p>Dashboard</p>

    </a>
</li>
```

Untuk menu bertingkat, gunakan struktur `.nav-treeview` yang sudah tersedia pada layout.

### Version Information

Versi layout dapat diubah melalui bagian sidebar dan modal pada `app.blade.php`.

Saat ini versi yang digunakan adalah:

```text
1.6.5
```

---

## 📁 Project Structure

Struktur integrasi DEVMP LAYOUT pada proyek Laravel:

```text
your-laravel-project/
│
├── public/
│   └── devmp/
│       └── dist/
│           ├── assets/
│           │   └── img/
│           ├── css/
│           │   └── devmp.css
│           └── js/
│               └── devmp.js
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       │
│       ├── dashboard.blade.php
│       ├── users/
│       │   └── index.blade.php
│       └── settings/
│           └── index.blade.php
│
└── routes/
    └── web.php
```

---

## ⚠️ Important Notes

- DEVMP LAYOUT merupakan template antarmuka, bukan aplikasi Laravel lengkap.
- Tidak menyediakan sistem autentikasi, CRUD, controller, model, maupun database.
- Form profil, ubah kata sandi, dan logout pada template masih memerlukan integrasi route dan controller dari aplikasi pengguna.
- Sesuaikan konfigurasi user dan authentication guard pada `app.blade.php` dengan sistem autentikasi aplikasi.
- Pastikan direktori `public/devmp/dist` disalin secara lengkap.
- Beberapa library frontend dimuat melalui CDN sehingga membutuhkan koneksi internet.
- Gunakan `@extends('layouts.app')` untuk mengimplementasikan layout pada halaman Blade.

---

## 📌 Development Information

| Information | Details |
|---|---|
| Project Name | DEVMP LAYOUT |
| Developer | DEVMP Solutions |
| Framework | Laravel Blade |
| Compatible Framework | Laravel 11 / 12 |
| PHP Requirement | 8.2+ |
| Project Type | Dashboard Layout Template |
| Current Version | 1.6.5 |

---

## 👨‍💻 Developer

**DEVMP Solutions**

Full-Stack Web Development & IT Solutions.

GitHub: [@devialdimp](https://github.com/devialdimp)

---

## 📄 License

Please refer to the repository's license file for information regarding usage, modification, and distribution.

---

<p align="center">
    <strong>DEVMP LAYOUT</strong><br>
    Modern Laravel Dashboard Admin Layout<br><br>
    Developed with ❤️ by <strong>DEVMP Solutions</strong>
</p>
