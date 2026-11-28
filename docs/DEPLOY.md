# Deployment Guide

CargoTrace Global can be deployed via Docker (recommended for production) or traditional Linux VPS / shared hosting with cPanel.

---

## Option 1: Multi-Stage Docker & Compose

### Prerequisites
- Docker Engine 24+ & Docker Compose v2+

### Production Launch
```bash
# 1. Clone repository
git clone https://github.com/your-username/cargotrace-global.git
cd cargotrace-global

# 2. Configure production .env
cp .env.example .env
# Set APP_ENV=production, APP_DEBUG=false, and generate strong DB passwords

# 3. Build and launch containers in background
docker compose up -d --build

# 4. Run database migrations and seeder inside the container
docker compose exec app php artisan migrate --force --seed
```

The Docker environment boots:
1. `cargotrace_app`: PHP 8.3 FPM + Nginx + Supervisor on port 8000.
2. `cargotrace_mysql`: MySQL 8.4 with healthcheck on port 3306.
3. `laravel-scheduler`: Automatically triggers `php artisan schedule:run` every minute inside Supervisor so `news:refresh` synchronizes RSS articles every 30 minutes.

---

## Option 2: VPS / cPanel Shared Hosting (Nginx / Apache)

### Production Settings Checklist
- Set `APP_DEBUG=false` in `.env`.
- Set `SESSION_SECURE_COOKIE=true` when running on HTTPS.
- Set `APP_URL=https://your-domain.com`.
- Setup Crontab for background scheduled tasks:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Storage Permissions
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```
