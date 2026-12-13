@echo off
chcp 65001 >nul
title Pasang Foto Real Restoran Cipta Nuansa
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

echo Memperbarui alamat foto menu di database...
php artisan tinker --execute="App\Models\Menu::query()->get()->filter(fn($menu)=>str_starts_with((string)$menu->image,'images/menus/') && str_ends_with((string)$menu->image,'.svg'))->each(fn($menu)=>$menu->update(['image'=>substr($menu->image,0,-4).'.jpg'])); echo 'Foto menu selesai diperbarui.'.PHP_EOL;"
if errorlevel 1 (
    echo.
    echo [ERROR] Foto menu belum bisa diperbarui.
    echo Pastikan Laragon sudah Start All dan database MySQL aktif, lalu coba lagi.
    echo.
    pause
    exit /b 1
)

php artisan view:clear
echo.
echo Selesai. Foto real sudah dipasang.
echo Browser akan dibuka. Jika foto lama masih tampil, tekan Ctrl + F5.
start "" http://localhost:8000
echo.
pause
