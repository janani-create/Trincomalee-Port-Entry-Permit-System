#!/bin/sh

# Run migrations
php artisan migrate --force

# Start the application (FrankenPHP handles this automatically on Railway)
# php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
