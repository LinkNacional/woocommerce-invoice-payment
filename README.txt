=== Link Invoice Payment for WooCommerce ===
Contributors: linknacional
Donate link: https://www.linknacional.com/wordpress/plugins/
Tags: subscription, invoice, payment, recorrente, faturas
Requires at least: 6.0
Tested up to: 7.1
Stable tag: 2.14.3
Requires PHP: 8.2
License: GPL-3.0+
License URI: http://www.gnu.org/licenses/gpl-3.0.txt

Link Invoice Payment is an extension for WooCommerce, designed to simplify online billing. Whether for one-time or subscriptions (recurring invoices)

== Description ==
The **Link Invoice Payment** plugin is a powerful and free extension for **[WooCommerce](https://www.linknacional.com.br/wordpress/woocommerce/)**, designed to simplify online billing — whether for one-time or subscription (recurring) invoices. With [Link Invoice Payment](https://www.linknacional.com.br/wordpress/woocommerce/faturas/) plugin for WooCommerce, you can easily generate both **one-time** and **recurring** invoices and send them to your customers via email, WhatsApp, or social networks — complete with a secure payment link. One of its biggest advantages is the ability to offer multiple payment options to settle the invoice.

Now enhanced with even more advanced features, **Link Invoice Payment** is the perfect tool for flexible and professional invoicing in your [WooCommerce](https://www.linknacional.com.br/wordpress/woocommerce/) store.

## ✅ Key Features

- **Recurring Invoices** – Automate billing for subscriptions or regular payments  
- **Subscription-type Products** – Easily manage recurring billing cycles  
- **PDF Invoices** – Generate professional downloadable and printable invoice documents  
- **Payment Links** – Instantly share payment URLs for quick customer access  
- **Multi-currency Invoices** – Issue invoices in different currencies based on customer location  
- **Due Date Management** – Set custom due dates for each invoice  
- **Multiple or Specific Payment Methods** – Choose which payment gateways appear per invoice  
- **Multi-language Support** – Display invoices in the language preferred by your customer  
- **Partial Order Payments in [WooCommerce](https://www.linknacional.com.br/wordpress/woocommerce/)** – Allow customers to pay part of an order upfront using multiple payment methods
- **Payment Method Discount** – Set a percentage or fixed discount value for each payment type
- **Payment Method Fee** – Set a percentage or fixed value to charge an additional amount for each payment type
- **Quotes** – Create custom quotes or allow your customers to request a proposal directly on your site, fully integrated with your store's products.
- **[WooCommerce](https://www.linknacional.com.br/wordpress/woocommerce/) Donation Product Type** – Allows you to create a special "Donation" product type for receiving open-value monetary donations, where the donor defines the amount they wish to contribute.
- **Item Donation Marketplace for WooCommerce** – This feature allows your users (donors) to list items they wish to donate (e.g., a sofa, clothes, food). Other users (beneficiaries) can then browse the site and request to receive these items.
- **Dokan Integration** – Enables donations products and invoice issuing by sellers directly from the Dokan dashboard.


And much more!


**Dependencies**

Link Invoice Payment for WooCommerce plugin is dependent on WooCommerce plugin, please make sure [WooCommerce](https://www.linknacional.com.br/wordpress/woocommerce/) is installed and properly configured before starting Invoice Payment for WooCommerce installation.

*External Libraries used*
* We use the PHP external library [DOMPDF](https://github.com/dompdf/dompdf) for generating PDF invoices.
* We use PHP [QR Code encoder](https://phpqrcode.sourceforge.net/) for generating the redirect URL page.
* We use JS Library [Tailwind](https://tailwindcss.com/) for additional CSS and HTML styling.

**User instructions**

1. Search the [WordPress](https://www.linknacional.com.br/wordpress/) sidebar for 'Invoice Payment for WooCommerce';

2. In the plugin options look for 'Add invoice';

3. Fill in the customer data, currency, payment method and add the charges;

4. If you want to send the invoice to the customer's email, select the 'Send invoice to customer' option in the invoice actions;

5. Click save;

You have created your first invoice with the Invoice Payment for WooCommerce plugin.

== Installation ==

1. Look in the sidebar for the [WordPress](https://www.linknacional.com.br/wordpress/) plugins area;

2. In installed plugins look for the 'add new' option in the header;

3. Click on the 'submit plugin' option in the page title and upload the woocommerce-invoice-payment-main.zip plugin;

4. Click on the 'install now' button and then activate the installed plugin;

The Invoice Payment for WooCommerce plugin is now live and working.

== Usage ==

= Product Settings =

1. Within the product editing or creating page, enable the subscription option to configure recurring invoices.
2. Specify the frequency of invoice generation according to your preferences.

= Invoices Settings =

1. In the [WordPress](https://www.linknacional.com.br/wordpress/) sidebar, find and click on "Invoices".
2. Configure default settings such as PDF template, logo URL, footer, sender details, and text preceding the payment link.
3. To manually add an invoice, visit the "Add Invoice" page, where both standard and recurring invoices can be created.

= Manual Invoice Creation =

1. Visit the "Add Invoice" page to manually create invoices.
2. Choose between standard or recurring invoices, input necessary details, and save.

= Subscription and Invoice Lists =

1. To list subscriptions click on "Subscriptions" in the [WordPress](https://www.linknacional.com.br/wordpress/) sidebar.
2. To list invoices click on "Invoices" in the [WordPress](https://www.linknacional.com.br/wordpress/) sidebar.


== Frequently Asked Questions ==

= What is the plugin license? =

* This plugin is released under a GPL license.

= What is needed to use this plugin? =

* [WooCommerce](https://www.linknacional.com.br/wordpress/woocommerce/) version 4.0 or latter installed and active.

== Screenshots ==

1. See all generated invoices and their status.
2. See all generated subscriptions.
3. Add new invoice utilizing our convenient invoice builder.
4. Customize the settings of your invoices.
5. Customize the settings of your subscriptions.
6. Edit details of your subscription.

== Changelog ==

= 2.14.3 = *12/28/2026*
* Fix: Partial payment now requires proof of order ownership (order key) for create, cancel, replace and resume, including for guests (no longer relies on order recency or client-supplied userId).
* Fix: `resume_partial` route is no longer public and validates the order key.
* Fix: Partial payment links and buttons now send the order key.

= 2.14.2 = *12/28/2026*
* Fix: Quote approve/cancel now require the quote to belong to the current user (or a valid order key for guests), bind the nonce to the quote ID, and validate the quote status before cancelling.

= 2.14.1 = *12/14/2026*
* Fix: Restricts admin quote actions to users with manage_woocommerce, validates that the order is a quote in an allowed status and uses a dedicated nonce.

= 2.14.0 = *10/20/2026*
* Tweak: Subscriptions for variable products (per-variation interval and invoice limit).
* Tweak: Subscriptions are scheduled and charged on paid orders (processing), not only on completed ones.
* Tweak: The interval stored in the order is preserved — editing the product/variation no longer changes running subscriptions.
* Fix: Fatal error when changing the interval of a subscription whose order is not completed yet.
* Fix: Email OTP security (attempt limit, temporary lockout, hashed codes and neutral response on send).
* Tweak: Complete pt_BR translation (code and readme) and WooCommerce/WordPress links in the readme.

= 2.13.2 = *08/11/2026*
* Tweak: Increased the default OTP expiration time.
* Fix: Link to download the payment invoice in subscriptions.
* Fix: Removed the "Total" text in the pricing block.
* Fix: Line break in the invoice description in the text field.

= 2.13.1 = *07/27/2026*
* Adjustment to the partial payment link.
* Adjustment to translation variables.

= 2.13.0 = *07/21/2026*
* Refactored partial payment flow — implemented single-installment split at checkout and updated naming conventions.
* New per-product fee and discount system at checkout, featuring visual indicators based on payment method.
* General bug fixes and adjustments in the quote flow.

= 2.12.1 = *07/07/2026*
* Documentation adjustment.
* Adjustment in Dokan field validation.

= 2.12.0 = *04/10/2026*
* Added compatibility for recurring payments with Cielo.

= 2.11.0 = *03/19/2026*
* Add function to edit active subscriptions.
* Add secondary function to generate invoices if Cron is disabled.

= 2.10.2 = *06/04/2026*
* Fix donation fields interfering with variable product fields.

= 2.10.1 = *09/03/2026*
* Fix OTP css.

= 2.10.0 = *01/13/2026*
* Add configuration to set OTP code expiration time;
* Add configuration to set minimum donation value.
* Fix percentage discount calculation.

= 2.9.1 = *01/06/2026*
* Fix error in invoice product values.
* Fix quote script loading.

= 2.9.0 = *12/29/2025*
* Add OTP for user registration and login.

= 2.8.1 = *12/22/2025*
* Fix for errors found by wordfence.
* Fix in partial payments creation script.

= 2.8.0 = *12/10/2025*
* Add configuration to display "Buy via WhatsApp" button.
* Add configuration to display price alongside payment method.

= 2.7.2 = *11/12/2025*
* Add plugin images.

= 2.7.1 = *11/12/2025*
* CSS loading fix;
* Add of read-only on selected product in the invoice.

= 2.7.0 = *10/23/2025*
* Add donation product type.

= 2.6.4 = *09/30/2025*
* Fix payment gateway validation.

= 2.6.3 = *09/23/2025*
* Fix discount settings.

= 2.6.2 = *09/19/2025*
* Fix quote logic.

= 2.6.1 = *09/15/2025*
* README changes.

= 2.6.0 = *08/29/2025*
* Add quotes functionality.

= 2.5.1 = *07/23/2025*
* Add configuration to set fees or discounts for payment methods.

= 2.5.0 = *07/21/2025*
* Add configuration to set fees or discounts for payment methods.

= 2.4.3 = *07/11/2025*
* Fix for adding products to orders created with CartFlows.

= 2.4.2 = *07/03/2025*
* Fix script and CSS for partial payment.

= 2.4.1 = *07/02/2025*
* Fix partial payment script.

= 2.4.0 = *06/12/2025*
* Add partial payments for all payment methods.

= 2.3.4 = *05/29/2025*
* Fix fatal error when editing page.

= 2.3.3 = *05/27/2025*
* Update description.

= 2.3.2 = *05/27/2025*
* Update description and fixed icons.

= 2.3.1 = *05/27/2025*
* Add blueprint to the WordPress page.

= 2.3.0 = *02/14/2025*
* Add field to search for user email;
* Add hook to process subscription automatically;
* Add function to force customer registration at checkout.

= 2.2.1 = *01/31/2025*
* Compatibility fix with the "Payment Gateway Based Fees for WooCommerce" plugin;
* Updating plugin description link.

= 2.2.0 = *12/14/2024*
* Add subscription reference on the invoice page;
* Add setting to define the invoice PDF language;
* Fix cron event deletion.

= 2.0.1 = *11/18/2024*
* Bug fix for payment methods that require the order’s country.

= 2.0.0 = *12/11/2024*
* Complete refactor of class loading (PSR4);
* Fix vulnerabilities.

= 1.7.2 = *10/30/2024*
* Fix errors in PDFs with images;
* Fix translation errors.

= 1.7.1 = *04/07/2024*
* Fix line break bug in invoice extra information;
* Change text in email verification settings.

= 1.7.0 = *04/07/2024*
* Add setting to set a limit on invoices generated per subscription;
* Add card to display IDs of invoices generated by the subscription;
* Add "Subscription" column in the invoices table;
* Add configuration that allows the administrator to define the lead time for invoice generation;
* Change in PDF image setting to use the WordPress modal.

= 1.6.0 = *06/06/2024*
* Add visual feedback when clicking the download invoices button;
* Add alert on subscription creation;
* Add button to create invoice on the list invoices page;
* Add button to create subscription on the list subscriptions page;
* Fix currency listing in invoice settings;
* Fix bug when clicking on the edit invoices section;
* Fix bug in template select showing the same image;
* Fix function to add and delete cron events;
* Fix label to enable login page for invoices.

= 1.5.0 = *08/05/2024*
* Add the due date to the invoice PDF.
* Add configuration to enable and disable email verification.
* Fix PDF generation.
* Fix submenu Edit Invoice.

= 1.4.0 = *04/22/2024*
* Adjust escape variables and request methods to enhance security
* Add modal for sharing invoice link
* Add products with recurring subscriptions
* Add multiple payment methods option

= 1.3.2 = *02/14/2024*
* Substitution of echo to esc_html_e or esc_attr_e, adjust to comply with wordpress regulations

= 1.3.1 = *06/11/23*
* add cache no-store attribute to the PDF generation request

= 1.3.0 = *01/11/23*
* Add default footer setting
* Add text_before_payment_link setting
* Add setting for sender details
* Adjust existing templates to handle the new settings
* Add new template

= 1.2.1 = *10/20/23*
* Adjust to get logo with curl, adjust to work in directory installed wordpress.

= 1.2.0 = *10/18/23*
* Add PDF generation for invoices

= 1.1.4 = *07/06/23*
* Fix invoices table error when the invoice order is deleted.

= 1.1.3 = *03/14/23*
* Payment methods bug correction;

= 1.1.2 = *10/03/23*
* Bug corrections;

= 1.1.1 = *10/03/23*
* Links update;
* Setting title change;
* Addition of description;
* Dev Container configuration.

= 1.1.0 = *02/09/22*
* Implemented invoice due date;
* On invoice payment page load the defined payment method is open;
* Users with shop_manager permission can generate and edit invoices;
* Optimized JS and CSS load.

= 1.0.0 = *01/06/22*
* Plugin launch.

== Upgrade Notice ==
= 2.14.3 =
* Security fix: partial payment endpoints now require proof of order ownership and the resume_partial route is no longer public.

= 2.14.2 =
* Security fix: quote approve/cancel actions now verify quote ownership (or guest order key) and use a quote-bound nonce. Update as soon as possible.

= 2.14.1 =
* Security fix for admin quote actions (capability check, quote status validation and dedicated nonce). Update as soon as possible.

= 2.14.0 =
* Security fix for email OTP login and subscription support for variable products. Update as soon as possible.

= 2.0.0 =
* Important security fixes released in this version.

= 1.0.0 =
* Plugin launch.
