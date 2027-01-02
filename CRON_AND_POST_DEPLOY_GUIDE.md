# ApnaNest — Live Cron Jobs & Post-Deployment Guide (Rent-Only Launch)

> **Important:** Is file me **exact wahi cron jobs** diye gaye hain jo aapke actual `routes/console.php` me registered hain. Live deploy ke baad niche diye gaye steps order me follow karein.

---

## 1. Live Server Cron Job (Sirf 1 Main Cron Lagana Hai)

Laravel Scheduler ke liye server (cPanel / VPS) par **sirf 1 cron job** add karein — ye har minute `php artisan schedule:run` chalayega aur niche wale saare 5 tasks apne exact time par automatically execute karega.

### VPS / Linux Crontab (`crontab -e`)
```cron
* * * * * cd /path/to/apnanest && php artisan schedule:run >> /dev/null 2>&1
```

### cPanel Cron Jobs (Shared Hosting)
- **Common Settings:** `Once Per Minute (* * * * *)`
- **Command:**
```bash
cd /home/YOUR_CPANEL_USER/public_html && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```
*(Apne hosting path aur PHP 8.2+ binary path ke hisaab se adjust karein.)*

### Verify Cron List on Server
```bash
php artisan schedule:list
```

---

## 2. Automatically Chalne Wale Saare 5 Scheduled Tasks (`routes/console.php`)

| Task Name | Schedule (Time) | Command / Action | Kya Kaam Karta Hai |
|---|---|---|---|
| `cleanup-stale-platform-data` | Daily `02:30` | `DataMaintenanceService::run(true)` | Purana stale/temporary platform data clean karta hai (`withoutOverlapping`). |
| `generate-sitemap` | Daily `03:00` | `php artisan sitemap:generate` | Nightly fresh `sitemap.xml` generate karta hai Google indexing ke liye (`withoutOverlapping`). |
| `send-daily-city-alerts` | Daily `09:00` | `php artisan alerts:send-city --hours=24` | Pichle 24 ghante ke naye matching rooms ka daily city alert bhejta hai (`withoutOverlapping`). |
| `cleanup-expired-featured-agencies` | **Hourly** | `User::cleanupExpiredFeaturedAgencies()` | Expired featured agencies ko automatically reset karta hai. |
| `expire-outdated-room-listings` | **Hourly** | `Room` status update (`active` → `inactive`) | Jin listings ka `expires_at` nikal chuka hai unhe automatically inactive karta hai. |

---

## 3. Queue Worker Setup (Emails / Notifications ke Liye)

Aapke project me `QUEUE_CONNECTION=database` configured hai (`jobs` table ready hai).

### Option A — VPS (Supervisor Recommended)
File: `/etc/supervisor/conf.d/apnanest-worker.conf`
```ini
[program:apnanest-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/apnanest/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/apnanest/storage/logs/worker.log
stopwaitsecs=3600
```
Start karne ke commands:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start apnanest-worker:*
```

### Option B — Shared Hosting (cPanel — No Supervisor)
```cron
* * * * * cd /home/YOUR_CPANEL_USER/public_html && /usr/local/bin/php artisan queue:work --stop-when-empty --tries=3 >> /dev/null 2>&1
```

---

## 4. Deployment Ke Baad Ke Saare Process (Exact Order Me)

### Step 1 — Production `.env` Double Check
```env
APP_NAME=ApnaNest
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_ENCRYPT=true

QUEUE_CONNECTION=database
CACHE_STORE=database
LOG_LEVEL=error

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_smtp_email
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS=your_from_email
MAIL_FROM_NAME="ApnaNest"
```
> **Never:** Live par `APP_DEBUG=true` mat chhodna.

### Step 2 — Migrations, Storage Link & Permissions
```bash
cd /path/to/apnanest
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### Step 3 — Production Cache Build
```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### Step 4 — Admin Panel Settings Confirm Karein (Rent-Only Launch)
Admin → **Settings** me verify karein:
- `Rent Module`: **ON**
- `Sell Module`: **OFF**
- `Colony Module`: **OFF**
- `Broker Module`: **OFF**
- `Property Enquiry`: **ON** (Free Enquiry)
- `Contact Unlock / Listing Fee / Wallet / Subscription / Referral`: **OFF** (jab tak paid launch na karein)
- `Maintenance Mode`: **OFF**
- `Website Name`, `Logo`, `Favicon`, `Contact Email/Phone` verify karein.

### Step 5 — Live Smoke Test (Real User Ki Tarah)
1. **Guest / Tenant:**
   - Homepage (`https://yourdomain.com/`) load & hero search test (Location, Property Type, Budget).
   - `/rooms?purpose=rent` open karke filter/sort/pagination test karein.
   - Ek live room detail page open karein → **Send Enquiry / Schedule Free Site Visit** submit karke DB & email check karein.
   - Ek galat URL open karein (e.g. `/test-not-found-123`) → genuine **`404`** aana chahiye.
2. **Owner Flow:**
   - Naya Owner register karein → OTP/email inbox check karein.
   - Ek rental room submit karein (2+ photos upload + map pin).
   - Edit page par ek purani photo **`×`** se remove karein aur 1 nayi photo add karke Update karein.
3. **Admin Flow:**
   - Pending room approve karein → verify public website par dikh raha hai.
   - Admin `/enquiries` & Owner `/owner/enquiries` me submitted enquiry check karein.
4. **Disabled Modules Check:**
   - `/rooms?purpose=sell` → blocked (`503`)
   - `/colonies` → blocked (`503`)
   - `/brokers` → blocked (`404`)
   - `/rooms/{slug}/brochure` → removed (`404`)

### Step 6 — SEO & Google Search Console
- Open `https://yourdomain.com/robots.txt` → confirm production rules dikh rahe hain (`Disallow: /` nahi hona chahiye!).
- Open `https://yourdomain.com/sitemap.xml` → confirm public Rent URLs hain, aur `/owner/`, `/admin/`, `/colonies`, `/brokers` **nahi** hain.
- **Google Search Console** me domain verify karke `sitemap.xml` submit karein.
- **GA4 / Tracking ID** agar use kar rahe hain to Admin Settings me add karke real-time hit check karein.

### Step 7 — Responsive Spot-Check (Real Devices / DevTools)
- Phone (`375px` / `390px` / `430px`): Header, drawer menu, hero search, detail gallery, sticky contact bar, bottom nav.
- Tablet (`768px`): 2×2 hero search grid, Midnight Navy header & sleek drawer.
- Laptop / MacBook (`1280px–1440px`) & Desktop (`1920px`): Full horizontal navbar, pill hero search bar, bento gallery, aligned `1440px` container.

### Step 8 — Backup & Monitoring Setup
- Daily automatic **MySQL database backup** + `storage/app/public/` (uploaded images) backup set karein.
- First 48 hours tak daily check karein:
```bash
tail -n 50 storage/logs/laravel.log
php artisan queue:failed
```

### Quick Rollback / Emergency Fix Commands
```bash
# Site temporarily maintenance me daalne ke liye
php artisan down

# Wapas live karne ke liye
php artisan up

# Agar config/view update ke baad purana output aaye
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
