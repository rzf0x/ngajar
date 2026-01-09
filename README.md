# ✨ Todo List - Neo Brutalism Style

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Livewire-3.7-4E56A6?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 3.7">
  <img src="https://img.shields.io/badge/TailwindCSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
</p>

<p align="center">
  <strong>Modern Todo List Application dengan Real-time Updates & Smooth Neo-Brutalism Design</strong>
</p>

---

## 🎯 Tentang Project

**Todo List Neo Brutalism** adalah aplikasi manajemen tugas modern yang dibangun dengan **Laravel Livewire** tanpa menggunakan database. Semua data tersimpan di memory menggunakan public properties Livewire, membuat aplikasi ini super cepat dan reaktif!

Design terinspirasi dari **Neo-Brutalism** dengan sentuhan **smooth & modern** - kombinasi sempurna antara bold typography, vibrant colors, thick borders, dengan rounded corners dan soft shadows.

---

## ✨ Fitur Utama

### 🔥 Core Features
- ✅ **CRUD Operations** - Create, Read, Update, Delete todos
- ⚡ **Real-time Validation** - Validasi langsung saat mengetik
- 🔍 **Smart Filtering** - Filter berdasarkan status (Semua, Aktif, Selesai)
- 📊 **Stats Dashboard** - Statistik todo real-time
- 🎨 **Smooth Neo-Brutalism UI** - Design modern yang eye-catching

### 🎉 Special Features
- 🎊 **Custom Delete Modal** - Konfirmasi hapus dengan preview todo
- 💐 **Appreciation Modal** - Pesan apresiasi saat menyelesaikan todo
- 💬 **Random Motivational Quotes** - 5 kutipan motivasi berbeda
- ✓ **Custom Checkbox** - Checkbox dengan animasi smooth
- 🎭 **Character Counter** - Counter real-time untuk title & description

### 🎨 Design Highlights
- 🌈 **Smooth Color Palette** - Pastel gradients yang menenangkan
- 🔲 **Rounded Corners** - 12px border-radius untuk soft look
- 🌑 **Soft Shadows** - Box shadow dengan rgba untuk subtle depth
- ⚡ **Spring Animations** - Cubic-bezier bounce effects
- 📱 **Fully Responsive** - Mobile-first design

---

## 🛠️ Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| **Laravel** | 12.x | PHP Framework |
| **Livewire** | 3.7 | Full-stack reactive framework |
| **Tailwind CSS** | 3.x | Via CDN untuk utility-first CSS |
| **Space Grotesk** | - | Google Fonts typography |
| **PHP** | 8.2+ | Backend language |

---

## 📦 Instalasi

### Requirements
- PHP >= 8.2
- Composer
- Node.js & NPM (optional)

### Steps

1. **Clone repository**
```bash
git clone https://github.com/rzf0x/ngajar.git
cd ngajar
```

