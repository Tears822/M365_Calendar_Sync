# Scripts Directory

This directory contains utility scripts for setup, testing, and maintenance.

## Available Scripts

### Setup Scripts

#### `setup-database.sh`
Interactive script to set up the database and import table structure.

**Usage:**
```bash
cd scripts
chmod +x setup-database.sh
./setup-database.sh
```

This script will:
- Create the `bcApplication` database
- Optionally create a dedicated database user
- Import the table structure from `bc_customer_clients_visits.sql`

### Test Scripts

#### `test-db-connection.php`
Tests the database connection and table access.

**Usage:**
```bash
php scripts/test-db-connection.php
```

Verifies:
- Database connection works
- Table `bc_customer_clients_visits` is accessible
- Can query records

#### `test-m365-auth.php`
Tests M365 authentication and user access.

**Usage:**
```bash
php scripts/test-m365-auth.php
```

Verifies:
- M365 credentials are correct
- Authentication succeeds
- Can access user information

## Running Scripts

All scripts should be run from the project root directory:

```bash
cd /home/simon/Documents/M365-Sync-Text

# Setup database
./scripts/setup-database.sh

# Test database
php scripts/test-db-connection.php

# Test M365
php scripts/test-m365-auth.php
```

## Permissions

Make sure setup scripts are executable:
```bash
chmod +x scripts/*.sh
```

