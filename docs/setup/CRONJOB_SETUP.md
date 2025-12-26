# Cronjob Setup Guide

## Overview

The cronjob automatically runs the sync script at regular intervals to sync visits from the database to M365 calendars.

## Cronjob Script

The main sync script is located at:
```
bin/sync-calendar.php
```

This script:
- Loads configuration
- Initializes the sync service
- Syncs all pending visits
- Logs results
- Returns appropriate exit codes for cron

## Installation

### Step 1: Verify Script is Executable

```bash
cd /path/to/M365-Sync-Text
chmod +x bin/sync-calendar.php
```

Verify it's executable:
```bash
ls -la bin/sync-calendar.php
```

Should show `-rwxr-xr-x` (executable permissions).

### Step 2: Test Script Manually

Before setting up cron, test the script manually:

```bash
php bin/sync-calendar.php
```

Or if executable:
```bash
./bin/sync-calendar.php
```

You should see output like:
```
Sync completed: X total, Y success, Z failed
```

Check logs:
```bash
tail -f logs/sync.log
```

### Step 3: Find PHP Path

Find the full path to PHP:

```bash
which php
```

Common paths:
- `/usr/bin/php`
- `/usr/local/bin/php`

### Step 4: Add to Crontab

Edit your crontab:
```bash
crontab -e
```

Add one of these entries (choose based on your needs):

**Run every 15 minutes:**
```bash
*/15 * * * * /usr/bin/php /home/simon/Documents/M365-Sync-Text/bin/sync-calendar.php >> /home/simon/Documents/M365-Sync-Text/logs/cron.log 2>&1
```

**Run every 30 minutes:**
```bash
*/30 * * * * /usr/bin/php /home/simon/Documents/M365-Sync-Text/bin/sync-calendar.php >> /home/simon/Documents/M365-Sync-Text/logs/cron.log 2>&1
```

**Run every hour:**
```bash
0 * * * * /usr/bin/php /home/simon/Documents/M365-Sync-Text/bin/sync-calendar.php >> /home/simon/Documents/M365-Sync-Text/logs/cron.log 2>&1
```

**Run every 5 minutes (for testing):**
```bash
*/5 * * * * /usr/bin/php /home/simon/Documents/M365-Sync-Text/bin/sync-calendar.php >> /home/simon/Documents/M365-Sync-Text/logs/cron.log 2>&1
```

### Step 5: Update Paths

Make sure to update these paths in the cron entry:
- `/usr/bin/php` → Your PHP path (from `which php`)
- `/home/simon/Documents/M365-Sync-Text` → Your project path
- `/home/simon/Documents/M365-Sync-Text/logs/cron.log` → Your log file path

### Step 6: Verify Cronjob

Check if cronjob is added:
```bash
crontab -l
```

You should see your cron entry listed.

### Step 7: Monitor Execution

Watch the cron log:
```bash
tail -f logs/cron.log
```

Or check sync logs:
```bash
tail -f logs/sync.log
```

## Cron Schedule Examples

| Schedule | Cron Expression | Description |
|----------|----------------|-------------|
| Every 5 minutes | `*/5 * * * *` | High frequency (testing) |
| Every 15 minutes | `*/15 * * * *` | Recommended default |
| Every 30 minutes | `*/30 * * * *` | Moderate frequency |
| Every hour | `0 * * * *` | Low frequency |
| Every day at 2 AM | `0 2 * * *` | Daily batch |
| Every weekday at 9 AM | `0 9 * * 1-5` | Business hours only |

## Recommended Schedule

**For production:** Every 15 minutes is usually a good balance:
- Not too frequent (avoids rate limiting)
- Not too slow (visits appear in calendar reasonably quickly)
- Handles moderate volume well

## Cronjob Command Breakdown

```
*/15 * * * * /usr/bin/php /path/to/bin/sync-calendar.php >> /path/to/logs/cron.log 2>&1
│     │ │ │ │ │                │                           │   │
│     │ │ │ │ │                │                           │   └─ Redirect stderr to stdout
│     │ │ │ │ │                │                           └───── Append output to log file
│     │ │ │ │ │                └─────────────────────────────── Script to run
│     │ │ │ │ └────────────────────────────────────────────── PHP executable
│     │ │ │ └─────────────────────────────────────────────── Day of week (0-7)
│     │ │ └──────────────────────────────────────────────── Month (1-12)
│     │ └────────────────────────────────────────────────── Day of month (1-31)
│     └──────────────────────────────────────────────────── Hour (0-23)
└────────────────────────────────────────────────────────── Minute (0-59)
```

