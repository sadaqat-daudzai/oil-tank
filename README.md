# حاجی بابا پطرول پمپ — Oil Tank Management System

A Laravel application for oil-tank customer accounts, sales invoices, payments, invoice-derived liabilities, expenses, expense categories, and financial reports. Pashto is the default language; administrators can enable or disable English, Pashto, and Dari from Settings.

The application includes an animated oil-terminal login experience and an oil-operations financial dashboard. Customer IDs are generated automatically. The liability center groups debt by customer, keeps received invoices visible while the customer still owes a balance, and accepts one customer-level payment that is allocated to the oldest invoices before the opening debt. The customer automatically leaves the liability center when the complete balance is received. There is no separate payment page or payment-method selection in this workflow.

All authenticated navigation, filters, pagination, and CRUD forms use AJAX. Create, View, and Edit open in a wide responsive modal with compact form spacing and no nested form scrollbar. Successful saves close the modal and refresh the current list in place. Validation remains inside the modal, while delete actions update the table without reloading the browser. Normal Laravel routes remain available as a fallback when JavaScript is unavailable.

## Requirements

- PHP 8.2+
- MySQL 8+ or MariaDB 10.6+
- Composer 2
- Node.js 20+

## Installation

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Create a MySQL database named `otms`, update the database credentials in `.env`, then run:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

To restore the included live business records after running the migrations:

```bash
mysql -u root -p otms < database/otms.sql
```

The export contains application business records. Runtime sessions, cache records, password-reset tokens, queue jobs, and `.env` secrets are intentionally excluded.

On Windows PowerShell with a restricted script policy, use `npm.cmd install` and `npm.cmd run build`.

## Default accounts

| Role | Email | Password |
|---|---|---|
| Administrator | admin@otms.test | password |
| Sales | sales@otms.test | password |
| Accountant | accountant@otms.test | password |

Change these passwords immediately for a production installation.

## Roles

- Administrator: full access, users, settings, cancellation, deletion, backup, and activity history.
- Sales: customer lookup, balances, invoice creation, printing, and invoice duplication.
- Accountant: customer lookup, payments, expenses, liabilities, reports, and exports.

Printed invoices, receipts, statements, and reports can be printed directly or saved as PDF from the browser print dialog. CSV exports open in Excel and preserve UTF-8 Pashto/Dari text.
