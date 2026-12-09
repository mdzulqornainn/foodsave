@echo off
REM Menjalankan FoodSave: server web + penjadwal notifikasi jam 07.00
cd /d "%~dp0"
set "PATH=C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64;%PATH%"
start "FoodSave - Penjadwal Notifikasi" php artisan schedule:work
echo FoodSave berjalan di http://127.0.0.1:8000  (tutup jendela ini untuk berhenti)
php artisan serve --host=127.0.0.1 --port=8000
