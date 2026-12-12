@echo off
title KantinKu (Laravel)
cd /d "%~dp0"

set XAMPP=C:\xampp
set PORT_DB=3307
set PORT_WEB=8000
set ADMIN="%XAMPP%\mysql\bin\mysqladmin.exe" -uroot -h127.0.0.1 -P%PORT_DB%

if not exist "%XAMPP%\php\php.exe" (
  echo XAMPP tidak ditemukan di %XAMPP%.
  pause
  exit /b 1
)

echo Menyalakan database...
%ADMIN% ping >nul 2>&1
if errorlevel 1 call :nyalakan_db

set /a coba=0
:tunggu
%ADMIN% ping >nul 2>&1
if not errorlevel 1 goto siap
set /a coba+=1
if %coba% equ 15 call :nyalakan_db
if %coba% geq 30 goto gagal
ping -n 2 127.0.0.1 >nul
goto tunggu

:gagal
echo.
echo Database gagal menyala. Lihat %TEMP%\kantinku_db.log
pause
exit /b 1

:siap
if not exist ".env" copy ".env.example" ".env" >nul
findstr /b /c:"APP_KEY=base64" ".env" >nul 2>&1
if errorlevel 1 "%XAMPP%\php\php.exe" artisan key:generate --force >nul

"%XAMPP%\mysql\bin\mysql.exe" -uroot -h127.0.0.1 -P%PORT_DB% -e "USE kantinku_laravel" >nul 2>&1
if errorlevel 1 (
  echo Membuat database kantinku_laravel beserta data contoh...
  "%XAMPP%\mysql\bin\mysql.exe" -uroot -h127.0.0.1 -P%PORT_DB% -e "CREATE DATABASE kantinku_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
  "%XAMPP%\php\php.exe" artisan migrate --seed --force
)

echo Menyalakan website...
curl.exe -s -o nul -m 2 "http://127.0.0.1:%PORT_WEB%/"
if errorlevel 1 start "Web KantinKu" /min /d "%CD%" "%XAMPP%\php\php.exe" artisan serve --host=127.0.0.1 --port=%PORT_WEB%
ping -n 5 127.0.0.1 >nul
start "" "http://127.0.0.1:%PORT_WEB%/"

echo.
echo KantinKu sudah jalan di http://127.0.0.1:%PORT_WEB%/
echo Biarkan jendela ini terbuka selama memakai website.
echo Tekan tombol apa saja di jendela ini untuk mematikan.
pause >nul

echo Mematikan KantinKu...
powershell -NoProfile -Command "Get-CimInstance Win32_Process -Filter \"Name='php.exe'\" | Where-Object { $_.CommandLine -like '*%PORT_WEB%*' -and ($_.CommandLine -like '*artisan*' -or $_.CommandLine -like '*server.php*') } | ForEach-Object { Stop-Process -Id $_.ProcessId -Force }" >nul 2>&1
%ADMIN% shutdown >nul 2>&1
exit /b 0

:nyalakan_db
powershell -NoProfile -Command "Start-Process -FilePath '%XAMPP%\mysql\bin\mysqld.exe' -ArgumentList '--defaults-file=%XAMPP%\mysql\bin\my.ini','--standalone','--console' -WorkingDirectory '%XAMPP%\mysql\bin' -WindowStyle Hidden -RedirectStandardError '%TEMP%\kantinku_db.log'" >nul 2>&1
exit /b 0
