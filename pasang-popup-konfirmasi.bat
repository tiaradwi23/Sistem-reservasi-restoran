@echo off
chcp 65001 >nul
title Pasang Popup Konfirmasi Cipta Nuansa
cd /d "%~dp0"

if not exist "artisan" (
    echo [ERROR] File ini harus berada di folder proyek yang sama dengan file artisan.
    echo Ekstrak dulu ZIP perbaikan ke folder proyek, lalu klik dua kali file ini.
    echo.
    pause
    exit /b 1
)

where php >nul 2>nul
if errorlevel 1 (
    echo [ERROR] PHP belum terbaca. Pastikan Laragon sudah terpasang dan ditambahkan ke Path.
    echo.
    pause
    exit /b 1
)

php artisan view:clear
echo.
echo Selesai. Popup konfirmasi bertema Cipta Nuansa sudah dipasang.
echo Pastikan server aplikasi masih berjalan, lalu refresh browser dengan Ctrl + F5.
start "" http://localhost:8000/admin/reservations
echo.
pause
