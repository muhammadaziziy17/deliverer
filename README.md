# Deliverer - Laravel Yetkazib Berish (Delivery) Tizimi

Bu loyiha Laravel framework (v10.x) da yozilgan bo'lib, do'konlar va mahsulotlar o'rtasida yetkazib berish jarayonlarini o'z ichiga olgan boshqaruv tizimidir. Tizim yordamida har bir foydalanuvchi (user) o'ziga tegishli do'konlarni, mahsulotlarni va ularni do'konlarga yetkazib berish (delivery) jarayonlarini hisobga olib borishi mumkin.

## 🚀 Asosiy Imkoniyatlar (Features)

Loyihaning ichki funksiyalaridan kelib chiqqan holda asosiy imkoniyatlar:

- **🔐 Autentifikatsiya (Auth):**
  - Foydalanuvchilar ro'yxatdan o'tishi va tizimga kirishi.
  - Har bir foydalanuvchi faqat o'ziga tegishli (user_id bo'yicha bog'langan) ma'lumotlarni ko'rishi va boshqarishi.

- **🏪 Do'konlarni boshqarish (Markets):**
  - Yangi do'kon qo'shish (nomi va telefon raqami bilan).
  - Do'kon nomlari va raqamlari takrorlanmasligi uchun avtomatik tekshiruv (AJAX orqali).
  - Do'konlar ro'yxatini ko'rish va tizimdan o'chirish.

- **📦 Mahsulotlarni boshqarish (Products):**
  - Yangi mahsulotlarni qo'shish (nomi, narxi, turi).
  - Mahsulot nomlarini bazada bor-yo'qligini tekshirish.
  - Mahsulot ma'lumotlarini (narxi va turini) tahrirlash (Update).
  - Mahsulotni o'chirish va ro'yxatini ko'rish.

- **🚚 Yetkazib berish (Deliveries):**
  - Mavjud mahsulotlarni ma'lum bir do'konga yetkazib berish bo'yicha ma'lumotlarni qayd etish.
  - Yetkazmalarni hisobga olish.

## 🛠 Texnologiyalar (Tech Stack)

- **Backend:** PHP 8.4+, Laravel 10.x
- **Frontend:** Blade, HTML/CSS, JavaScript/AJAX (jQuery/Vanilla), Bootstrap
- **Ma'lumotlar bazasi:** MySQL / PostgreSQL (yoki SQLite local muhit uchun)

## ⚙️ O'rnatish (Installation)

Loyihani o'z kompyuteringizda ishga tushirish uchun quyidagi qadamlarni bajaring:

1. **Repozitoriyni yuklab oling:**
   `ash
   git clone https://github.com/muhammadaziziy17/deliverer.git
   cd deliverer
   `

2. **Kutubxonalarni o'rnating:**
   `ash
   composer install
   npm install
   npm run build
   `

3. **.env faylini sozlang:**
   .env.example faylini nusxalab .env nomli fayl yarating:
   `ash
   cp .env.example .env
   `
   So'ngra .env fayli ichida ma'lumotlar bazasi (DB) ulanishlarini o'zingizning DB sozlamalaringizga moslashtiring:
   `env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sizning_databaseingiz
   DB_USERNAME=username 
   DB_PASSWORD=password
   `

4. **Ilova kalitini (App Key) generatsiya qiling:**
   `ash
   php artisan key:generate
   `

5. **Migratsiya va Seederlarni ishga tushiring:**
   Bazada jadvallarni (markets, products, deliveries, users) yaratish uchun:
   `ash
   php artisan migrate
   `

6. **Loyihani ishga tushiring:**
   `ash
   php artisan serve
   `
   Loyiha quyidagi manzilda ishga tushadi: http://localhost:8000

## 📂 Loyiha Strukturasi (Asosiy qismlar)
- pp/Models/ — Model klasslari: User.php, Market.php, Product.php, Delivery.php
- pp/Http/Controllers/Deliverer.php — Loyihaning barcha asosiy mantiqlari shu yerda yozilgan.
- 
outes/web.php — Tizim sahifalari va AJAX post so'rovlari uchun marshrutlar yig'indisi.
- database/migrations/ — Baza tuzilmasi (Markets, Products, Deliveries jadvallari).

## 🤝 Hissa qo'shish (Contributing)
Pull requestlar qabul qilinadi. Katta o'zgarishlar uchun oldin nima o'zgartirmoqchi ekanligingiz haqida muhokama oching.

## 📄 Litsenziya
Bu loyiha ochiq manbali kodga ega (Open-source) va [MIT Litsenziyasi](https://opensource.org/licenses/MIT) asosida tarqatiladi.
