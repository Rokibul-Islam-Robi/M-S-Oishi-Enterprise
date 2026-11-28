# M/S Oishi Enterprise - Infrastructure & Engineering Web Platform

Official enterprise web portal and Content Management System (CMS) for **M/S Oishi Enterprise** — Government Contractor and Supplier in Bangladesh.

---

## 🚀 Features
- **Dynamic Hero Section:** 3 display options (Option 1: Split Slider + Video, Option 2: Full-Width Video, Option 3: Still Image & Synchronized Category Slider with Dynamic Text).
- **Interactive Project Portfolio:** Categorized civil, electromechanical, highway lighting, substation, steel structure, and specialist supply projects.
- **Equipment & Machinery Showcase:** Company-owned heavy rollers, excavators, bulldozers, dredgers, cranes, mixers, and safety PPE gear.
- **Custom Admin CMS:** Manage projects, services, sliders, hero styles, equipment, color palettes, and SEO meta tags.
- **Performance & Security:** CSRF protection, SQL injection prevention (prepared statements), asset versioning cache busting, responsive design.

---

## ☁️ Vercel Deployment Guide

### 1. Database Setup (Cloud MySQL)
Since Vercel is a serverless environment, host the MySQL database on a cloud database provider:
- **Recommended Free Cloud MySQL Providers:**
  - [TiDB Cloud](https://tidbcloud.com/) (Free Serverless Tier)
  - [Aiven](https://aiven.io/) (Free MySQL Tier)
  - [Railway](https://railway.app/)
  - [Clever Cloud](https://www.clever-cloud.com/)

**Import Database:**
Import the provided file `database/complete_production_dump.sql` into your cloud database.

### 2. Vercel Environment Variables
In your Vercel Project Settings > **Environment Variables**, add:
- `DB_HOST`: Your cloud database hostname
- `DB_PORT`: `3306` (or provider's port)
- `DB_NAME`: Your database name
- `DB_USER`: Your database username
- `DB_PASS`: Your database password

*(Alternatively, you can provide `DATABASE_URL` or `MYSQL_URL` in format `mysql://user:pass@host:port/dbname`)*

### 3. Deploy
1. Push to GitHub (`https://github.com/Rokibul-Islam-Robi/M-S-Oishi-Enterprise`).
2. Go to [vercel.com](https://vercel.com) > **Add New Project**.
3. Import this repository.
4. Framework Preset: **Other**.
5. Add the Environment Variables above and click **Deploy**!

---

## 💻 Local Development
- PHP 8.1+
- MySQL 5.7+ / 8.0+ / MariaDB
- Start local development server:
  ```bash
  php -S 127.0.0.1:8090 dev-router.php
  ```
