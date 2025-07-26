# 🏥 Template Klinik & Booking Online

## 📋 Overview
Template ini menyediakan tampilan website klinik modern dengan sistem booking online menggunakan Tailwind CSS dan Livewire.

## 🎨 Fitur Template

### ✨ Homepage Features
- **Hero Section** dengan call-to-action yang menarik
- **Company Profile** dengan informasi klinik
- **Services Section** menampilkan layanan yang tersedia
- **Doctors Section** profil tim dokter
- **Booking Online** form pemesanan konsultasi
- **Contact Section** informasi kontak dan lokasi
- **Responsive Design** untuk semua device

### 🔧 Technical Features
- **Tailwind CSS 4.0** untuk styling modern
- **Livewire** untuk interaktivitas
- **Alpine.js** untuk JavaScript components
- **Font Awesome** untuk icons
- **Smooth scrolling** dan animations
- **Mobile-first responsive**
- **SEO optimized**

## 🚀 Installation & Setup

### 1. Files Created
```
resources/views/livewire/user/home/user-home-index.blade.php
resources/views/layout/user/app.blade.php
app/Livewire/User/Home/UserHomeIndex.php
routes/web.php (updated)
```

### 2. Routes Added
```php
// Public routes for homepage
Route::get('/', 'App\Livewire\User\Home\UserHomeIndex')->name('home');
Route::get('/home', 'App\Livewire\User\Home\UserHomeIndex')->name('user.home');
```

### 3. Required Assets
Buat folder dan file berikut di `public/img/`:
```
public/img/
├── clinic-hero.jpg
├── doctor1.jpg
├── doctor2.jpg
├── doctor3.jpg
├── doctor-placeholder.jpg
├── og-image.jpg
└── favicon.ico
```

### 4. Database Requirements
Template ini menggunakan model yang sudah ada:
- `Company` - Data klinik
- `User` - Data dokter
- `Poly` - Data poli
- `Transaction` - Data booking

## 🎯 Usage

### Accessing the Homepage
```
http://localhost/
http://localhost/home
```

### Customization

#### 1. Company Information
Update di `UserHomeIndex.php`:
```php
public function mount()
{
    $this->company = Company::with('companyDetail')->first();
}
```

#### 2. Services Data
Edit method `getServices()` di component:
```php
private function getServices()
{
    return [
        [
            'name' => 'Layanan Baru',
            'description' => 'Deskripsi layanan',
            'icon' => 'fas fa-icon',
            'price' => 100000
        ]
    ];
}
```

#### 3. Doctors Data
Edit method `getDoctors()` atau ambil dari database:
```php
$doctors = User::where('type_user', 'doctor')
    ->where('company_id', $this->company->id)
    ->get();
```

### 📱 Mobile Menu
Template sudah include mobile menu dengan:
- Hamburger button
- Slide-out navigation
- Touch-friendly interface
- Smooth animations

### 🎨 Color Customization
Edit di Tailwind classes:
```html
<!-- Primary colors -->
from-blue-600 to-green-600  <!-- Hero gradient -->
bg-blue-600                 <!-- Primary buttons -->
text-blue-600              <!-- Links -->

<!-- Change to your brand colors -->
from-purple-600 to-pink-600
bg-purple-600
text-purple-600
```

### 📊 Booking System

#### Form Validation
```php
protected $rules = [
    'booking_name' => 'required|string|max:255',
    'booking_phone' => 'required|string|max:20',
    'booking_email' => 'required|email|max:255',
    'booking_doctor' => 'required|exists:users,id',
    'booking_date' => 'required|date|after:today',
    'booking_time' => 'required',
    'booking_notes' => 'nullable|string|max:500',
];
```

#### Booking Process
1. User mengisi form booking
2. Data disimpan ke `transactions` table
3. Status: `pending_confirmation`
4. Notification dikirim ke user
5. Admin dapat confirm booking

### 🔔 Notifications
Template menggunakan notification system:
```javascript
// Success notification
showNotification('Booking berhasil!', 'success');

// Error notification
showNotification('Terjadi kesalahan!', 'error');
```

### 📍 Google Maps Integration
Untuk menambahkan Google Maps:
```html
<!-- Replace placeholder in contact section -->
<iframe
    src="https://www.google.com/maps/embed?pb=YOUR_EMBED_CODE"
    class="w-full h-80 rounded-lg">
</iframe>
```

## 🎨 Styling Guide

### Color Palette
- **Primary**: Blue (#2563eb)
- **Secondary**: Green (#16a34a)
- **Accent**: Purple (#7c3aed)
- **Warning**: Yellow (#eab308)
- **Error**: Red (#dc2626)

### Typography
- **Headers**: Font weight 700-900
- **Body**: Font weight 400-500
- **Small text**: Font weight 300-400

### Spacing
- **Sections**: py-16 (4rem padding)
- **Containers**: px-4 (1rem padding)
- **Components**: p-6 (1.5rem padding)

## 🔧 Advanced Features

### 1. Lazy Loading Images
```html
<img data-src="image.jpg" class="opacity-0 transition-opacity duration-300" alt="">
```

### 2. Scroll Animations
```html
<div class="animate-on-scroll">Content</div>
```

### 3. Background Patterns
```html
<div class="bg-pattern">Content with pattern</div>
```

### 4. Floating Action Buttons
- WhatsApp button (bottom right)
- Scroll to top button
- Emergency call button (optional)

## 📱 PWA Ready
Template sudah prepared untuk PWA:
- Service worker ready
- App manifest ready
- Offline capabilities ready

## 🚀 Performance

### Optimization Tips
1. **Optimize images**: WebP format, proper sizing
2. **Lazy loading**: Implemented for images
3. **Minify CSS/JS**: Use build tools
4. **CDN**: Use for static assets
5. **Caching**: Browser and server caching

### Lighthouse Scores Target
- **Performance**: 90+
- **Accessibility**: 95+
- **Best Practices**: 95+
- **SEO**: 90+

## 🛠️ Development

### Local Development
```bash
php artisan serve
npm run dev  # if using Vite
```

### Production Build
```bash
npm run build
php artisan optimize
```

## 📞 Support & Customization

### Common Customizations
1. **Branding**: Logo, colors, fonts
2. **Content**: Text, images, videos
3. **Features**: Additional sections, forms
4. **Integrations**: Payment, CRM, Analytics

### Browser Support
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

Template ini sudah production-ready dan dapat langsung digunakan untuk website klinik dengan sistem booking online yang modern dan user-friendly!
