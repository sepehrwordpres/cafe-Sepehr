# کافه سپهر | Cafe Sepehr

سیستم سفارش‌گیری هوشمند کافه با اسکن QR کد — بدون نیاز به نصب اپلیکیشن، بدون نیاز به ثبت‌نام مشتری.

مشتری روی میز، کد QR رو اسکن می‌کنه، منو رو می‌بینه، سفارش می‌ده — و سفارش مستقیم توی داشبورد ادمین کافه می‌شینه.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## پیش‌نمایش

| منوی مشتری | داشبورد ادمین |
|---|---|
| ![منوی مشتری](docs/screenshots/customer-menu.png) | ![داشبورد ادمین](docs/screenshots/admin-dashboard.png) |

| مدیریت محصولات | QR کد میز |
|---|---|
| ![مدیریت محصولات](docs/screenshots/admin-products.png) | ![QR میز](docs/screenshots/table-qr.png) |

## درباره پروژه

**کافه سپهر** یه اپلیکیشن وب ساخته‌شده با **Laravel 13** برای مدیریت سفارش‌های داخل کافه/رستورانه. به‌جای منوی کاغذی یا صف پیشخوان، هر میز یه QR کد اختصاصی داره؛ مشتری اسکن می‌کنه، منو رو بر اساس دسته‌بندی می‌بینه، سفارشش رو ثبت می‌کنه و کادر کافه بلافاصله از پنل مدیریت می‌بینتش.

پروژه یک **معماری داده‌ی مقیاس‌شده بر اساس رستوران (restaurant-scoped)** داره — موجودیت‌های اصلی مثل `users`، `categories`، `products`، `tables` و `orders` هرکدوم از طریق `restaurant_id` به یک رستوران مشخص مرتبط می‌شن.

## امکانات

**سمت مشتری**
- اسکن QR کد میز و مشاهده منو بدون نیاز به لاگین یا نصب اپ
- نمایش منو به‌تفکیک دسته‌بندی با تصویر، توضیحات و قیمت
- ثبت سفارش مستقیم از همون صفحه، با شناسایی خودکار میز

**پنل مدیریت (ادمین)**
- ورود امن با احراز هویت مبتنی بر Session
- داشبورد لحظه‌ای سفارش‌ها به‌همراه وضعیت (در انتظار / در حال آماده‌سازی / تکمیل‌شده / لغوشده)
- مدیریت کامل دسته‌بندی‌ها و محصولات منو (افزودن، ویرایش، حذف، آپلود تصویر)
- فعال/غیرفعال کردن سریع موجودی هر محصول
- مدیریت میزها و تولید/دانلود QR کد اختصاصی هر میز
- ایزوله‌سازی کامل داده هر کافه از کافه‌های دیگر

## پشته فناوری

| بخش | فناوری |
|---|---|
| بک‌اند | Laravel 13 (PHP 8.3+) |
| دیتابیس | SQLite (توسعه) / قابل ارتقا به MySQL |
| فرانت‌اند | Blade + Tailwind CSS 4 |
| ابزار بیلد | Vite |
| احراز هویت | Laravel Auth (Session-based) |

## ساختار داده

```
Restaurant (کافه)
 ├── User (ادمین‌ها)
 ├── Category (دسته‌بندی منو)
 │    └── Product (محصول)
 └── Table (میز)
      ├── TableSession
      └── Order
           └── OrderItem
```

موجودیت‌های اصلی مرتبط با کافه (مثل `categories`، `products`، `tables` و `orders`) از طریق ستون `restaurant_id` به یک رستوران مشخص scope می‌شن.

## نصب و راه‌اندازی

```bash
# نصب پکیج‌های PHP
composer install

# نصب پکیج‌های جاوااسکریپت
npm install

# ساخت فایل env و کلید اپلیکیشن
cp .env.example .env
php artisan key:generate

# اجرای migration ها
php artisan migrate

# (اختیاری) اجرای seeder برای دیتای تستی
php artisan db:seed

# اجرای همزمان سرور و Vite
composer run dev
```

سپس به آدرس `http://localhost:8000` مراجعه کنید.

## نقشه راه (پیشنهادی)

- [ ] بروزرسانی لحظه‌ای داشبورد سفارش‌ها (WebSocket / Polling)
- [ ] پشتیبانی از نقش‌های مختلف کاربری (مالک / کارمند)
- [ ] گزارش‌گیری فروش و آمار محصولات پرفروش

## مجوز

این پروژه بر پایه فریم‌ورک متن‌باز [Laravel](https://laravel.com) ساخته شده و تحت مجوز [MIT](https://opensource.org/licenses/MIT) منتشر می‌شود.