## Environment Variables

If your cron environment is different, you might need to set environment variables:

```bash
PATH=/usr/local/bin:/usr/bin:/bin
*/15 * * * * cd /path/to/M365-Sync-Text && /usr/bin/php bin/sync-calendar.php >> logs/cron.log 2>&1
```

## Troubleshooting

### Cronjob Not Running

1. **Check cron service is running:**
   ```bash
   sudo systemctl status cron
   # or
   sudo systemctl status crond
   ```

2. **Check cron logs:**
   ```bash
   # Ubuntu/Debian
   sudo grep CRON /var/log/syslog
   
   # CentOS/RHEL
   sudo tail -f /var/log/cron
   ```

3. **Verify permissions:**
   ```bash
   ls -la bin/sync-calendar.php
   chmod +x bin/sync-calendar.php
   ```

4. **Test PHP path:**
   ```bash
   /usr/bin/php -v
   ```

### Script Runs but Fails

1. **Check cron.log:**
   ```bash
   tail -20 logs/cron.log
   ```

2. **Check sync.log:**
   ```bash
   tail -20 logs/sync.log
   ```

3. **Check file permissions:**
   ```bash
   ls -la config/config.php
   ls -la logs/
   ```

### Script Runs but No Output

1. **Check if config file exists:**
   ```bash
   ls -la config/config.php
   ```

2. **Run script manually to see errors:**
   ```bash
   php bin/sync-calendar.php
   ```

3. **Check PHP errors in logs:**
   ```bash
   tail -f logs/sync.log
   ```

### Path Issues

If you get "file not found" errors, use absolute paths in cron:

```bash
*/15 * * * * cd /absolute/path/to/M365-Sync-Text && /absolute/path/to/php bin/sync-calendar.php >> /absolute/path/to/logs/cron.log 2>&1
```

## Testing Cronjob

### Test 1: Manual Execution
```bash
php bin/sync-calendar.php
```

### Test 2: Verify Cron Syntax
Use online cron validators or check with:
```bash
crontab -l
```

### Test 3: Force Cron Execution (for testing)
```bash
# Wait for next minute and check logs
tail -f logs/cron.log
```

### Test 4: Check Cron Job History
```bash
# View last cron execution
grep CRON /var/log/syslog | tail -20
```

## Security Considerations

1. **File Permissions:**
   ```bash
   # Config file should not be world-readable
   chmod 600 config/config.php
   
   # Log files should be writable
   chmod 755 logs/
   chmod 644 logs/*.log
   ```

2. **User Context:**
   - Cron runs as the user who added it to crontab
   - Make sure that user has necessary permissions
   - Consider using a dedicated service account

## Monitoring

### Regular Monitoring
- Check logs daily for errors
- Monitor sync success/failure rates
- Watch for authentication failures
- Monitor database connection issues

### Log Rotation (Optional)

Add log rotation to prevent log files from growing too large:

Create `/etc/logrotate.d/m365-sync`:
```
/path/to/M365-Sync-Text/logs/*.log {
    daily
    rotate 7
    compress
    missingok
    notifempty
    create 0644 user group
}
```

## Exit Codes

The script returns:
- `0` - Success (all visits synced or no visits to sync)
- `1` - Error (authentication failed, database error, etc.)

Cron will log failures, but won't send email by default unless configured.

## Email Notifications (Optional)

To receive email on failures, add `MAILTO` to crontab:

```bash
MAILTO=your-email@example.com
*/15 * * * * /usr/bin/php /path/to/bin/sync-calendar.php >> /path/to/logs/cron.log 2>&1
```

## Summary

1. ✅ Make script executable: `chmod +x bin/sync-calendar.php`
2. ✅ Test manually: `php bin/sync-calendar.php`
3. ✅ Find PHP path: `which php`
4. ✅ Add to crontab: `crontab -e`
5. ✅ Monitor logs: `tail -f logs/cron.log`

The cronjob is ready to use once you have:
- ✅ Client ID configured
- ✅ User mapping configured
- ✅ Database connection working
- ✅ M365 authentication working

