# Deployment Guide

This guide covers deploying the SaaS PHP Template to an Ubuntu server with production-grade security, monitoring, and scalability.

## Prerequisites

- Ubuntu 20.04 LTS or later
- Root or sudo access
- Domain name pointed to your server
- SSH access configured

## Quick Deploy with Docker

### 1. Server Preparation

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Docker and Docker Compose
sudo apt install -y docker.io docker-compose

# Start and enable Docker
sudo systemctl start docker
sudo systemctl enable docker

# Add user to docker group (optional)
sudo usermod -aG docker $USER
```

### 2. Application Setup

```bash
# Clone your repository
git clone https://github.com/yourusername/saas-php-template.git
cd saas-php-template

# Copy environment file
cp env.example .env

# Edit environment variables
nano .env
```

### 3. Configure Production Environment

Update `.env` with production values:

```env
# Application Configuration
APP_ENV=production
APP_URL=https://yourdomain.com

# Database Configuration
DB_PATH=./database/app.db

# OAuth Configuration
GOOGLE_CLIENT_ID=your_production_google_client_id
GOOGLE_CLIENT_SECRET=your_production_google_client_secret

# Stripe Configuration
STRIPE_PUBLISHABLE_KEY=your_production_stripe_publishable_key
STRIPE_SECRET_KEY=your_production_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_production_stripe_webhook_secret

# Security
CSRF_SECRET=your_random_secret_key_here
```

### 4. SSL Certificate Setup

```bash
# Install Certbot for Let's Encrypt
sudo apt install -y certbot

# Get SSL certificate
sudo certbot certonly --standalone -d yourdomain.com -d www.yourdomain.com

# Copy certificates to project
sudo mkdir -p ssl
sudo cp /etc/letsencrypt/live/yourdomain.com/fullchain.pem ssl/
sudo cp /etc/letsencrypt/live/yourdomain.com/privkey.pem ssl/
sudo chown -R $USER:$USER ssl/
```

### 5. Deploy with Docker Compose

```bash
# Build and start production containers
docker-compose -f docker-compose.prod.yml up -d --build

# Check if services are running
docker-compose -f docker-compose.prod.yml ps

# View logs
docker-compose -f docker-compose.prod.yml logs -f
```

### 6. Database Initialization

```bash
# Access the running container
docker-compose -f docker-compose.prod.yml exec app bash

# Initialize database
php database/init.php

# Exit container
exit
```

## Manual Ubuntu Server Setup

If you prefer manual setup without Docker:

### 1. Server Preparation

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y apache2 php8.1 php8.1-cli php8.1-common php8.1-mysql php8.1-pdo php8.1-sqlite3 php8.1-xml php8.1-curl php8.1-gd php8.1-mbstring php8.1-zip unzip curl wget git

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Apache Configuration

```bash
# Enable required modules
sudo a2enmod rewrite
sudo a2enmod ssl
sudo a2enmod headers

# Create virtual host
sudo nano /etc/apache2/sites-available/saas-app.conf
```

Add the following configuration:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/saas-app/public

    <Directory /var/www/saas-app/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/saas-app-error.log
    CustomLog ${APACHE_LOG_DIR}/saas-app-access.log combined
</VirtualHost>

<VirtualHost *:443>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/saas-app/public

    SSLEngine on
    SSLCertificateFile /etc/ssl/certs/yourdomain.com.crt
    SSLCertificateKeyFile /etc/ssl/private/yourdomain.com.key

    <Directory /var/www/saas-app/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/saas-app-ssl-error.log
    CustomLog ${APACHE_LOG_DIR}/saas-app-ssl-access.log combined
</VirtualHost>
```

```bash
# Enable site
sudo a2ensite saas-app.conf

# Disable default site
sudo a2dissite 000-default.conf

# Restart Apache
sudo systemctl restart apache2
```

### 3. Application Deployment

```bash
# Create application directory
sudo mkdir -p /var/www/saas-app
sudo chown -R $USER:www-data /var/www/saas-app

# Clone repository
git clone https://github.com/yourusername/saas-php-template.git /var/www/saas-app

# Install dependencies
cd /var/www/saas-app
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Set permissions
sudo chown -R www-data:www-data /var/www/saas-app
sudo chmod -R 755 /var/www/saas-app
sudo chmod -R 777 /var/www/saas-app/database
sudo chmod -R 777 /var/www/saas-app/storage
```

### 4. Environment Configuration

```bash
# Copy environment file
cp env.example .env

# Edit production environment
nano .env
```

### 5. Database Setup

```bash
# Initialize database
php database/init.php
```

### 6. SSL Setup

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-apache

