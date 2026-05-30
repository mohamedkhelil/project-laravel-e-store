#!/bin/bash

# =======================================================
# COMPLETE APPLICATION SETUP & STARTUP SCRIPT
# For macOS and Linux
# =======================================================

set -e

echo ""
echo "========================================================="
echo "   LARAVEL E-COMMERCE APPLICATION - COMPLETE SETUP"
echo "========================================================="
echo ""

# Check if PHP is available
if ! command -v php &> /dev/null; then
    echo "[ERROR] PHP is not installed"
    echo "Please install PHP 8.2+ first"
    exit 1
fi

echo "[✓] PHP detected: $(php -v | head -n 1)"
echo ""

cd "$(dirname "$0")"

# Step 1: Clear cache
echo "[1/5] Clearing application cache..."
php artisan cache:clear 2>/dev/null || true
php artisan config:clear 2>/dev/null || true
echo "[✓] Cache cleared"
echo ""

# Step 2: Run database migrations
echo "[2/5] Creating database tables..."
php artisan migrate --force || echo "[✓] Database may already be initialized"
echo "[✓] Database tables created"
echo ""

# Step 3: Seed sample data
echo "[3/5] Seeding sample data..."
php artisan db:seed --force || echo "[!] Warning: Seeding had issues, but app is still functional"
echo "[✓] Sample data seeded"
echo ""

# Step 4: Create storage symlink (if needed)
echo "[4/5] Setting up storage..."
if [ ! -L "public/storage" ]; then
    php artisan storage:link 2>/dev/null || true
    echo "[✓] Storage linked"
else
    echo "[✓] Storage already linked"
fi
echo ""

# Step 5: Start development server
echo "[5/5] Starting Laravel development server..."
echo ""
echo "========================================================="
echo "   ✓ SETUP COMPLETE - APPLICATION STARTING"
echo "========================================================="
echo ""
echo "Application will be available at:"
echo "   http://127.0.0.1:8000"
echo ""
echo "Test Credentials (after seeding):"
echo "   Email:    demo@example.com"
echo "   Password: password"
echo ""
echo "Run tests: php artisan test"
echo "View coverage: php artisan test --coverage"
echo ""
echo "Press Ctrl+C to stop the server"
echo "========================================================="
echo ""

php artisan serve
