@echo off
echo === BHOJON backend setup ===
echo Make sure XAMPP MySQL is running and the database exists (see DB_DATABASE in .env).
pause
call composer require laravel/sanctum
dir /b database\migrations | findstr /i "personal_access_tokens" >nul
if errorlevel 1 call php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
call php artisan config:clear
call php artisan migrate:fresh --seed
if errorlevel 1 (
  echo.
  echo Migration failed. Read the error above.
  pause
  exit /b 1
)
echo.
echo Done. Admin: admin@restaurant.test / password
echo Starting server at http://localhost:8000 ...
call php artisan serve
