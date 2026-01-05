# Site SEO Module

Provides SEO settings storage, repository, migrations, and JSX admin pages for Laravel apps.

## Installation

```
composer require nwidart/laravel-modules
composer require joshbrw/laravel-module-installer
composer require faysal0x1/site-seo-module
php artisan module:enable SiteSeo
php artisan migrate
php artisan vendor:publish --tag=site-seo-views --force
php artisan optimize:clear
```

## Features
- Repository binding (`modules.site-seo.repository`)
- JSX views published via `site-seo-views`
- Database migrations for SEO metadata

## License
MIT
