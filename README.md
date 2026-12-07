# BiasharaHub

**BiasharaHub: A Web-Based System for Digital Technology Adoption and SME Performance Management**

**Brand:** Digitize. Track. Grow.  
**Swahili tagline:** Kuza Biashara Yako

## Overview

BiasharaHub is a Kenyan SME management system covering:

- digital marketing campaigns;
- M-Pesa, bank, card and cash payments;
- computerized customer, supplier, inventory, sales and expense records;
- email/SMS communication logging;
- sales growth, customer growth, profitability, efficiency and overall growth metrics;
- monthly reports and Chart.js dashboards;
- admin/owner/staff account management.

## Requirements

- XAMPP for Windows with Apache, PHP 8.1+ and MySQL/MariaDB;
- A modern browser;
- Internet access for Tailwind CSS and Chart.js CDNs;
- Optional: Composer and PHPMailer for real email delivery.

## XAMPP Installation

1. Copy the project folder to `C:\xampp12\htdocs\serah_project_2026`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`, then `database/seed.sql`.
5. Open `http://localhost/serah_project_2026/`.

The project currently uses XAMPP defaults:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `biasharahub_db`
- MySQL user: `root`
- MySQL password: empty

Production credentials should use environment variables:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`
- `MAIL_HOST`
- `MAIL_PORT`
- `MAIL_USERNAME`
- `MAIL_PASSWORD`
- `MAIL_FROM`
- `MAIL_FROM_NAME`
- `MAIL_ENCRYPTION`
- `MPESA_CONSUMER_KEY`
- `MPESA_CONSUMER_SECRET`
- `AT_API_KEY`

## Default Accounts

All seed accounts use password `Password123!`:

| Role | Email |
|---|---|
| Admin | `admin@biasharahub.co.ke` |
| Owner | `owner@biasharahub.co.ke` |
| Staff | `staff@biasharahub.co.ke` |

## Project Pages

- `/public/login.html`
- `/public/register.html`
- `/public/dashboard.html`
- `/public/marketing.html`
- `/public/payments.html`
- `/public/communication.html`
- `/public/reports.html`
- `/public/users.html`
- `/public/records/sales.html`
- `/public/records/inventory.html`
- `/public/records/customers.html`
- `/public/records/suppliers.html`
- `/public/records/expenses.html`

## Testing Authentication

1. Open the login page.
2. Sign in with `admin@biasharahub.co.ke` / `Password123!`.
3. Confirm the dashboard loads.
4. Confirm logout returns to login.
5. Confirm staff can access protected records but only admin/owner can open users.

## Testing Record Modules

1. Add, search and delete a customer.
2. Add a supplier and inventory product.
3. Set stock below the reorder level and open the inventory low-stock filter.
4. Create a sale for a product and confirm stock decreases.
5. Delete the sale and confirm stock is restored.
6. Add an expense and confirm it appears in performance calculations.

## Testing Payments and Marketing

1. Record an M-Pesa, bank, card or cash payment.
2. Use M-Pesa STK mode to create a pending simulated payment.
3. Create a campaign and verify its budget, reach, leads and revenue summary.

## Testing Communication

1. Send a test email: the system records a simulated/sent status based on mail configuration.
2. Send a test SMS with a Kenyan number such as `0712345678`.
3. Confirm the message appears in communication history.

## Testing Reports and Dashboard

1. Open the dashboard and verify the five KPI cards.
2. Verify monthly sales and profitability/expense charts.
3. Select a month and download the CSV report.
4. Use Print / Save as PDF for the printable report.

## SMTP Email Setup

Real email sending uses PHPMailer and an SMTP account. The application does not send mail through PHP's unconfigured local `mail()` function.

1. Install dependencies from the project folder with `composer install`.
2. Copy `config/local.php.example` to `config/local.php`.
3. Put your SMTP host, port, username, password/app password, sender address and encryption in `config/local.php`.
4. Ensure the sender address is authorized by the SMTP provider. For Gmail, use a Google App Password (not your normal account password); 2-Step Verification must be enabled.
5. In BiasharaHub, submit an email from Communication and check the message status. `sent` means the SMTP server accepted the message; it does not guarantee inbox delivery.

`config/local.php` is excluded from Git. Alternatively, set `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM`, `MAIL_FROM_NAME` and `MAIL_ENCRYPTION` in the Apache/PHP environment. SMTP errors are logged without exposing credentials in the API response.

Without PHPMailer and valid SMTP settings, BiasharaHub records the attempted message as `failed` and shows an actionable error. It will not report a simulated email as sent.

## Optional Daraja and Africa's Talking Configuration

Set environment variables, never commit credentials, and implement real provider calls only after registering sandbox credentials.

- M-Pesa: set `MPESA_CONSUMER_KEY` and `MPESA_CONSUMER_SECRET`; the STK endpoint is still a simulation stub until a real Daraja access token/request is added.
- Africa's Talking: set `AT_API_KEY`; SMS remains safely simulated/logged until the provider HTTP call is enabled.
- Email: run Composer and install PHPMailer, then configure the `MAIL_*` environment variables.

## Composer

From the project folder:

```powershell
cd C:\xampp12\htdocs\serah_project_2026
composer install
```

If Composer is not installed, install Composer for Windows and run the command above. PHP's `zip` extension must be enabled while Composer installs packages. SMTP email is not simulated; it reports a configuration error until PHPMailer and SMTP credentials are available.

## Security Checklist

- Passwords use `password_hash()` and `password_verify()`.
- PDO uses prepared statements and native prepared statements.
- API endpoints scope records by `business_id`.
- Login regenerates the session ID.
- CSRF tokens protect state-changing API requests.
- Server-side validation is applied.
- User-provided text is escaped on HTML pages.
- Database credentials remain environment-configurable and SQL/config files are excluded by Git rules.

## Troubleshooting

- **Database connection error:** confirm MySQL is running and import both SQL files.
- **401 unauthorized:** sign in again; sessions may have been cleared.
- **403 forbidden:** confirm the account role permits the operation.
- **403 CSRF:** refresh the page to obtain a fresh token, then retry.
- **Chart or Tailwind not loading:** confirm internet access or serve approved local assets.
- **Apache redirect issue:** confirm the project folder name exactly matches `serah_project_2026`.