# Get SSL certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Set up auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

## Security Hardening

### 1. Firewall Configuration

```bash
# Install UFW
sudo apt install -y ufw

# Configure firewall
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow ssh
sudo ufw allow 'Apache Full'
sudo ufw --force enable

# Check status
sudo ufw status
```

### 2. PHP Security

```bash
# Configure PHP for production
sudo nano /etc/php/8.1/apache2/php.ini

# Update these settings:
# expose_php = Off
# display_errors = Off
# log_errors = On
# error_log = /var/log/php/error.log
# upload_max_filesize = 10M
# post_max_size = 10M
# memory_limit = 256M
# max_execution_time = 30

# Restart Apache
sudo systemctl restart apache2
```

### 3. Apache Security Headers

Create security configuration:

```bash
sudo nano /etc/apache2/conf-available/security.conf
```

Add:

```apache
# Security headers
Header always set X-Frame-Options DENY
Header always set X-Content-Type-Options nosniff
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:"

# Hide Apache version
ServerTokens Prod
ServerSignature Off

# Disable directory listing
Options -Indexes

# Secure cookies
Header edit Set-Cookie ^(.*)$ $1;HttpOnly;Secure;SameSite=Strict
```

```bash
# Enable security configuration
sudo a2enconf security
sudo systemctl restart apache2
```

### 4. Database Security

```bash
# Set proper permissions on database file
sudo chown www-data:www-data /var/www/saas-app/database/app.db
sudo chmod 600 /var/www/saas-app/database/app.db

# Create backup script
sudo nano /usr/local/bin/backup-db.sh
```

Add backup script:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/backups/saas-app"
DB_PATH="/var/www/saas-app/database/app.db"

mkdir -p $BACKUP_DIR
cp $DB_PATH $BACKUP_DIR/app_$DATE.db

# Keep only last 7 backups
cd $BACKUP_DIR
ls -t app_*.db | tail -n +8 | xargs -r rm

echo "Database backup completed: app_$DATE.db"
```

```bash
sudo chmod +x /usr/local/bin/backup-db.sh

# Add to crontab for daily backups
sudo crontab -e
# Add: 0 2 * * * /usr/local/bin/backup-db.sh
```

## Monitoring and Logging

### 1. Log Rotation

```bash
# Configure log rotation
sudo nano /etc/logrotate.d/saas-app
```

Add:

```
/var/www/saas-app/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
    postrotate
        systemctl reload apache2
    endscript
}
```

### 2. System Monitoring

```bash
# Install monitoring tools
sudo apt install -y htop iotop ncdu fail2ban

# Configure fail2ban for SSH protection
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

### 3. Health Checks

Create a health check endpoint:

```php
// In your routes, add:
'health' => new Route('/health', ['controller' => HealthController::class, 'action' => 'check'])
```

```php
<?php
// HealthController.php
namespace App\Controllers;

class HealthController extends BaseController
{
    public function check()
    {
        // Check database connection
        try {
            $db = Database::getInstance();
            $db->query('SELECT 1');
            $databaseStatus = 'OK';
        } catch (Exception $e) {
            $databaseStatus = 'ERROR';
        }

        // Check file permissions
        $databaseWritable = is_writable(DB_PATH) ? 'OK' : 'ERROR';

        $status = ($databaseStatus === 'OK' && $databaseWritable === 'OK') ? 200 : 500;

        return $this->json([
            'status' => $status === 200 ? 'healthy' : 'unhealthy',
            'timestamp' => date('c'),
            'checks' => [
                'database' => $databaseStatus,
                'file_permissions' => $databaseWritable
            ]
        ], $status);
    }
}
```

## Performance Optimization

### 1. PHP OPcache

```bash
# Enable OPcache
sudo nano /etc/php/8.1/apache2/php.ini

# Add/update:
# opcache.enable=1
# opcache.memory_consumption=256
# opcache.max_accelerated_files=7963
# opcache.revalidate_freq=0

# Restart Apache
sudo systemctl restart apache2
```

### 2. Apache Optimization

```bash
sudo nano /etc/apache2/mods-available/mpm_prefork.conf
```

Update:

```apache
<IfModule mpm_prefork_module>
    StartServers              2
    MinSpareServers           2
    MaxSpareServers           5
    MaxRequestWorkers        50
    MaxConnectionsPerChild  1000
</IfModule>
```

```bash
sudo systemctl restart apache2
```

### 3. Database Optimization

```sql
-- Add these indexes for better performance
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_users_role ON users(role);
CREATE INDEX IF NOT EXISTS idx_sessions_user_id ON sessions(user_id);
CREATE INDEX IF NOT EXISTS idx_sessions_expires_at ON sessions(expires_at);
```