2. **Install dependencies**
```bash
composer install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Jalankan development server**
```bash
php artisan serve
```

5. **Akses aplikasi**
```
http://localhost:8000/todos
```

🎉 **Done!** Aplikasi siap digunakan!

---

## 🚀 Cara Penggunaan

### 1. Tambah Todo Baru
- Isi **Judul** (minimal 3 karakter)
- Isi **Deskripsi** (opsional)
- Klik tombol **"➕ Tambah Todo"**

### 2. Edit Todo
- Klik tombol **✏️** pada todo yang ingin diedit
- Form akan terisi otomatis
- Ubah data dan klik **"💾 Perbarui Todo"**

### 3. Selesaikan Todo
- Klik **checkbox** di samping todo
- **Appreciation modal** akan muncul dengan pesan selamat! 🎉
- Klik **"😊 Terima Kasih!"** untuk menutup modal

### 4. Filter Todo
- **📋 Semua** - Tampilkan semua todo
- **⚡ Aktif** - Hanya todo yang belum selesai
- **✅ Selesai** - Hanya todo yang sudah selesai

### 5. Hapus Todo
- Klik tombol **🗑️**
- **Custom modal** akan muncul dengan preview todo
- Klik **"Ya, Hapus!"** untuk konfirmasi atau **"Batal"** untuk membatalkan

---

## 📁 Struktur Project

```
ngajar/
├── app/
│   ├── Livewire/
│   │   └── TodoList.php          # Component utama Todo List
│   └── Models/
│       └── Todo.php              # Model (tidak digunakan, tanpa DB)
├── resources/
│   └── views/
│       ├── components/
│       │   └── layouts/
│       │       └── app.blade.php # Layout dengan Neo-brutalism CSS
│       └── livewire/
│           └── todo-list.blade.php # View Todo List
├── routes/
│   └── web.php                   # Route definitions
└── .env                          # Environment config (SESSION_DRIVER=file)
```

---

## 🎨 Design System

### Color Palette
```css
Background:     from-blue-50 via-indigo-50 to-purple-50
Form:           from-amber-200 to-yellow-300
Primary Button: from-pink-400 to-rose-400
Edit Button:    from-sky-400 to-blue-500
Delete Button:  from-rose-400 to-red-500
Success Modal:  from-emerald-100 via-green-100 to-teal-100
Borders:        rgba(0, 0, 0, 0.75)
```

### Typography
- **Font Family**: Space Grotesk
- **Weights**: 400, 500, 700, 900
- **Headings**: Font-black (900) + UPPERCASE

### Spacing & Borders
- **Border Radius**: 12px (`.smooth-rounded`)
- **Border Width**: 3px (`.smooth-border`)
- **Box Shadow**: 6px 6px 0px rgba(0, 0, 0, 0.8)

---

## 💡 Fitur Teknis

### In-Memory Storage
Todo disimpan di **Livewire public properties**, bukan database:
```php
public $todos = [];
```

### Real-time Validation
Menggunakan `wire:model.blur` dengan custom validation rules:
```php
protected function rules()
{
    return [
        'title' => 'required|min:3|max:255',
        'description' => 'nullable|max:500',
    ];
}
```

### Modal System
Dua jenis modal custom:
1. **Delete Confirmation Modal** - Dengan preview todo
2. **Appreciation Modal** - Dengan random motivational quotes

### Animations
```css
/* Spring-like bounce effect */
transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);

/* Modal fade in + slide in */
@keyframes modalSlideIn {
    from { transform: translate(-50%, -60%); opacity: 0; }
    to { transform: translate(-50%, -50%); opacity: 1; }
}
```

---

## ⚠️ Catatan Penting

### Data Persistence
- ⚠️ **Data TIDAK persisten** - Data akan hilang saat refresh halaman
- Data tersimpan di memory Livewire component
- Cocok untuk demo & prototype

### Untuk Production
Jika ingin data persisten, Anda bisa:
1. **Gunakan database** - Uncomment migration & model
2. **Gunakan session storage** - Simpan di session
3. **Gunakan LocalStorage** - Via Alpine.js + Livewire

---

## 🎯 Browser Support

- ✅ Chrome (Latest)
- ✅ Firefox (Latest)
- ✅ Safari (Latest)
- ✅ Edge (Latest)
- ✅ Mobile browsers

---

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Author

**Made with ❤️ by Rizky**

- GitHub: [@rzf0x](https://github.com/rzf0x)
- Project: [ngajar](https://github.com/rzf0x/ngajar)

---

## 🙏 Acknowledgments

- **Laravel Team** - Amazing PHP framework
- **Livewire Team** - Reactive components made easy
- **Tailwind CSS** - Utility-first CSS framework
- **Space Grotesk Font** - Beautiful typography
- **Neo-Brutalism Design** - Bold & modern aesthetic

---

## 📸 Screenshots

> 🎨 **Coming soon!** Screenshots will be added here.

---

<p align="center">
  <strong>⭐ Star this repo if you find it useful!</strong>
</p>

<p align="center">
  Made with ❤️ using Laravel Livewire & Neo-Brutalism Design
</p>
