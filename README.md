# Growth Contour for OpenCart 3

Connects an OpenCart store to the Growth Contour system: orders, statuses, payments, delivery, abandoned carts, catalog, reviews and customers.

- **Module version:** 2.5.0
- **OpenCart:** 3.0.x, ocStore 3.0.x
- **PHP:** 7.0 or newer, with the curl, json and mbstring extensions

## Features

| Area | What it does |
| --- | --- |
| Orders | New orders and every status change are sent to the system with products, options, discounts, payment, delivery and order source (UTM) |
| Order queue | The transfer starts after the customer receives the page. If the system is not available, the order waits in the queue and is sent again automatically |
| Statuses | Two-way, by the status maps |
| Delivery | The delivery service, city and branch are recognized for any delivery module; the rules can be edited and tested |
| Abandoned carts | Sent to the system; the customer restores the cart by a link |
| Categories, attributes | Tree, names, descriptions, SEO, images |
| Products | Texts in all languages, SEO, price, stock, brand, SKU, EAN, weight, categories, attributes, options, images |
| Reviews | Two-way, with moderation |
| Customers | Names, contacts, newsletter consent, addresses. Passwords are never transferred |
| Import into the system | The catalog of the site can be imported into the system: dry run, trial, full, with rollback |

## Installation

1. Copy the folders `admin`, `catalog` and `system` into the root of the site. The module adds its own files and does not replace files of OpenCart.
2. Admin → Extensions → Extensions → **Modules** → Growth contour → Install, then Edit.
3. On the tab **Settings** enter the **System URL**, the **System Access Token** and the **Integration ID** from the system: Settings → Integrations → your site.
4. In the system, on the page of the integration, choose **OpenCart**, version **3.0**. The module address is filled in automatically:

   `https://your-site/index.php?route=extension/module/growthcontour/receive`

   Copy the **System-to-Website Access Token** from the module into the integration.
5. Press **Save**, then check the connection.
6. On the tab **Orders** turn on the sending of orders and set the status maps.

## Updating

Copy the folders `admin`, `catalog` and `system` over the old ones, open the settings of the module and press **Save**. Settings and links between the site and the system are kept.

## Order queue

An order is written to the table `growthcontour_outbox` first and sent after the page is returned to the customer. If the system does not answer, the order is sent again after 5, 10, 20 minutes and so on, up to 12 hours between attempts, 40 attempts in total. The queue is processed by the schedulers of the module, when the system calls the site and after every successful transfer.

An order rejected because of its data (HTTP 400, 413, 422) is not repeated. Its number is shown in the diagnostics on the **Orders** tab and the reason is in the log. Correct the order and send it again by its number.

## Scheduler

Both addresses need the header `Authorization: Bearer <System-to-Website Access Token>`. Ready commands are shown in the module.

| Address | Purpose | Interval |
| --- | --- | --- |
| `index.php?route=extension/module/growthcontour/cartCron` | Abandoned carts, order queue | 10 minutes |
| `index.php?route=extension/module/growthcontour/catalogCron` | Automatic catalog exchange, order queue | 5 minutes |

Do not publish the access token.

## Catalog exchange

Tab **Catalog**. For every section choose what to create and update, how to find existing records and what to do with records that are missing from the system. Existing product options keep their IDs, so the options in customers' carts are not lost.

Recommended first run: Categories, Attributes, Products, in this order. "Delete All Website Data Before Import" removes the data of the section on the site permanently. Make a backup first.

## Files

| Path | Purpose |
| --- | --- |
| `admin/controller/extension/module/growthcontour.php`, `admin/model/extension/module/`, `admin/view/template/extension/module/` | Settings page |
| `catalog/controller/extension/module/growthcontour.php` | Addresses called by the system, scheduler, cart restore |
| `catalog/model/extension/module/growthcontour.php` | Orders, order queue, abandoned carts, catalog exchange |
| `system/library/growthcontour/delivery.php` | Detection of the delivery service and branch |

## Common errors

| What you see | Reason and solution |
| --- | --- |
| HTTP 401 in the log of the module | The system does not accept the access key of the module. Create a new key in the system and save it in the module |
| HTTP 401 when the system calls the site | The key in the integration differs from the key shown in the module, or the hosting removes the header `Authorization` |
| HTTP 403 "sync is disabled" | The section is off in the module. Turn it on and press Save |
| HTTP 404 when the system calls the site | Wrong module address. For OpenCart 3 choose version 3.0 in the integration |
| HTTP 0 | No connection: DNS, firewall, Cloudflare or SSL. Ask the hosting to allow requests to the address of the system |
| HTTP 422 for an order | The system rejected the data of the order. The reason is in the log |

## Change log

### 2.5.0

- Order queue: no order is lost while the system is not available, and the checkout does not wait for the system.
- "Send All Orders" reports the orders that the system has not accepted.
- Product options keep their IDs during the exchange.
- A customer without addresses in the system keeps the addresses on the site; empty names, phones and emails do not erase the existing ones.
- Messages of the cart restore are translated.
