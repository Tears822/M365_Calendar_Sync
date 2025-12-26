# M365 Calendar Sync

Sync customer visit appointments from database to Office 365 calendars using Microsoft Graph API.

## Overview

This application automatically synchronizes customer visits from the `bc_customer_clients_visits` database table to Office 365 calendars. When an employee creates a visit record in the CRM, it automatically creates a corresponding calendar event in their M365 calendar.

## Features

- Automatic sync of visit appointments to M365 calendars
- Support for creating and updating calendar events
- Error handling and logging
- Sync status tracking
- Modular, maintainable codebase
- Cronjob support for automated syncing

## Technology Stack

- PHP 8.0+
- MySQL/MariaDB
- Medoo (Database abstraction)
- phpSPO (Microsoft 365 Graph API library)
- Composer

## Quick Start

### Installation

```bash
# Install dependencies
composer install

# Configure
cp config/config.php.example config/config.php
# Edit config/config.php with your settings

# Test database connection
php scripts/test-db-connection.php

# Test M365 authentication
php scripts/test-m365-auth.php
```

### Usage

```bash
# Manual sync
php bin/sync-calendar.php

# Set up automated sync (cronjob)
# See: SETUP.md Step 9
```

## Documentation

- **[SETUP.md](SETUP.md)** - Complete setup guide
- **[docs/user/CLIENT_INSTRUCTIONS.md](docs/user/CLIENT_INSTRUCTIONS.md)** - Instructions for IT team (Azure AD setup)
- **[docs/setup/AZURE_AD_SETUP.md](docs/setup/AZURE_AD_SETUP.md)** - Detailed Azure AD setup
- **[docs/setup/CRONJOB_SETUP.md](docs/setup/CRONJOB_SETUP.md)** - Detailed cronjob setup

## Requirements

- PHP 8.0 or higher
- MySQL/MariaDB server
- Composer
- M365 account with appropriate permissions
- Azure AD application registration

## Configuration

Edit `config/config.php` with:
- Database credentials
- M365 credentials and client ID
- User mapping (visit_client_id → email addresses)

See [SETUP.md](SETUP.md) for detailed configuration instructions.

## Project Structure

```
M365-Sync-Text/
├── bin/              # Executable scripts
├── config/           # Configuration files
├── docs/             # Documentation
├── logs/             # Log files
├── scripts/          # Utility scripts
├── src/              # Source code
└── vendor/           # Composer dependencies
```

## Support

- Check logs: `logs/sync.log`
- Review [SETUP.md](SETUP.md) for troubleshooting
- See detailed guides in `docs/` folder

