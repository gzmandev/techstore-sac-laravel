# TechStore S.A.C. — Sistema de gestión de inventario

Laravel + MySQL + Blade + Tailwind CSS. Autenticación manual (registro, login, logout) y CRUD de productos protegido con el middleware `auth`.

## Puesta en marcha

1. Tener PHP 8.3+, Composer y MySQL (XAMPP: iniciar el módulo MySQL).
2. Crear la base de datos vacía `techstore_db` (phpMyAdmin → Nueva, cotejamiento `utf8mb4_unicode_ci`).
3. Ejecutar:

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

4. Abrir http://localhost:8000 — usuario demo: `demo@techstore.com` / `demo1234`.

Alternativa sin migraciones: importar `database/techstore_db.sql` en phpMyAdmin.

El CSS ya está compilado en `public/css/app.css`; Node solo se necesita para modificar estilos (`npm install` y `npm run build`).

## Pruebas

```powershell
php artisan test
```
