# Indonesia Travel Guide

Sebuah website travel guide untuk menjelajahi keindahan Indonesia dengan fitur lengkap untuk wisatawan dan admin.

## 🌟 Fitur Utama

### Frontend (User)
- **Homepage** dengan hero section dan booking form


### Backend (Admin)

## 🛠️ Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Icons**: Font Awesome 6
- **Images**: Unsplash API

## 📁 Struktur Folder

```

```

## 🚀 Instalasi

1. **Clone atau download project**
   ```bash
   git clone [repository-url]
   cd guide-tour-indonesia
   ```

2. **Setup Web Server**
   - Pastikan XAMPP/WAMP/LAMP sudah terinstall
   - Copy folder ke `htdocs` (XAMPP) atau `www` (WAMP)

3. **Database Setup**
   - Buat database baru di phpMyAdmin
   - Import file SQL (jika ada)
   - Update konfigurasi di `config/connection.php`

4. **Konfigurasi**
   - Edit `config/config.php` sesuai kebutuhan
   - Sesuaikan URL dan path

5. **Akses Website**
   - Frontend: `http://localhost/guide-tour-indonesia/`
   - Admin: `http://localhost/guide-tour-indonesia/admin/`

## 📱 Responsive Design

Website ini fully responsive dan telah dioptimasi untuk:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## 🎨 Komponen UI

### Header & Navigation
- Fixed navbar dengan menu utama
- Search modal
- Mobile-friendly hamburger menu

### Hero Section
- Background image dengan overlay
- Call-to-action text
- Featured destinations badge

### Booking Form
- Interactive tabs (Stays, Flights, Car, etc.)
- Form validation
- Date picker dengan validasi

### Content Cards
- Hover effects
- Category badges
- Responsive grid layout

### Footer
- Multi-column layout
- Social media links
- Back to top button

## 🔧 Customization

### Mengubah Warna Tema
Edit variabel CSS di `view/styles/main.css`:
```css
:root {
    --primary-color: #dc3545;
    --secondary-color: #6c757d;
    --success-color: #28a745;
}
```

### Menambah Menu Navigasi
Edit array `$main_menu` di `config/config.php`:
```php
$main_menu['new-page'] = [
    'title' => 'New Page',
    'url' => SITE_URL . 'view/new-page.php',
    'icon' => 'fas fa-star'
];
```

### Mengubah Destinasi Populer
Edit array `$popular_destinations` di `config/config.php`

## 📊 Fitur JavaScript

- **Booking Tabs**: Interactive tab switching
- **Form Validation**: Real-time validation
- **Smooth Scrolling**: Anchor link scrolling
- **Back to Top**: Auto-show/hide button
- **Search Modal**: Modal search functionality
- **Notifications**: Toast notifications
- **Loading States**: Button loading animations

## 🔒 Keamanan

- Input sanitization
- SQL injection protection
- XSS protection
- Session management
- File upload validation

## 📈 Performance

- Optimized images
- Minified CSS/JS (production)
- Lazy loading images
- Efficient database queries
- Caching headers

## 🐛 Troubleshooting

### Error "Connection failed"
- Periksa konfigurasi database di `config/connection.php`
- Pastikan MySQL service berjalan

### CSS/JS tidak load
- Periksa path file di header
- Pastikan file exists
- Clear browser cache

### Upload tidak berfungsi
- Periksa permission folder `uploads/`
- Pastikan folder `uploads/foto/` dan `uploads/video/` ada
- Sesuaikan `MAX_FILE_SIZE` di config

## 📞 Support

Untuk bantuan dan pertanyaan:
- Email: support@indonesiatravelguide.com
- Documentation: [Link to docs]
- Issues: [Link to issues]

## 📄 License

This project is licensed under the MIT License.

---

**Indonesia Travel Guide** - Discover the beauty of Indonesia 🇮🇩