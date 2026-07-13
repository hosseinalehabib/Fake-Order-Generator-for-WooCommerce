# WC Fake Order Generator

Generate realistic fake WooCommerce orders for **local and staging development testing**.

**Author:** [Hossein](https://hossein.uk)  
**Email:** hi@hossein.uk  
**License:** GPL-2.0-or-later

---

## Disclaimer

This plugin is intended **only** for generating test orders in development or staging environments.

- Do **not** use it on live production stores.
- Do **not** use it to create misleading, fraudulent, or abusive order data.
- The author accepts **no responsibility** for misuse of this plugin by any third party.

By installing or using this plugin, you acknowledge that you are solely responsible for how it is used on your sites.

---

## Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- WooCommerce 5.0 or higher

---

## Installation

1. Copy this folder into `wp-content/plugins/fake-order-generator` (or upload a ZIP via **Plugins → Add New → Upload Plugin**).
2. Activate **WC Fake Order Generator** in the WordPress admin.
3. Make sure WooCommerce is installed and active.
4. Ensure your store has at least one published, in-stock product.

---

## Usage

1. Go to **WooCommerce → Fake Order Generator**.
2. Set how many orders to create, the date range, status distribution, and product quantity rules.
3. Click **Generate Orders**.
4. Use **Delete Generated Orders** to remove only the orders created by this plugin (tracked during the current tracking window).

Orders are created with:

- Realistic US customer names, addresses, phones, and emails
- Random payment and shipping methods
- Configurable order statuses and date distribution
- Support for simple and variable products (variations)
- Compatibility with classic order storage and HPOS

---

## Important notes for developers

- Use this on **local / staging** sites only.
- Prefer smaller batch sizes (for example 10–25) on slower hosting.
- Generated order IDs are stored in a transient so they can be bulk-deleted later.
- Orders are marked with `created_via = fog_generator`.

---

## File structure

```
fake-order-generator/
├── wc-fake-order-generator.php   # Bootstrap / plugin headers
├── includes/
│   ├── class-fog-admin.php       # Admin UI + AJAX
│   ├── class-fog-generator.php   # Order creation engine
│   ├── class-fog-data-provider.php
│   └── views/page-generator.php
├── assets/
│   ├── css/fog-admin.css
│   └── js/fog-admin.js
├── README.md
└── LICENSE
```

---

## Support

Questions or feedback: [hi@hossein.uk](mailto:hi@hossein.uk)  
Website: [https://hossein.uk](https://hossein.uk)
