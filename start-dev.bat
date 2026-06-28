@echo off
echo ================================================
echo  Real-Time Productivity Apps — Development Mode
echo ================================================
echo.
echo Pastikan MySQL sudah jalan dari XAMPP Control Panel.
echo.
echo Buka 3 terminal terpisah dan jalankan:
echo.
echo   Terminal 1: php artisan serve --host=0.0.0.0 --port=8000
echo   Terminal 2: php artisan reverb:start --host=0.0.0.0 --port=8080 --debug
echo   Terminal 3: npm run dev
echo.
echo Saat npm run dev aktif, file public\hot akan dibuat otomatis.
echo Saat npm run dev DIMATIKAN, hapus public\hot secara manual atau
echo jalankan: del public\hot
echo.
echo Akses dari HP: http://10.20.30.173:8000
echo ================================================
pause
