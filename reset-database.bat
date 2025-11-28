@echo off
echo Reset Database Inventaris Buku...
echo.
echo PERINGATAN: Ini akan menghapus SEMUA data yang ada!
echo.
set /p confirm="Apakah Anda yakin ingin melanjutkan? (y/n): "
if /i "%confirm%" neq "y" (
    echo Dibatalkan.
    pause
    exit /b
)

echo.
echo Melakukan reset database...
cd C:\xampp\htdocs\inventaris-buku
php artisan migrate:fresh --seed

echo.
echo Database berhasil direset!
echo.
pause