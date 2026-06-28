@echo off
title Real-Time Productivity Apps - Setup
color 0A

echo ================================================
echo  Real-Time Productivity Apps
echo  Auto Setup Script
echo ================================================
echo.

:: Ambil IP otomatis
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4" ^| findstr /v "127.0.0.1"') do (
    set RAW_IP=%%a
    goto :found_ip
)
:found_ip
:: Hapus spasi di depan
set IP=%RAW_IP: =%

echo [1/4] IP Laptop: %IP%

:: Update .env
echo.
echo [2/4] Update .env ...

:: Tulis ulang bagian APP_URL, ASSET_URL, VITE_REVERB_HOST
powershell -Command "(Get-Content .env) -replace 'APP_URL=.*', 'APP_URL=http://%IP%:8000' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'ASSET_URL=.*', 'ASSET_URL=http://%IP%:8000' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'VITE_REVERB_HOST=.*', 'VITE_REVERB_HOST=%IP%' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'REVERB_HOST=.*', 'REVERB_HOST="""%IP%"""' | Set-Content .env"

echo     APP_URL   = http://%IP%:8000
echo     ASSET_URL = http://%IP%:8000
echo     REVERB    = %IP%:8080

:: Hapus public/hot
echo.
echo [3/4] Hapus public\hot ...
if exist public\hot (
    del /f public\hot
    echo     Dihapus.
) else (
    echo     Tidak ada, skip.
)

:: Build assets
echo.
echo [4/4] Build assets (npm run build) ...
call npm run build
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Build gagal! Pastikan Node.js sudah terinstall.
    pause
    exit /b 1
)

echo.
echo ================================================
echo  SELESAI! Sekarang jalankan:
echo.
echo  Terminal 1:
echo  php artisan serve --host=0.0.0.0 --port=8000
echo.
echo  Terminal 2:
echo  php artisan reverb:start --host=0.0.0.0 --port=8080 --debug
echo.
echo  Akses dari device lain:
echo  http://%IP%:8000
echo ================================================
echo.
pause
