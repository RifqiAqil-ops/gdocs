@echo off
echo ================================================
echo  Real-Time Productivity Apps — Production Mode
echo ================================================
echo.

REM Hapus file hot agar Laravel tidak load dari Vite dev server
if exist "public\hot" (
    del /f "public\hot"
    echo [OK] Removed public\hot
) else (
    echo [OK] public\hot not found (already clean)
)

echo.
echo Pastikan MySQL sudah jalan dari XAMPP Control Panel.
echo.

REM Jalankan Laravel server (akses dari LAN)
echo [START] Laravel Server: http://0.0.0.0:8000
echo [START] Reverb WebSocket: http://0.0.0.0:8080
echo.
echo Buka 2 terminal terpisah dan jalankan:
echo.
echo   Terminal 1: php artisan serve --host=0.0.0.0 --port=8000
echo   Terminal 2: php artisan reverb:start --host=0.0.0.0 --port=8080 --debug
echo.
echo Akses dari HP: http://10.20.30.173:8000
echo ================================================
pause
