#!/bin/bash
# EX-SGHS Deployment Script - March 2026
# Run from public_html directory

echo "=== EX-SGHS Deployment Script ==="
echo ""

# Navigate to public_html
cd ~/public_html

# Clear Laravel caches
echo "Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Clear OPCache if available
echo "Clearing OPCache..."
php -r "if(function_exists('opcache_reset')) { opcache_reset(); echo 'OPCache cleared'; } else { echo 'OPCache not available'; }"

echo ""
echo "=== Deployment Complete ==="
echo ""
echo "IMPORTANT: Run these URLs in browser after deployment:"
echo "1. https://yoursite.com/run-migration-settings-2026  (Creates settings table)"
echo "2. https://yoursite.com/clear-all-cache-now-2026     (Clears all caches)"
echo ""
echo "Then login to Admin Panel and go to Settings to configure registration."
