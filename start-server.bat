@echo off
echo Memulai Server Inventaris Buku Perpustakaan...
echo.

:: Memeriksa apakah XAMPP MySQL sudah berjalan
echo Memeriksa status MySQL...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if %ERRORLEVEL% neq 0 (
    echo MySQL belum berjalan. Memulai MySQL...
    cd C:\xampp\mysql\bin
    start /B mysqld --console
    timeout /t 3 >nul
) else (
    echo MySQL sudah berjalan.
)

:: Memeriksa apakah MailHog sudah berjalan
echo.
echo Memeriksa status MailHog...
tasklist /FI "IMAGENAME eq mailhog.exe" 2>NUL | find /I /N "mailhog.exe">NUL
if %ERRORLEVEL% neq 0 (
    echo MailHog belum berjalan. Memulai MailHog...
    cd C:\xampp
    start /B mailhog.exe
    timeout /t 2 >nul
) else (
    echo MailHog sudah berjalan.
)

:: Memulai server Laravel
echo.
echo Memulai server Laravel...
cd C:\xampp\htdocs\inventaris-buku
start http://127.0.0.1:8000
start http://127.0.0.1:8025
php artisan serve

pause