# Setup Guide

Complete setup instructions for M365 Calendar Sync.

## Prerequisites

- PHP 8.0 or higher
- MySQL/MariaDB server
- Composer
- M365 account with admin access (for Azure AD setup)
- Database credentials
- M365 credentials

## Step 1: Install Dependencies

```bash
cd /path/to/M365-Sync-Text
composer install
```

## Step 2: Install Database Server (if needed)

### Install MariaDB (Recommended)

```bash
sudo apt update
sudo apt install mariadb-server mariadb-client
sudo mysql_secure_installation
sudo systemctl start mariadb
sudo systemctl enable mariadb
```

### Create Database and User

```bash
sudo mysql -u root -p
```

Then run:

```sql
CREATE DATABASE bcApplication CHARACTER SET utf8 COLLATE utf8_general_ci;
CREATE USER 'your_db_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON bcApplication.* TO 'your_db_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Import Table Structure

```bash
mysql -u your_db_user -p bcApplication < bc_customer_clients_visits.sql
```

Verify:

```bash
mysql -u your_db_user -p bcApplication -e "SHOW TABLES;"
```

Should show `bc_customer_clients_visits`.

## Step 3: Create Configuration File

```bash
cp config/config.php.example config/config.php
```

Edit `config/config.php` with your settings.

## Step 4: Configure Database Connection

Update `config/config.php`:

```php
'database' => [
    'type' => 'mysql',
    'host' => 'localhost',
    'database' => 'bcApplication',
    'username' => 'your_db_user',
    'password' => 'your_secure_password',
    'charset' => 'utf8'
]
```

Test database connection:

```bash
php scripts/test-db-connection.php
```

Should show: `✓ Database connection: SUCCESS`

## Step 5: Register Azure AD Application

You need an Azure AD app registration with appropriate permissions.

### Quick Steps

1. Go to https://portal.azure.com
2. Navigate to **Azure Active Directory** → **App registrations** → **New registration**
3. Register app:
   - **Name**: `M365 Calendar Sync`
   - **Supported account types**: Single tenant
   - **Redirect URI**: Leave empty
4. Copy the **Application (client) ID**
5. Add API permissions:
   - Click **API permissions** → **Add a permission** → **Microsoft Graph** → **Delegated permissions**
   - Add: `Calendars.ReadWrite`, `User.Read`
6. Grant admin consent
7. Enable **"Allow public client flows"** in **Authentication** settings

### Detailed Instructions

For detailed step-by-step instructions with screenshots, see: `docs/setup/AZURE_AD_SETUP.md`

Or send `docs/user/CLIENT_INSTRUCTIONS.md` to your IT team.

## Step 6: Configure M365 Credentials

Update `config/config.php`:

```php
'm365' => [
    'tenant_name' => 'yourtenant.onmicrosoft.com',
    'username' => 'user@yourtenant.onmicrosoft.com',
    'password' => 'your_password',
    'client_id' => 'paste-client-id-from-step-5'
]
```

Test M365 authentication:

```bash
php scripts/test-m365-auth.php
```

Should show: `✓ Authentication: SUCCESS`

## Step 7: Configure User Mapping

Map `visit_client_id` (from database) to employee email addresses.

Update `config/config.php`:

```php
'user_mapping' => [
    1 => 'employee1@yourtenant.onmicrosoft.com',
    2 => 'employee2@yourtenant.onmicrosoft.com',
    // Add all mappings
]
```

**How to get mappings:**
- Ask client for the mapping list
- Query from another database if available
- Use a pattern if emails follow a standard format

## Step 8: Test Sync

Run a manual sync:

```bash
php bin/sync-calendar.php
```

Check logs:

```bash
tail -f logs/sync.log
```

Verify calendar events appear in M365 calendars.

## Step 9: Set Up Automated Sync (Cronjob)

For production, set up automated syncing with a cronjob.

### Quick Setup

```bash
# Make script executable
chmod +x bin/sync-calendar.php

# Find PHP path
which php

# Edit crontab
crontab -e
```

Add (adjust paths as needed):

```bash
# Run every 15 minutes
*/15 * * * * /usr/bin/php /path/to/M365-Sync-Text/bin/sync-calendar.php >> /path/to/M365-Sync-Text/logs/cron.log 2>&1
```

### Detailed Instructions

For detailed cronjob setup, troubleshooting, and best practices, see: `docs/setup/CRONJOB_SETUP.md`

## Verification Checklist

After setup, verify:

- [ ] Database connection works (`php scripts/test-db-connection.php`)
- [ ] M365 authentication works (`php scripts/test-m365-auth.php`)
- [ ] User mapping is configured
- [ ] Logs directory is writable
- [ ] Test sync creates calendar events correctly
- [ ] Cronjob is set up (if using automated sync)

## Common Issues

### "Database connection failed"

- Check credentials in config.php
- Verify database server is running
- Check database exists
- Verify user has permissions

### "M365 authentication failed"

- Verify credentials are correct
- Check if MFA requires app password
- Ensure Azure AD app is registered
- Verify client_id is correct
- Check admin consent was granted
- Verify "Allow public client flows" is enabled

### "No user email mapping found"

- Configure user_mapping in config.php
- Verify visit_client_id values match mapping keys

### "Events not appearing in calendar"

- Check logs for errors
- Verify M365 permissions are granted
- Check user email addresses are correct
- Verify visit_date is set correctly

## Configuration File Example

Complete `config/config.php` example:

```php
<?php
return [
    'database' => [
        'type' => 'mysql',
        'host' => 'localhost',
        'database' => 'bcApplication',
        'username' => 'your_db_user',
        'password' => 'your_secure_password',
        'charset' => 'utf8'
    ],
    
    'm365' => [
        'tenant_name' => 'yourtenant.onmicrosoft.com',
        'username' => 'user@yourtenant.onmicrosoft.com',
        'password' => 'your_password',
        'client_id' => 'your-azure-ad-client-id'
    ],
    
    'sync' => [
        'timezone' => 'Europe/Zurich',
        'log_file' => __DIR__ . '/../logs/sync.log',
        'log_level' => 'INFO'
    ],
    
    'user_mapping' => [
        1 => 'employee1@yourtenant.onmicrosoft.com',
        2 => 'employee2@yourtenant.onmicrosoft.com',
    ]
];
```

## Next Steps

After successful setup:

1. Monitor logs regularly (`logs/sync.log`)
2. Add more user mappings as needed
3. Adjust sync frequency if needed
4. Review and optimize as usage grows

## Support

- Check `logs/sync.log` for detailed error messages
- Review detailed guides:
  - `docs/setup/AZURE_AD_SETUP.md` - Azure AD setup details
  - `docs/setup/CRONJOB_SETUP.md` - Cronjob setup details
  - `docs/user/CLIENT_INSTRUCTIONS.md` - Instructions for IT team

