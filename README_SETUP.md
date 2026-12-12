# Setup crud_uas_251011700781 (Laravel 12+, PHP 8.3+, MySQL)

1. composer create-project laravel/laravel crud_uas_251011700781
2. cd crud_uas_251011700781 && composer require barryvdh/laravel-dompdf
3. Salin isi folder ini ke dalam project (timpa file yang sama: routes/web.php, migration users, DatabaseSeeder, User.php).
4. Buat database `db_uas_251011700781` di MySQL (phpMyAdmin/Laragon).
5. Di .env: DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=db_uas_251011700781, DB_USERNAME=root, DB_PASSWORD=
6. php artisan migrate:fresh --seed
7. php artisan storage:link
8. php artisan serve  -> buka http://127.0.0.1:8000

Login admin: username `admin`, password `admin123`
Halaman admin: /admin (CRUD, DataTables, Export PDF)

## Jika database sudah pernah dimigrasi (update fitur Keunggulan)
php artisan migrate
php artisan db:seed --class=FeatureSeeder
Lalu kelola lewat menu Keunggulan di admin.

## Update gambar kartu Keunggulan
php artisan migrate
