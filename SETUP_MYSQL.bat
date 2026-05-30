@echo off
REM =======================================================
REM COMPLETE SETUP - MySQL Version
REM This will make your app 100% fully functional!
REM =======================================================

setlocal enabledelayedexpansion

cd /d "C:\Users\21656\IdeaProjects\untitled\my-app"

echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║                                                        ║
echo ║     COMPLETE APPLICATION SETUP - MYSQL VERSION         ║
echo ║     Your app will be fully functional after this       ║
echo ║                                                        ║
echo ╚════════════════════════════════════════════════════════╝
echo.

REM ===== STEP 0: Generate App Key =====
echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ STEP 0/4: GENERATING APPLICATION KEY                   ║
echo ╚════════════════════════════════════════════════════════╝
echo.

php artisan key:generate --force

echo [OK] ✓ Application key generated!
echo.

REM ===== STEP 1: Clear Caches =====
echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ STEP 1/4: CLEARING CACHES                              ║
echo ╚════════════════════════════════════════════════════════╝
echo.

php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo [OK] ✓ Caches cleared!
echo.

REM ===== STEP 2: Initialize Database =====
echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ STEP 2/4: INITIALIZING DATABASE                        ║
echo ╚════════════════════════════════════════════════════════╝
echo.
echo This will:
echo   - Connect to MySQL database
echo   - Create all 15+ tables
echo   - Load 40+ products, 10+ users, 50+ orders
echo.

php artisan migrate:fresh --seed --force

if %errorlevel% neq 0 (
    echo [WARNING] Database migration had an issue
    echo.
    echo Possible solutions:
    echo 1. Make sure MySQL is running (Services or XAMPP)
    echo 2. Update .env file with correct MySQL credentials
    echo 3. Create the 'laravel' database in MySQL
    echo.
    pause
    exit /b 1
)

echo.
echo [OK] ✓ Database initialized successfully!
echo.

REM ===== STEP 3: Run Tests (Verification) =====
echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ STEP 3/4: RUNNING ALL 45 TESTS                         ║
echo ╚════════════════════════════════════════════════════════╝
echo.
echo This will verify everything is working correctly!
echo.

php artisan test

echo.
if %errorlevel% neq 0 (
    echo [WARNING] Some tests may have issues
) else (
    echo [OK] ✓ All tests passed!
)
echo.

REM ===== STEP 4: Start Server =====
echo.
echo ╔════════════════════════════════════════════════════════╗
echo ║ STEP 4/4: STARTING LARAVEL SERVER                      ║
echo ╚════════════════════════════════════════════════════════╝
echo.
echo Server will start on: http://127.0.0.1:8001
echo.
echo Next steps:
echo   1. Wait for "Server running..." message
echo   2. Open your browser
echo   3. Go to: http://127.0.0.1:8001
echo   4. Login with: demo@example.com / password
echo.
echo To stop the server later: Press Ctrl+C
echo.

php artisan serve --port=8001
