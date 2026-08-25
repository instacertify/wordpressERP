# WordPress ERP

Editable ERP plugin for WordPress — manage **customers**, **products / inventory**, and **invoices** from the WP admin, with optional front-end shortcodes.

## Install

1. Copy the `wordpress-erp` folder into `wp-content/plugins/`.
2. In **Plugins → Installed Plugins**, activate **WordPress ERP**.
3. Open the **ERP** menu in the admin sidebar.

## Features

- **Dashboard** — customer / product / invoice counts, paid revenue, low-stock alerts, recent invoices
- **Customers** — full create / edit / delete with search
- **Products** — SKU, pricing, cost, stock, categories; editable inventory
- **Invoices** — line items linked to products, tax, statuses (draft / sent / paid / overdue / cancelled), printable view
- **Shortcodes**
  - `[werp_invoice id="1"]` — show an invoice on any page
  - `[werp_products]` — product table (admins only)
  - `[werp_customers]` — customer table (admins only)

## Typical workflow

1. Add customers under **ERP → Customers**.
2. Add products under **ERP → Products**.
3. Create an invoice under **ERP → Invoices**, pick a customer, add line items, save.
4. Edit any record anytime from the list screens.

## Requirements

- WordPress 6.0+
- PHP 7.4+

## Database

On activation the plugin creates:

- `wp_werp_customers`
- `wp_werp_products`
- `wp_werp_invoices`
- `wp_werp_invoice_items`
