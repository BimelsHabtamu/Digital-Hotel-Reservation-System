# Google OAuth Setup Guide

Follow these steps to enable "Continue with Google" on LuxeStay.

---

## Step 1 — Go to Google Cloud Console

1. Open [https://console.cloud.google.com](https://console.cloud.google.com)
2. Sign in with your Gmail account (`habtamubimels@gmail.com`)

---

## Step 2 — Create a Project

1. Click the project dropdown at the top → **New Project**
2. Name it `LuxeStay` (or anything you like)
3. Click **Create**, then select the new project

---

## Step 3 — Enable the Google+ API / People API

1. Go to **APIs & Services → Library**
2. Search for **"Google People API"** → click it → click **Enable**

---

## Step 4 — Configure the OAuth Consent Screen

1. Go to **APIs & Services → OAuth consent screen**
2. Choose **External** → click **Create**
3. Fill in:
   - App name: `LuxeStay`
   - User support email: `habtamubimels@gmail.com`
   - Developer contact email: `habtamubimels@gmail.com`
4. Click **Save and Continue** through all steps (you can skip Scopes and Test Users for now)
5. Click **Back to Dashboard**

> While in **Testing** mode, only your Gmail account can log in.  
> To allow anyone, click **Publish App** → **Confirm**.

---

## Step 5 — Create OAuth Credentials

1. Go to **APIs & Services → Credentials**
2. Click **+ Create Credentials → OAuth client ID**
3. Application type: **Web application**
4. Name: `LuxeStay Web`
5. Under **Authorized redirect URIs**, click **+ Add URI** and add:
   ```
   http://localhost:8000/api/auth/google/callback
   ```
6. Click **Create**
7. A popup shows your **Client ID** and **Client Secret** — copy both

---

## Step 6 — Add to Your `.env`

Open `backend/.env` and replace the placeholder values:

```env
GOOGLE_CLIENT_ID=your-client-id-from-step-5.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-client-secret-from-step-5
GOOGLE_REDIRECT_URI=http://localhost:8000/api/auth/google/callback
```

Then clear the config cache:

```bash
php artisan config:clear
```

---

## Step 7 — Test It

1. Start your backend: `php artisan serve`
2. Start your frontend: `npm run dev`
3. Go to `http://localhost:5173/login`
4. Click **Continue with Google**
5. You'll be redirected to Google → sign in → redirected back and logged in automatically

---

## For Production

When you deploy, update the redirect URI in Google Cloud Console to your real domain:

```
https://yourdomain.com/api/auth/google/callback
```

And update your `.env`:

```env
GOOGLE_REDIRECT_URI=https://yourdomain.com/api/auth/google/callback
FRONTEND_URL=https://yourdomain.com
```
