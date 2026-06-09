# 🏠 ImmoTech — Laravel Real Estate Platform

Complete real estate platform with **5 languages**, **3 themes**, and **fully responsive** design inspired by immowelt.de.

## ✨ Features

- 🌍 **5 Languages**: English 🇬🇧, Macedonian 🇲🇰, Serbian 🇷🇸, Croatian 🇭🇷, Bulgarian 🇧🇬
- 🌓 **3 Themes**: Light / Dark / System (zero-flash switching)
- 📱 **Fully Responsive**: Mobile (Swiper carousels) / Tablet / Desktop
- 🔍 **Advanced Search** with 9+ filters
- 🏷️ **3 Listing Types**: For Sale / For Rent / Purchase Requests
- ⭐ **Featured Properties** with auto-sliding carousels
- 📸 **Property Gallery** with thumbnails
- 💬 **Livewire 3 Forms**: Contact, Valuation, Property CRUD
- ❤️ **Favorites System** (authenticated users)
- 📅 **Visit Scheduling**
- 💰 **Free Valuation Tool**
- 📊 **User Dashboard** with stats
- 🔐 **Authentication**: Login / Register / Logout

## 🚀 Quick Start

```bash
# 1. Extract the archive
tar -xzf immotech2-full.tar.gz
cd immotech-final

# 2. Install dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Setup database
# For SQLite (default):
touch database/database.sqlite

# For MySQL: edit .env with your database credentials
# DB_CONNECTION=mysql
# DB_DATABASE=immotech
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Run migrations with seed data
php artisan migrate --seed

# 6. Create storage symlink
php artisan storage:link

# 7. Build frontend assets
npm run build

# 8. Start server
php artisan serve
```

Open http://localhost:8000

## 🔑 Demo Accounts

| Role  | Email              | Password |
|-------|--------------------|----------|
| Admin | admin@immotech.com | password |
| Agent | agent@immotech.com | password |
| User  | user@immotech.com  | password |

## 📁 Project Structure

```
app/
├── Http/Controllers/     — HomeController, PropertyController, etc.
├── Livewire/            — InquiryForm, ValuationForm, PropertyForm
├── Models/              — User, Property, RentalDetail, etc.
└── Providers/           — AppServiceProvider

database/
├── migrations/          — 4 clean migrations (NO duplicates)
├── factories/           — Property, User, Valuation factories
└── seeders/             — DatabaseSeeder (100+ properties)

resources/
├── css/app.css          — Tailwind + custom components
├── js/app.js            — Alpine.js + Swiper.js setup
└── views/
    ├── layouts/app.blade.php       — Main layout with nav & footer
    ├── pages/home.blade.php        — Homepage
    ├── properties/                 — index, show, create, edit
    ├── valuations/                 — Valuation pages
    └── dashboard/                  — User dashboard

lang/                     — 5 complete translations (80+ keys each)
```

## 🛠 Tech Stack

| Category | Technology |
|----------|------------|
| Backend | Laravel 11 |
| Components | Livewire 3 |
| Styling | Tailwind CSS 3 |
| JS | Alpine.js 3 |
| Sliders | Swiper.js 11 |
| Icons | Font Awesome 6 |
| Build | Vite 5 |

## ❗ Troubleshooting

### Migration Error: "duplicate column name: role"

If you see this error, an old duplicate migration file exists. Fix:

```bash
# Remove the bad file (if it exists)
rm database/migrations/2024_01_02_000001_create_immotech_tables.php

# Reset database
php artisan migrate:fresh --seed
```

### Can't access in browser

1. Check `.env` has `APP_KEY` set:
   ```bash
   php artisan key:generate
   ```

2. Verify database is set up:
   ```bash
   # SQLite
   touch database/database.sqlite
   
   # MySQL - check credentials in .env
   ```

3. Run migrations:
   ```bash
   php artisan migrate --seed
   ```

4. Build frontend assets:
   ```bash
   npm install && npm run build
   ```

5. Clear cache:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

### White screen / 500 error

Check `storage/logs/laravel.log` for the exact error.

Common fixes:
```bash
# Fix permissions
chmod -R 775 storage bootstrap/cache

# Rebuild autoload
composer dump-autoload

# Clear all caches
php artisan optimize:clear
```

## 📄 Routes

| Route | Description |
|-------|-------------|
| `/` | Homepage |
| `/properties` | Property listings |
| `/properties/{slug}` | Property detail |
| `/valuation` | Free valuation form |
| `/dashboard` | User dashboard |
| `/properties/my-listings` | Manage listings |
| `/favorites` | Saved properties |

## 🎨 Customization

### Change theme colors

Edit `tailwind.config.js` and update the orange theme to your brand color.

### Add more languages

1. Create `lang/{code}/app.php`
2. Add to `config/immo.php` in `supported_locales`
3. Language switcher will auto-populate

### Modify seeder data

Edit `database/seeders/DatabaseSeeder.php` to change the number of properties or user accounts.

## 📦 What's Included

- ✅ 4 clean migrations (zero duplicates)
- ✅ 7 Eloquent models with relationships
- ✅ 5 controllers (Home, Property, Valuation, Dashboard, Auth)
- ✅ 3 Livewire components (forms)
- ✅ 20+ Blade views (responsive)
- ✅ 5 complete language translations
- ✅ Factory seeders with 90+ properties
- ✅ Unsplash images (external URLs)
- ✅ Theme switcher (light/dark/system)
- ✅ Language switcher (5 languages)
- ✅ Swiper.js carousels (mobile)
- ✅ Tailwind CSS styling
- ✅ Alpine.js interactions

## 📞 Support

For issues, check:
1. `storage/logs/laravel.log` for errors
2. Run `php artisan optimize:clear` to clear all caches
3. Verify all dependencies are installed: `composer install && npm install`

---

**Built with Laravel 11 + Livewire 3 + Tailwind CSS**