## Backup and Recovery

### 1. Automated Backups

```bash
# Create backup script
sudo nano /usr/local/bin/full-backup.sh
```

Add:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/backups/saas-app"
SOURCE_DIR="/var/www/saas-app"

mkdir -p $BACKUP_DIR

# Backup database
cp $SOURCE_DIR/database/app.db $BACKUP_DIR/db_$DATE.db

# Backup application files (excluding node_modules, vendor)
tar -czf $BACKUP_DIR/app_$DATE.tar.gz -C $SOURCE_DIR \
    --exclude='node_modules' \
    --exclude='vendor' \
    --exclude='.git' \
    .

# Keep only last 7 backups
cd $BACKUP_DIR
ls -t db_*.db | tail -n +8 | xargs -r rm
ls -t app_*.tar.gz | tail -n +8 | xargs -r rm

echo "Full backup completed: $DATE"
```

```bash
sudo chmod +x /usr/local/bin/full-backup.sh

# Add to weekly cron
sudo crontab -e
# Add: 0 3 * * 0 /usr/local/bin/full-backup.sh
```

### 2. Restore from Backup

```bash
# Restore database
cp /var/backups/saas-app/db_20231201_030000.db /var/www/saas-app/database/app.db

# Restore application files
cd /var/www/saas-app
tar -xzf /var/backups/saas-app/app_20231201_030000.tar.gz
```

## SSL Configuration

### 1. Let's Encrypt Auto-Renewal

```bash
# Test renewal
sudo certbot renew --dry-run

# Set up auto-renewal cron (if not already done)
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

### 2. SSL Redirect

Ensure your Apache config redirects HTTP to HTTPS:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    Redirect permanent / https://yourdomain.com/
</VirtualHost>
```

## Troubleshooting

### Common Issues

1. **Permission Errors**
   ```bash
   sudo chown -R www-data:www-data /var/www/saas-app
   sudo chmod -R 755 /var/www/saas-app
   sudo chmod -R 777 /var/www/saas-app/database
   ```

2. **Database Connection Issues**
   ```bash
   # Check if database exists
   ls -la /var/www/saas-app/database/

   # Reinitialize database
   cd /var/www/saas-app
   php database/init.php
   ```

3. **SSL Issues**
   ```bash
   # Check certificate status
   sudo certbot certificates

   # Renew certificate
   sudo certbot renew
   ```

4. **Performance Issues**
   ```bash
   # Check Apache status
   sudo systemctl status apache2

   # Check PHP processes
   ps aux | grep php

   # Monitor resources
   htop
   ```

### Logs to Check

```bash
# Apache logs
sudo tail -f /var/log/apache2/saas-app-error.log
sudo tail -f /var/log/apache2/saas-app-access.log

# PHP logs
sudo tail -f /var/log/php/error.log

# Application logs (if implemented)
sudo tail -f /var/www/saas-app/logs/app.log
```

## Monitoring

### 1. Uptime Monitoring

Set up monitoring with services like:
- UptimeRobot
- Pingdom
- New Relic

### 2. Server Monitoring

```bash
# Install monitoring tools
sudo apt install -y prometheus-node-exporter

# Start monitoring
sudo systemctl enable prometheus-node-exporter
sudo systemctl start prometheus-node-exporter
```

### 3. Log Monitoring

```bash
# Install log monitoring
sudo apt install -y logwatch

# Configure daily reports
sudo nano /etc/cron.daily/logwatch
```

## Scaling

### 1. Load Balancing

For high traffic, set up load balancing:

```bash
# Install Nginx as load balancer
sudo apt install -y nginx

# Configure upstream servers
sudo nano /etc/nginx/sites-available/load-balancer
```

### 2. Database Optimization

For larger applications, consider:
- PostgreSQL instead of SQLite
- Redis for caching
- Database replication

### 3. CDN

Use a CDN for static assets:
- CloudFlare
- AWS CloudFront
- Fastly

## Maintenance

### 1. Regular Updates

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Update application
cd /var/www/saas-app
git pull origin main
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### 2. Security Updates

```bash
# Update SSL certificates
sudo certbot renew

# Update security packages
sudo unattended-upgrades
```

### 3. Performance Monitoring

Monitor key metrics:
- Response times
- Error rates
- Database query performance
- Server resource usage

## Support

For deployment issues:
1. Check the logs first
2. Verify configuration files
3. Test with a simple PHP file
4. Check network connectivity
5. Review firewall settings

Remember to regularly backup your data and test your restore procedures!
