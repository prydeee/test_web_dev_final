# Sistem Penitipan & Penyewaan Kendaraan  
**Laravel 11 • PostgreSQL • Tailwind CSS • Breeze**

Aplikasi penitipan dan penyewaan kendaraan.
Ryansyah Firman Muhamad
## Prasyarat
- PHP ≥ 8.2
- Composer
- Node.js + NPM
- PostgreSQL

## Login Aplikasi
- Username : admin@titipsewa.com
- Password : 12345678

## Cara Instalasi

```bash
# 1. Clone repo
git clone https://github.com/prydeee/test_web_dev_final.git
cd test_web_dev_final

# 2. Install PHP dependency
composer install

# 3. Install & compile
npm install
npm run build

# 4. Copy environment
cp .env.example .env

# 5. Generate key
php artisan key:generate

# 6. Setting database di .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=titip_sewa
DB_USERNAME=postgres
DB_PASSWORD=passwordmu

# 7. Migrasi + seeder
php artisan migrate --seed

# 8. Jalankan server
php artisan serve