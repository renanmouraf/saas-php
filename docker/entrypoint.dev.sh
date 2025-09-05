#!/bin/bash

# Development entrypoint script

# Initialize database if it doesn't exist
if [ ! -f "database/app.db" ]; then
    echo "Initializing database..."
    php database/init.php
fi

# Install dependencies if composer.json has changed
if [ composer.json -nt vendor/autoload.php ]; then
    echo "Installing/updating PHP dependencies..."
    composer install --optimize-autoloader --no-interaction
fi

# Install Node dependencies if package.json has changed
if [ package.json -nt node_modules/.package-lock.json ] || [ ! -d "node_modules" ]; then
    echo "Installing/updating Node dependencies..."
    npm install
fi

# Build assets for development
echo "Building assets..."
npm run build-css

# Start Apache in foreground
echo "Starting Apache..."
apache2-foreground
