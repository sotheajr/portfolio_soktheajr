# របៀបដាក់ Portfolio ឡើង Hostinger

ឯកសារនេះកត់ត្រាការដាក់ដំណើរការ repo [portfolio_soktheajr](https://github.com/sotheajr/portfolio_soktheajr) លើ Hostinger។ Project មាន React/Vite នៅ `Frontend/` និង Laravel 12 នៅ `Backend/`។ Frontend build ត្រូវបានដាក់ក្នុង `Backend/public/` ដើម្បីឱ្យគេហទំព័រ និង API ប្រើ domain ដូចគ្នា។

## ស្ថានភាពបច្ចុប្បន្ន

| ផ្នែក | ទីតាំង |
| --- | --- |
| Website | https://sotheajr.portfolio.ictcenter.blog/ |
| Admin login | https://sotheajr.portfolio.ictcenter.blog/login |
| Admin dashboard | https://sotheajr.portfolio.ictcenter.blog/admin/dashboard |
| API | `https://sotheajr.portfolio.ictcenter.blog/api/v1` |
| Hostinger site type | PHP/HTML លើ subdomain របស់ ictcenter.blog |
| Database | SQLite ក្នុង `database/database.sqlite` របស់ Laravel |
| Admin email | `sotheachhum2@gmail.com` |

Subdomain `sotheajr.portfolio.ictcenter.blog` ត្រូវបានភ្ជាប់ទៅ PHP/HTML website នេះ។ បានពិនិត្យថា HTTPS homepage, `/api/v1/projects`, `/login`, `robots.txt`, `sitemap.xml` និង canonical URL ដំណើរការលើអាសយដ្ឋានថ្មី។ Root domain `ictcenter.blog` នៅបង្ហាញ ICT Professional Training Center ដដែល។ Admin dashboard ធ្លាប់បានពិនិត្យថាបើកបានមុនប្តូរ domain; ក្រោយប្តូរត្រូវ login ម្តងទៀតលើ domain ថ្មី។ Database ដែលដាក់ដំបូងមាន **demo portfolio data** ពី seeders; វាមិនមែនជាទិន្នន័យ PostgreSQL ដើមទាំងអស់ទេ។ កែខ្លឹមសារពិតតាម Admin Dashboard។

## រចនាសម្ព័ន្ធនៅ Hostinger

```text
domains/sotheajr.portfolio.ictcenter.blog/
├── public_html/
│   ├── .htaccess                         # បញ្ជូន URL ទៅ Laravel public/
│   └── sothea-portfolio-hostinger/
│       ├── .env                          # បង្កើតតែនៅ server; មិន push ទៅ GitHub
│       ├── artisan
│       ├── app/ bootstrap/ config/ database/ routes/ storage/ vendor/
│       └── public/
│           ├── .htaccess                 # API → Laravel; ទំព័រ React → index.html
│           ├── index.php
│           ├── index.html                # មកពី Frontend/dist
│           └── assets/                   # មកពី Frontend/dist
└── sothea-portfolio-hostinger.zip        # បើរក្សា backup ត្រូវនៅក្រៅ public_html
```

`Backend/.htaccess` និង `Backend/public/.htaccess` មាននៅក្នុង repo រួច។ ត្រូវរក្សា hidden files ទាំងនេះពេលធ្វើ ZIP។

## ១. រៀបចំ project លើ Windows

នៅក្នុង folder root របស់ repo៖

```powershell
cd D:\my_project\portfolio\Protfolio_main
npm --prefix Frontend ci
npm --prefix Frontend run build
```

បញ្ជា `npm run build` បង្កើត `Frontend/dist/`។ ពិនិត្យថាមាន `index.html` និង `assets/`។ Frontend ប្រើ `/api/v1` ជា API URL នៅ production បើមិនបានកំណត់ `VITE_API_URL` ផ្សេង។

រៀបចំ folder សម្រាប់ upload ឈ្មោះ `sothea-portfolio-hostinger`៖

1. ចម្លង source ក្នុង `Backend/` ទៅ folder នោះ ដោយរក្សា `.htaccess`, `artisan`, `composer.json` និង `composer.lock`។
2. ដាក់ PHP dependencies ក្នុង `vendor/`។ អាចរត់ `composer install --no-dev --optimize-autoloader` ក្នុង folder ដែលរៀបចំនោះ ឬរត់នៅ Hostinger Terminal ក្រោយ upload បើ Composer មាន។
3. ចម្លង **ខ្លឹមសារ** ក្នុង `Frontend/dist/` ទៅ `sothea-portfolio-hostinger/public/`។ កុំលុប `public/index.php` ឬ `public/.htaccess`។
4. កុំដាក់ local `.env`, `node_modules/`, `.git/`, tests, logs ឬ local database ដែលមានទិន្នន័យឯកជនក្នុង ZIP។ សម្រាប់ការដាក់ថ្មី អាចបង្កើត SQLite ថ្មីនៅ server។
5. ZIP folder `sothea-portfolio-hostinger` ទាំងមូល។ ZIP ត្រូវមាន folder នោះជាន់ខាងក្នុង ដើម្បី extract ទៅ `public_html/sothea-portfolio-hostinger/` បានត្រឹមត្រូវ។

`.gitignore` របស់ repo បានរារាំង `.env`, `vendor/`, `node_modules/` និង build output មិនឱ្យ push ទៅ GitHub។ ZIP សម្រាប់ Hostinger ត្រូវរៀបចំដោយឡែកពី Git commit។

## ២. បង្កើត site និង upload នៅ Hostinger

1. ក្នុង hPanel បង្កើត website ប្រភេទ **PHP/HTML**។ អាចប្រើ Hostinger temporary domain សិន។
2. ក្នុង **PHP Configuration** ជ្រើស PHP ដែលគាំទ្រ Laravel project នេះ (`composer.json` ទាមទារ PHP 8.2 ឡើងទៅ) និងបើក extension ដែលត្រូវការសម្រាប់ SQLite/PDO។ ការប្តូរ PHP version ក្នុង plan អាចប៉ះពាល់ website ផ្សេងនៅ plan ដូចគ្នា។
3. ចូល **Files → File Manager → `public_html`**។ Upload ZIP ហើយ **Extract here**។ ពិនិត្យថា `artisan` ស្ថិតនៅ `public_html/sothea-portfolio-hostinger/artisan` មិនមែនមាន folder ជាន់ទ្វេ។
4. ក្រោយ extract ផ្លាស់ទី ZIP backup ចេញពី `public_html` ឬលុបវា។ នៅ site បច្ចុប្បន្ន ZIP backup ត្រូវបានទុកនៅ domain root ខាងក្រៅ `public_html`។

Hostinger File Manager មាន Terminal នៅក្នុង browser។ វាចាប់ផ្តើមនៅ domain root ដូច្នេះត្រូវ `cd` ចូល project មុនរត់ Artisan។

## ៣. បញ្ជូន URL ទៅ Laravel `public/`

នៅ `public_html/.htaccess` site បច្ចុប្បន្នប្រើ៖

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^sothea-portfolio-hostinger/public/ - [L]
    RewriteRule ^sothea-portfolio-hostinger/?$ - [F,L]
    RewriteRule ^(.*)$ sothea-portfolio-hostinger/public/$1 [L]
</IfModule>
```

`Backend/public/.htaccess` នៅក្នុង repo បញ្ជូន `/api`, `/sanctum`, `/up` និង `/storage` ទៅ Laravel; ទំព័រផ្សេងដូចជា `/projects` និង `/login` ប្រើ React `index.html`។ បន្ទាប់ពីកែ file តាម Hostinger Editor ចុច **Deploy** ដើម្បីឱ្យការកែមានប្រសិទ្ធភាព។

## ៤. កំណត់ Laravel និង database

បង្កើត `public_html/sothea-portfolio-hostinger/.env` **នៅ server ប៉ុណ្ណោះ**។ ឧទាហរណ៍កំណត់សំខាន់ៗ៖

```dotenv
APP_NAME="Sothea Portfolio"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sotheajr.portfolio.ictcenter.blog
DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

រក្សា setting ផ្សេងដែល Laravel ត្រូវការពី `Backend/.env.example` ប៉ុន្តែកុំចម្លង PostgreSQL setting មកជាមួយ `DB_CONNECTION=sqlite`។ ប្រសិនបើមិនកំណត់ `DB_DATABASE` Laravel project នេះប្រើ `database/database.sqlite`។ កុំបញ្ចូល `APP_KEY`, password ឬ token ពិតក្នុងឯកសារណែនាំ ឬ GitHub។

ក្នុង Hostinger Terminal៖

```bash
cd public_html/sothea-portfolio-hostinger
touch database/database.sqlite
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
```

`db:seed --force` គឺ **សម្រាប់ database ថ្មីតែម្ដង** ព្រោះ seeders មួយចំនួនប្រើ `create()` ហើយអាចបន្ថែម demo records ស្ទួនបើរត់ម្ដងទៀត។ ពេល update site ដែលមានទិន្នន័យរួច ប្រើ `migrate --force` តាមតម្រូវការ ហើយកុំជំនួស `database/database.sqlite` ដោយ database ពី ZIP។ ត្រូវ backup database និង `storage/app/public` មុន update។ `storage:link` សម្រាប់រូបភាព ឬឯកសារដែល upload តាម app។

## ៥. បង្កើត admin

រត់ពី folder ដែលមាន `artisan`៖

```bash
php artisan portfolio:create-admin sotheachhum2@gmail.com
```

បញ្ចូល password ថ្មី 12–72 តួអក្សរ និងបញ្ជាក់ម្តងទៀត **តែនៅពេល command សួរ**។ សញ្ញាជោគជ័យគឺ `Admin ready: sotheachhum2@gmail.com`។ បន្ទាប់មកចូល `/login` និង `/admin/dashboard`។ Command នេះក៏អាចកំណត់ password admin ថ្មីបាន បើប្រើ email admin ដដែល។

បើ Terminal បង្ហាញ password ជាអក្សរធម្មតា ឬ password ត្រូវបានវាយនៅ shell prompt ខុសកន្លែង សូមកំណត់ password ថ្មីដែលមិនធ្លាប់ប្រើ និងកុំថត ឬចែករំលែក terminal output ដែលមានវា។

## ៦. ពិនិត្យក្រោយ deploy

1. បើក `/` និង `/projects`៖ React ត្រូវបង្ហាញ ដោយ refresh ទំព័រជ្រៅមិនចេញ 404។
2. បើក `/api/v1/projects`៖ ត្រូវទទួល JSON។
3. បើក `/login` ហើយចូល admin៖ `/admin/dashboard` ត្រូវបង្ហាញ data និង menu គ្រប់គ្រង។
4. ពិនិត្យរូបភាព និង uploaded files តាម `/storage/...`។
5. ពិនិត្យថា `.env` មិនអាចទាញយកតាម URL បាន។ កុំដាក់ ZIP backup ក្នុង `public_html`។

## ដាក់ domain ថ្មីលើ Portfolio បច្ចុប្បន្ន

ឧទាហរណ៍៖ អ្នកទិញ `example.com` ហើយចង់ឱ្យ Portfolio ដែលឥឡូវនៅ `sotheajr.portfolio.ictcenter.blog` បើកលើ `example.com`។ **កុំបង្កើត website ថ្មី** សម្រាប់ករណីនេះ ព្រោះ code និង SQLite database មានរួចនៅក្នុង PHP/HTML website បច្ចុប្បន្ន។ Domain ដែលទិញរួចមិនអាចប្តូរឈ្មោះវាផ្ទាល់បានទេ; ត្រូវភ្ជាប់ domain ថ្មីទៅ website។

1. ត្រូវមានសិទ្ធិគ្រប់គ្រង `example.com` ជាមុន។ បើទិញពី Hostinger ក្នុង account នេះ អ្នកអាចជ្រើសវាក្នុងជំហានភ្ជាប់។ បើទិញពីក្រុមហ៊ុនផ្សេង ត្រៀមសិទ្ធិកែ DNS នៅក្រុមហ៊ុននោះ។
2. Backup `database/database.sqlite`, `storage/app/public` និង `.env` របស់ site បច្ចុប្បន្ននៅកន្លែងសុវត្ថិភាព។ កុំដាក់ backup ដែលមាន secret ក្នុង GitHub ឬ `public_html`។
3. ចូល Hostinger hPanel → **Websites** → រក **sotheajr.portfolio.ictcenter.blog** (PHP/HTML) → ចុច **⋯** លើ card នោះ → **Change domain**។ បើផ្ទាំងព្រមានអំពី database ឬ backup បង្ហាញ សូមអានវា មុនចុចបន្ត។
4. វាយ **ឈ្មោះ domain ថ្មីទាំងមូល** (ឧទាហរណ៍ `example.com`) ជ្រើសលទ្ធផលដែលត្រឹមត្រូវ ហើយបញ្ជាក់ការភ្ជាប់។ ពិនិត្យក្នុង **Websites** និង **Dashboard** ថា Domain connected បង្ហាញឈ្មោះថ្មី មិនមែន subdomain ចាស់។
5. បើ domain ប្រើ Hostinger nameservers រួច វាគួរភ្ជាប់ដោយស្វ័យប្រវត្តិ។ បើប្រើ nameservers របស់ក្រុមហ៊ុនផ្សេង ត្រូវដាក់ DNS records តាមតម្លៃដែល hPanel បង្ហាញ **នៅកន្លែងដែលគ្រប់គ្រង DNS នោះ**។ DNS អាចចំណាយពេលរហូតដល់ 24 ម៉ោងក្នុងការផ្សព្វផ្សាយ។ កុំទាយ IP ឬលុប DNS records ផ្សេងដែលមិនពាក់ព័ន្ធ។
6. ក្នុង **File Manager** របស់ website ថ្មី ពិនិត្យ `.env` ថា `APP_URL=https://example.com`។ បើ `DB_DATABASE` ជា absolute path ដែលមានឈ្មោះ domain ចាស់ ត្រូវកែទៅ path ថ្មី។ រក្សា `APP_KEY`, SQLite database និង uploaded files ដដែល។
7. កែ URL ចាស់ទៅ `https://example.com/` ក្នុង `Frontend/index.html`, `Frontend/public/robots.txt`, `Frontend/public/sitemap.xml` និង `VITE_SITE_URL` បើបានកំណត់។ រត់ `npm --prefix Frontend run build`, បន្ទាប់មកចម្លងខ្លឹមសារ `Frontend/dist/` ទៅ `public_html/sothea-portfolio-hostinger/public/` របស់ website ថ្មី។ កុំលុប `index.php` ឬ `.htaccess`។ ចុច **Deploy** បើកែតាម Hostinger Editor។
8. សាកល្បង `https://example.com/`, `/projects`, `/api/v1/projects`, `/login`, `/robots.txt` និង `/sitemap.xml`។ ពិនិត្យ HTTPS និង canonical URL លើទំព័រមេ។ Login admin ម្តងទៀតលើ domain ថ្មី។ បើ domain ចាស់ត្រូវការបញ្ជូនទៅថ្មី ត្រូវកំណត់ redirect ដោយឡែកក្រោយ website ថ្មីដំណើរការ។

បើចង់ **រក្សា Portfolio នៅ subdomain បច្ចុប្បន្ន** ហើយប្រើ domain ថ្មីសម្រាប់ website ផ្សេង សូមប្រើ **Websites → Add website/Create site** ជំនួស **Change domain**។ ជ្រើស PHP/HTML ឬប្រភេទ website ដែលត្រូវការ រួចភ្ជាប់ domain ថ្មីទៅ site នោះ។

## ពេល update ឬប្តូរ domain

- ដើម្បីភ្ជាប់ domain បច្ចុប្បន្ន ក្នុង Hostinger Dashboard របស់ PHP/HTML website ចុច **Connect** នៅជួរ Domain, យល់ព្រមការជូនដំណឹងថា database URL ត្រូវពិនិត្យដោយខ្លួនឯង, វាយអាសយដ្ឋានពេញ `sotheajr.portfolio.ictcenter.blog`, ជ្រើសលទ្ធផល **Free subdomain**, ហើយចុច **Next**។ ពិនិត្យក្នុង Websites និង Dashboard ថា **Domain connected** បង្ហាញឈ្មោះពេញនេះ។ កុំជ្រើស root `ictcenter.blog` ដែលមាន website ផ្សេងស្រាប់។
- ក្រោយការភ្ជាប់ ពិនិត្យ `APP_URL` ក្នុង server `.env` និង `DB_DATABASE` បើកំណត់ជា absolute path។ កែតែ setting ដែលនៅចង្អុលទៅ domain ឬ path ចាស់។ កុំបង្កើត `APP_KEY` ឬ seed database ឡើងវិញសម្រាប់ site ដែលមានទិន្នន័យហើយ។
- Build Frontend ឡើងវិញរាល់ពេលកែ React/Vite; ចម្លង `dist/` ថ្មីទៅ Laravel `public/`។
- Upload PHP source ដែលបានកែ ហើយរត់ migration ថ្មីបើមាន។ រក្សា `.env`, SQLite database និង uploaded files ដដែល។
- បើប្តូរទៅ domain ផ្ទាល់ខ្លួន កែ `APP_URL` ក្នុង server `.env` និង URL ក្នុង `Frontend/index.html`, `Frontend/public/robots.txt`, `Frontend/public/sitemap.xml`។ `Frontend/src/App.jsx` និង `Seo.jsx` ប្រើ `VITE_SITE_URL` ឬ browser origin។ បន្ទាប់មក build និង deploy frontend ម្តងទៀត។
- ត្រូវរក្សា root `.htaccess` នៅ `public_html` និង `Backend/public/.htaccess` ដដែល ព្រោះវាជាផ្លូវទៅ React និង Laravel API។

## បញ្ហាជាញឹកញាប់

| រោគសញ្ញា | ពិនិត្យ |
| --- | --- |
| `Could not open input file: artisan` | Terminal មិនទាន់នៅ `public_html/sothea-portfolio-hostinger`។ រត់ `pwd` ហើយ `cd` ចូល folder ត្រឹមត្រូវ។ |
| `cd: No such file or directory` | ពិនិត្យថា ZIP extract មិនមាន folder ជាន់ទ្វេ និងវាយ `public_html` ដោយសញ្ញា `_`។ |
| React បើកបាន តែ API មិនដំណើរការ | ពិនិត្យ `public_html/.htaccess`, `Backend/public/.htaccess`, `.env`, PHP version និង Laravel logs ក្នុង `storage/logs/`។ |
| បើក `/projects` ផ្ទាល់ហើយ 404 | ពិនិត្យ React fallback rule ក្នុង `Backend/public/.htaccess` និងថា `public/index.html` មាន។ |
| រូបភាព upload មិនចេញ | ពិនិត្យ `php artisan storage:link`, `storage/app/public` និង permission ក្នុង `storage/`។ |
| Admin login មិនចូល | ពិនិត្យថាបានឃើញ `Admin ready: ...` ហើយ។ កុំវាយ password នៅ shell prompt មុន command សួរ។ |

## ឯកសារយោង

- [Hostinger: ប្តូរ domain របស់ website](https://www.hostinger.com/support/6807580-connecting-a-different-domain-to-your-existing-website-at-hostinger/)
- [Hostinger: បន្ថែម website និងភ្ជាប់ domain](https://www.hostinger.com/support/1583214-how-to-add-a-website-in-hostinger/)
- [Hostinger: File Manager Terminal](https://www.hostinger.com/support/how-to-use-the-terminal-in-hostinger-file-manager/)
- [Hostinger: Upload និង extract ZIP](https://www.hostinger.com/support/1869114-how-to-upload-backups-with-file-manager-in-hostinger/)
- [Hostinger: PHP Configuration](https://www.hostinger.com/support/1575755-how-to-change-the-php-version-of-your-hostinger-hosting-plan/)
- [Laravel 12: Deployment](https://laravel.com/php/docs/12.x/deployment)
- [Laravel 12: Migrations](https://laravel.com/php/docs/12.x/migrations)
- [Laravel 12: File Storage](https://laravel.com/php/docs/12.x/filesystem)
