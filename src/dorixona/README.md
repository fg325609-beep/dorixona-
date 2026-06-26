# 💊 Dorixona Boshqaruv Tizimi

Dorixona ombori uchun PHP + MySQL asosida yozilgan boshqaruv tizimi. Preparatlarni qo'shish, tahrirlash, o'chirish, kategoriya/ta'minotchi bo'yicha biriktirish, zaxira va yaroqlilik muddatini kuzatish imkonini beradi.

## ✨ Imkoniyatlar

- **Preparatlarni boshqarish** - Qo'shish, tahrirlash, o'chirish (to'liq CRUD)
- **Kategoriya va ta'minotchi** - Bog'lash va filterlash
- **Qidiruv va filtrlar** - Server so'rovisiz, tezkor qidiruv
- **Avtomatik ogohlantirishlar** - Kam qolgan zaxira va muddati tugayotgan preparatlar
- **Statistika** - Ombor bo'yicha tezkor hisobotlar
- **Xavfsizlik** - CSRF, SQL in'eksiya, XSS himoyasi
- **Responsive dizayn** - Mobil qurilmalar uchun moslashuvchan

## 🛠 Texnologiyalar

- **Backend**: PHP 7.4+
- **Ma'lumotlar bazasi**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Xavfsizlik**: PDO prepared statements, CSRF himoyasi, XSS himoyasi

## 📋 Talablar

- PHP 7.4 yoki undan yuqori
- MySQL 5.7 yoki undan yuqori / MariaDB 10.2+
- Apache web server (mod_rewrite yoqilgan)
- PDO MySQL kengaytmasi

## 🚀 O'rnatish

### 1. Fayllarni yuklash

Loyiha fayllarini web serveringizning public papkasiga yuklang (masalan, `htdocs` yoki `www`).

```
htdocs/
└── dorixona/
    ├── index.php
    ├── add_form.php
    ├── add.php
    ├── edit.php
    ├── edit_save.php
    ├── delete.php
    ├── config.php
    ├── config.sample.php
    ├── db.sql
    ├── .htaccess
    ├── includes/
    │   ├── functions.php
    │   ├── header.php
    │   └── footer.php
    └── assets/
        ├── css/
        │   └── style.css
        └── js/
            └── app.js
```

### 2. Ma'lumotlar bazasini yaratish

MySQL/MariaDB bazasini yarating va `db.sql` faylidagi sxemani import qiling:

```bash
# MySQL orqali
mysql -u root -p < db.sql

# Yoki phpMyAdmin orqali
# 1. phpMyAdmin ni oching
# 2. "Import" bo'limiga o'ting
# 3. db.sql faylni tanlang va import qiling
```

### 3. Konfiguratsiya

`config.sample.php` faylidan nusxa olib `config.php` ni yarating:

```bash
cp config.sample.php config.php
```

`config.php` faylidagi ma'lumotlarni o'zingizning serveringizga moslab tahrirlang:

```php
<?php
// Ma'lumotlar bazasi sozlamalari
define('DB_HOST', 'localhost');      // MySQL server manzili
define('DB_NAME', 'dorixona');       // Baza nomi
define('DB_USER', 'root');           // Foydalanuvchi nomi
define('DB_PASS', '');               // Parol

// Sayt sozlamalari
define('SITE_NAME', 'Dorixona Boshqaruv Tizimi');
define('SITE_URL', 'http://localhost/dorixona');

// Xavfsizlik sozlamalari
define('CSRF_TOKEN_LIFETIME', 3600); // 1 soat
define('LOW_STOCK_THRESHOLD', 10);   // Kam qolgan zaxira chegarasi
define('EXPIRY_WARNING_DAYS', 30);   // Muddati yaqinlashgan ogohlantirish (kun)
```

### 4. Ruxsatlarni o'rnatish

Ba'zi serverlarda fayllarga yozish ruxsatini berish kerak:

```bash
# Linux/Mac
chmod 755 dorixona/
chmod 644 dorixona/*.php
chmod 644 dorixona/includes/*.php
chmod 644 dorixona/assets/css/*.css
chmod 644 dorixona/assets/js/*.js
```

### 5. Tizimni ishga tushirish

Brauzerda quyidagi manzilni oching:

```
http://localhost/dorixona/
```

## 📁 Fayl tuzilishi

```
dorixona/
├── index.php              # Bosh sahifa - ro'yxat, qidiruv, statistika
├── add_form.php           # Yangi preparat qo'shish sahifasi (forma)
├── add.php                # Yangi preparat qo'shish (process)
├── edit.php               # Tahrirlash sahifasi (forma)
├── edit_save.php          # Tahrirlashni saqlash (process)
├── delete.php             # O'chirish (faqat POST)
├── config.php             # Bazaga ulanish (maxfiy fayl)
├── config.sample.php      # Konfiguratsiya namunasi
├── db.sql                 # Baza sxemasi va demo ma'lumotlar
├── .htaccess              # Sezgir fayllarni himoyalash
├── includes/
│   ├── functions.php      # Yordamchi funksiyalar (CSRF, formatlash, validatsiya)
│   ├── header.php         # Umumiy sahifa boshlamasi va navigatsiya
│   └── footer.php         # Umumiy sahifa oxiri
└── assets/
    ├── css/
    │   └── style.css      # Dizayn
    └── js/
        └── app.js         # Qidiruv/filtr va o'chirishni tasdiqlash
```

## 📖 Foydalanish

### Bosh sahifa

Bosh sahifada quyidagilar mavjud:

1. **Statistika bloklari** (yuqori qism):
   - Jami nomlanish
   - Ombor qiymati (so'mda)
   - Kam qolgan dorilar (10 donadan kam)
   - Muddati yaqinlashgan dorilar (30 kun ichida)

2. **Qidiruv va filtrlar**:
   - Preparat nomi yoki tavsifi bo'yicha qidiruv
   - Kategoriya bo'yicha filtr
   - Holat bo'yicha filtr (kam qolgan, muddati yaqin, muddati o'tgan)

3. **Preparatlar ro'yxati**:
   - Kartochkalar shaklida ko'rsatish
   - Har bir kartada: nomi, kategoriyasi, ta'minotchisi, narxi, miqdori, muddati
   - Tahrirlash va o'chirish tugmalari

### Yangi preparat qo'shish

1. Bosh sahifadagi **"+ Yangi preparat"** tugmasini bosing
2. Formani to'ldiring:
   - Preparat nomi (majburiy)
   - Kategoriya (ixtiyoriy)
   - Ta'minotchi (ixtiyoriy)
   - Narxi (majburiy)
   - Miqdori (majburiy)
   - O'lchov birligi (dona, tabletka, kapsula va h.k.)
   - Yaroqlilik muddati (majburiy)
   - Tavsif (ixtiyoriy)
3. **"Qo'shish"** tugmasini bosing

### Preparatni tahrirlash

1. Kerakli preparat kartasidagi **"Tahrirlash"** tugmasini bosing
2. Ma'lumotlarni yangilang
3. **"Saqlash"** tugmasini bosing

### Preparatni o'chirish

1. Kerakli preparat kartasidagi **"O'chirish"** tugmasini bosing
2. Tasdiqlash xabarini **"OK"** tugmasini bosing
3. Preparat ro'yxatdan o'chiriladi

## 🔒 Xavfsizlik

Tizim quyidagi xavfsizlik choralarini o'z ichiga oladi:

- **CSRF himoyasi** - Barcha forma yuborishlari
- **SQL in'eksiyadan himoya** - PDO prepared statements
- **XSS'dan himoya** - Barcha foydalanuvchi ma'lumotlari `htmlspecialchars` orqali
- **O'chirish himoyasi** - Faqat POST so'rov orqali (GET linklardan himoya)
- **Xavfsizlik headerlari** - X-Content-Type-Options, X-Frame-Options, X-XSS-Protection
- **Maxfiy fayllarni himoyalash** - .htaccess orqali

## 🎨 UI xususiyatlari

- **Responsive dizayn** - Mobil, planshet va desktop uchun moslashuvchan
- **Animatsiyalar** - Silliq o'tishlar va hover effektlari
- **Ogohlantirish belgilari**:
  - 🟡 Sariq - Kam qolgan yoki muddati yaqinlashgan
  - 🔴 Qizil - Muddati o'tgan
- **Paginatsiya** - Ko'p ma'lumotlar bo'lganda sahifalash
- **Avtomatik xabar yashirish** - 5 sekunddan keyin ogohlantirishlar yashiriladi

## 🗄 Kategoriyalar va Ta'minotchilarni boshqarish

Hozircha yangi kategoriya yoki ta'minotchi qo'shish uchun phpMyAdmin orqali to'g'ridan-to'g'ri jadvallarga yozish kerak:

```sql
-- Yangi kategoriya qo'shish
INSERT INTO categories (name, description) 
VALUES ('Kategoriya nomi', 'Tavsif');

-- Yangi ta'minotchi qo'shish
INSERT INTO suppliers (name, contact_person, phone, email, address) 
VALUES ('Firma nomi', 'Aloqa shaxsi', '+998901234567', 'email@example.com', 'Manzil');
```

## 🔧 Sozlash

### Kam qolgan zaxira chegarasini o'zgartirish

`config.php` faylida:

```php
define('LOW_STOCK_THRESHOLD', 10); // O'zingiz kerakli qiymatni kiriting
```

### Muddati ogohlantirish muddatini o'zgartirish

`config.php` faylida:

```php
define('EXPIRY_WARNING_DAYS', 30); // O'zingiz kerakli kunlar sonini kiriting
```

## 🚧 Kelajakda qo'shilishi mumkin bo'lgan imkoniyatlar

- [ ] Kategoriya va ta'minotchilarni boshqarish uchun alohida sahifalar
- [ ] Foydalanuvchi login/parol bilan kirish tizimi
- [ ] Excel/CSV formatida eksport
- [ ] Sotuvlar va kassa hisobini yuritish moduli
- [ ] Hisobotlar va analitika
- [ ] Barcode qo'llab-quvvatlash
- [ ] Bildirishnomalar tizimi (email/SMS)
- [ ] Tarix va audit log
- [ ] Ko'p filialli ombor boshqaruvi

## 📝 Litsenziya

Ushbu loyiha ochiq manbali va bepul tarqatilmoqda.

## 👨‍💻 Muallif

Dorixona Boshqaruv Tizimi - PHP + MySQL

## 📞 Qo'llab-quvvatlash

Agar muammo yuzaga kelsa yoki yangi imkoniyatlar taklif qilmoqchi bo'lsangiz, muammoni yoritib bering.

---

**Eslatma**: Bu tizim demo ma'lumotlar bilan birga keladi. Production muhitda ishlatishdan oldin baza ma'lumotlarini o'chirib, o'zingizning ma'lumotlaringizni kiriting.