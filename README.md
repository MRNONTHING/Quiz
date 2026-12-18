<div align="center">

# 🎓 Employee Electronic Quiz System
### سامانه جامع آزمون الکترونیکی کارمندان

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Nginx](https://img.shields.io/badge/Nginx-009639?style=for-the-badge&logo=nginx&logoColor=white)](https://nginx.org)

**[English Documentation](#-english) • [مستندات فارسی](#-فارسی)**

</div>

---

<a name="english"></a>
## 🇬🇧 English

A modern, role-based, multilingual online examination platform built with **Laravel**. Designed for streamlined employee assessments with unique access tokens, automated question bank management, an optional tutorial video step, and real-time exam timing.

### ✨ Key Features

- **4-Step Candidate Quiz Flow**
  1. **Identity Verification:** Validates candidate details (`first_name`, `last_name`, `national_code`, `age`, `email`) against registered records.
  2. **Tutorial Video (Optional):** Displays an instructional video step before the timer and link usage count begin.
  3. **Timed Exam Session:** Randomized questions pulled from the active question bank with a live countdown timer.
  4. **Instant Result:** Automatic grading and score calculation based on the configured passing percentage.
- **Role-Based Access Control (Isolated Panels)**
  - **Super Admin (`/super`):** Global dashboard, admin account management, exam settings, and question bank uploads.
  - **Education Admin (`/admin`):** Manage employees, generate unique quiz links, configure exam settings, and upload question banks.
- **Smart Question Bank Management (`questions.json`)**
  - Upload a JSON question file directly from either admin panel.
  - Automatically validates the JSON structure, indexes entries cleanly, stores the file at `storage/app/questions.json`, and **auto-counts questions** into the `question_count` setting.
- **Multilingual & Modern UI**
  - Supports **Persian (FA)**, **English (EN)**, and **German (DE)** with dynamic RTL/LTR switching.
  - Responsive Tailwind CSS interface with built-in dark mode.

### ⚙️ Configurable Exam Settings

| Key | Description |
| :--- | :--- |
| `question_count` | Number of questions per exam (auto-synced on JSON upload) |
| `passing_percentage` | Minimum score percentage required to pass |
| `max_link_uses` | Maximum allowed exam attempts per unique employee link |
| `quiz_timer` | Exam duration in minutes |
| `tutorial_video_url` | Optional tutorial video URL shown before starting the exam |

### 🗂️ Project Routes Overview

```text
/quiz/{token}             # Step 1: Candidate verification form
/quiz/{token}/verify      # Verify identity & proceed
/quiz/{token}/start       # Start timed exam session
/quiz/{token}/submit      # Submit answers & view result

/admin/*                  # Isolated Education Admin panel
/super/*                  # Isolated Super Admin panel
/lang/{locale}            # Language switcher (fa | en | de)
```

### 🚀 Local Development Setup

```bash
# 1. Clone the repository
git clone [https://github.com/MRNONTHING/](https://github.com/MRNONTHING/)<your-repo-name>.git
cd <your-repo-name>

# 2. Install PHP & Frontend dependencies
composer install
npm install && npm run build

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Run migrations
php artisan migrate

# 5. Start the development server
php artisan serve
```

### ☁️ Production Deployment (AWS EC2 Ubuntu + Nginx)

```bash
# Install dependencies (production)
composer install --no-dev --optimize-autoloader

# Configure .env (APP_ENV=production, APP_DEBUG=false, MySQL credentials)
php artisan key:generate
php artisan migrate --force

# Set proper storage permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Optimize caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Enable HTTPS using **Certbot** after pointing your domain's `A` records to the server's Elastic IP:

```bash
sudo certbot --nginx -d yourdomain.com -d [www.yourdomain.com](https://www.yourdomain.com)
```

### 🔒 Security Notes

- Never commit `.env`, `vendor/`, or `node_modules/`.
- Always set `APP_DEBUG=false` in production.
- Ensure `storage/app` is writable by the web server (`www-data`) for question bank uploads.

---

<div dir="rtl">

<a name="persian"></a>
## 🇮🇷 فارسی

سامانه جامع و مدرن آزمون الکترونیکی کارمندان، توسعه‌یافته با **Laravel**. این سیستم برای برگزاری امن و منظم آزمون‌های سازمانی با لینک اختصاصی، شمارش خودکار بانک سوالات، مرحله اختیاری ویدیو آموزشی و تایمر زنده طراحی شده است.

### ✨ ویژگی‌های کلیدی

- **فرآیند ۴ مرحله‌ای آزمون**
  1. **احراز هویت:** تطبیق مشخصات داوطلب (نام، نام خانوادگی، کد ملی، سن و ایمیل) با اطلاعات ثبت‌شده.
  2. **ویدیو آموزشی (اختیاری):** نمایش صفحه آموزش پیش از شروع تایمر و کسر از سقف استفاده لینک.
  3. **جلسه آزمون:** نمایش سوالات همراه با شمارنده معکوس زمان آزمون.
  4. **کارنامه:** تصحیح خودکار و نمایش نتیجه بر اساس حد نصاب قبولی.
- **پنل‌های مدیریتی مجزا**
  - **سوپرادمین (`/super`):** داشبورد کلان، مدیریت ادمین‌ها، تنظیمات آزمون و بارگذاری بانک سوالات.
  - **ادمین آموزش (`/admin`):** مدیریت کارمندان، تولید لینک اختصاصی، تنظیمات آزمون و آپلود فایل سوالات.
- **مدیریت هوشمند بانک سوالات (`questions.json`)**
  - بارگذاری مستقیم فایل JSON از پنل ادمین یا سوپرادمین.
  - اعتبارسنجی ساختار فایل، ذخیره‌سازی در `storage/app/questions.json` و **تشخیص و ثبت خودکار تعداد سوالات** در تنظیمات (`question_count`).
- **پشتیبانی چندزبانه و رابط کاربری مدرن**
  - پشتیبانی از سه زبان **فارسی**، **انگلیسی** و **آلمانی** با تغییر خودکار چیدمان راست‌به‌چپ (RTL) و چپ‌به‌راست (LTR).
  - طراحی واکنش‌گرا با Tailwind CSS و پشتیبانی از حالت تاریک (Dark Mode).

### ⚙️ تنظیمات قابل پیکربندی آزمون

| کلید تنظیمات | توضیحات |
| :--- | :--- |
| `question_count` | تعداد سوالات هر آزمون (همگام‌سازی خودکار هنگام آپلود JSON) |
| `passing_percentage` | حداقل درصد نمره لازم برای قبولی |
| `max_link_uses` | حداکثر دفعات مجاز استفاده از لینک اختصاصی هر کارمند |
| `quiz_timer` | مدت زمان آزمون (به دقیقه) |
| `tutorial_video_url` | لینک ویدیو آموزشی اختیاری پیش از شروع آزمون |

### 🚀 راه‌اندازی سریع (محیط توسعه)

</div>

```bash
git clone [https://github.com/MRNONTHING/](https://github.com/MRNONTHING/)<your-repo-name>.git
cd <your-repo-name>

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

<div dir="rtl">

### ☁️ نکات مهم استقرار روی سرور (AWS EC2 Ubuntu)

- مقدار `APP_ENV=production` و `APP_DEBUG=false` را در فایل `.env` سرور تنظیم کنید.
- مطمئن شوید پوشه‌های `storage` و `bootstrap/cache` دسترسی نوشتن برای کاربر `www-data` دارند تا آپلود `questions.json` بدون خطا انجام شود.
- پس از اتصال رکورد `A` دامنه به سرور، با دستور `certbot --nginx` گواهی SSL رایگان (HTTPS) را فعال کنید.

</div>

---

<div align="center">

Built with ❤️ using **Laravel**

</div>
