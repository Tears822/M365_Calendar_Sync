# Azure AD App Registration - Step by Step Guide

## Problem

The default client ID requires admin consent that your organization hasn't granted. You need to register your own Azure AD application.

## Solution: Register Your Own Azure AD App

### Step 1: Go to Azure Portal

1. Open browser and go to: https://portal.azure.com
2. Sign in with an account that has admin rights (or ask your admin to do this)

### Step 2: Navigate to App Registrations

1. In the Azure Portal, search for "Azure Active Directory" or "Microsoft Entra ID"
2. Click on "Azure Active Directory" (or "Microsoft Entra ID")
3. In the left menu, click "App registrations"
4. Click "+ New registration" button

### Step 3: Register the Application

Fill in the form:
- **Name**: `M365 Calendar Sync` (or any name you prefer)
- **Supported account types**: 
  - Select "Accounts in this organizational directory only (Single tenant)"
- **Redirect URI**: 
  - Platform: Leave as "Web"
  - URI: Leave empty for now (we're using password auth, not redirect)
- Click "Register" button

### Step 4: Note Your Client ID

After registration:
1. You'll be on the app's "Overview" page
2. **Copy the "Application (client) ID"** - this is your client_id
3. Save it - you'll need it for config.php

### Step 5: Configure API Permissions

1. In the left menu, click "API permissions"
2. Click "+ Add a permission"
3. Select "Microsoft Graph"
4. Select "Delegated permissions"
5. Search for and add these permissions:
   - `Calendars.ReadWrite` - To create/update calendar events
   - `User.Read` - To read user information
   - `Calendars.ReadWrite.Shared` - (Optional) For shared calendars
6. Click "Add permissions"

### Step 6: Grant Admin Consent

1. Still on the "API permissions" page
2. Click the "Grant admin consent for [Your Organization]" button
3. Click "Yes" to confirm
4. You should see green checkmarks next to all permissions

### Step 7: Enable Public Client Flow (For Password Authentication)

1. In the left menu, click "Authentication"
2. Scroll down to "Advanced settings"
3. Under "Allow public client flows", toggle it to **"Yes"**
4. Click "Save" at the top

### Step 8: Update Your Configuration

Update `config/config.php` with your new client ID:

```php
'm365' => [
    'tenant_name' => 'sivaholding.onmicrosoft.com',
    'username' => 'alex.vydrin@sivaholding.onmicrosoft.com',
    'password' => 'your_password_here',
    'client_id' => 'your-new-client-id-here'  // Paste the Application (client) ID from Step 4
],
```

### Step 9: Test

Run the test script:
```bash
php scripts/test-m365-auth.php
```

## Alternative: Ask Your Admin

If you don't have admin rights, ask your Azure AD administrator to:
1. Register the app (following steps above)
2. Grant admin consent for the API permissions
3. Give you the Application (client) ID

## Troubleshooting

### Error: "You don't have permission to register applications"

- Ask your Azure AD admin to register the app for you
- Or request "Application Developer" role from your admin

### Error: "AADSTS70011: The provided value for the input parameter 'scope' is not valid"

- Make sure you added the required API permissions in Step 5
- Verify admin consent was granted (Step 6)

### Error: "AADSTS50034: The user account does not exist"

- Check the username is correct (should be full email address)
- Verify the tenant name matches

### Still Getting Consent Errors After Registration

- Make sure "Allow public client flows" is enabled (Step 7)
- Verify admin consent was granted (green checkmarks in API permissions)
- Try logging out and back into Azure Portal

## Security Note

⚠️ **Important**: The password authentication (ROPC) flow is less secure. For production, consider:
- Using certificate-based authentication
- Or using client secret with app-only authentication
- Implementing proper secret management

However, for now, password authentication with public client flow is acceptable for getting started.

