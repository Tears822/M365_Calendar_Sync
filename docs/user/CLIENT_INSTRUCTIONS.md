# Instructions for Client - Azure AD App Registration

## What We Need

To sync calendar appointments to Office 365, we need an Azure AD Application Registration with specific permissions. This is a one-time setup that your IT/admin team needs to do.

## What to Ask Your Client

You can send this to your client:

---

**Subject: Azure AD App Registration Required for Calendar Sync**

Hi [Client Name],

To complete the M365 calendar sync integration, we need an Azure AD Application registered in your tenant with the following permissions:

**Required:**
1. **Calendars.ReadWrite** - To create and update calendar events
2. **User.Read** - To read user information

**Optional:**
- **Calendars.ReadWrite.Shared** - If you need to sync to shared calendars

**After registration, please provide:**
- The **Application (client) ID** (also called "Client ID")

I can guide you through the registration process, or your IT team can follow the steps below.

---

## Detailed Steps for Client's IT Team

### Step 1: Access Azure Portal
1. Go to https://portal.azure.com
2. Sign in with an account that has Azure AD administrator rights

### Step 2: Register Application
1. Navigate to: **Azure Active Directory** (or **Microsoft Entra ID**)
2. Click **App registrations** in the left menu
3. Click **+ New registration**

### Step 3: Configure Application
- **Name**: `M365 Calendar Sync` (or your preferred name)
- **Supported account types**: Select **"Accounts in this organizational directory only (Single tenant)"**
- **Redirect URI**: Leave empty (we're using password authentication, not redirect)
- Click **Register**

### Step 4: Copy Client ID
- After registration, you'll see the **Overview** page
- Copy the **Application (client) ID**
- This is what we need - send it to us

### Step 5: Configure API Permissions
1. Click **API permissions** in the left menu
2. Click **+ Add a permission**
3. Select **Microsoft Graph**
4. Select **Delegated permissions**
5. Add these permissions:
   - Search for and select: `Calendars.ReadWrite`
   - Search for and select: `User.Read`
   - (Optional) Search for and select: `Calendars.ReadWrite.Shared`
6. Click **Add permissions**

### Step 6: Grant Admin Consent
1. Still on the **API permissions** page
2. Click the **"Grant admin consent for [Your Organization]"** button
3. Click **Yes** to confirm
4. You should see green checkmarks ✓ next to all permissions

### Step 7: Enable Public Client Flow
1. Click **Authentication** in the left menu
2. Scroll down to **Advanced settings**
3. Under **"Allow public client flows"**, toggle it to **"Yes"**
4. Click **Save** at the top

### Step 8: Provide Client ID
Send the **Application (client) ID** to your developer/integrator.

## Alternative: Quick Summary for Client

If they prefer a shorter version, you can send:

**"We need you to register an Azure AD app in your tenant with Calendars.ReadWrite and User.Read permissions, then provide us with the Application (client) ID. The app needs 'public client flows' enabled for password authentication."**

## Security Considerations for Client

**Good practices:**
- ✅ The client maintains control of their own app registration
- ✅ They can revoke access if needed
- ✅ They control which permissions are granted
- ✅ Single tenant (only their organization)

**What the app can do:**
- Create calendar events for users
- Read user information
- The app runs with the permissions of the authenticated user (not elevated admin rights)

## What Happens After Client Provides Client ID

1. We update the configuration file with the client_id
2. Test authentication
3. Test calendar event creation
4. Begin syncing appointments

## Timeline

- App registration: ~10-15 minutes (one-time setup)
- After receiving client_id: Ready to test immediately

---

**Note:** If the client already has an existing Azure AD app they want to reuse, they can add the required permissions to that app instead of creating a new one.

