#!/bin/bash

# 1. Create Database and Import SQL
echo "Setting up Database..."
sudo mysql -e "CREATE DATABASE IF NOT EXISTS jobbaskets;"
sudo mysql jobbaskets < database/jobbaskets.sql

# 2. Link Project to Web Root
echo "Deploying Application..."
TARGET_DIR="/var/www/html/jobbaskets"
if [ -d "$TARGET_DIR" ]; then
    sudo rm -rf "$TARGET_DIR"
fi
sudo ln -s $(pwd) $TARGET_DIR

# 3. Set Permissions (Optional but good for uploads)
echo "Setting Permissions..."
sudo chown -R www-data:www-data uploads/
sudo chmod -R 775 uploads/

echo "Done! Access your site at: http://localhost/jobbaskets"
