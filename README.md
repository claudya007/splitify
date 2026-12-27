# Splitify

A web-based bill-splitting app that calculates each person's share fairly by assigned items and distributes tax, service charges, and discounts proportionally, backed by a MySQL database.

## Features
* **Itemized & Quick Split:** Split bills item-by-item with participant assignment (or split unassigned items equally) or divide a total bill evenly in Quick Split mode.
* **Tax, Service & Discounts:** Configure tax (%), service fees (flat or %), and discounts (flat or %) with proportional breakdown per person.
* **Multi-Currency Support:** Supports `IDR`, `USD`, `SGD`, and `MYR`.
* **No-Reload Updates & Dark Mode:** Updates via `fetch()` JSON calls to the PHP backend without full page reloads, complete with Bootstrap 5 light/dark mode and a summary copy button.

## Tech Stack
* **Front End:** HTML, JavaScript (`fetch()`), Bootstrap 5
* **Back End:** PHP (`api.php`, `database.php` using `mysqli`)
* **Database:** MySQL (`splitify_db` with `bills`, `people`, `items`, and `item_assignments` tables)

## Project Info
* **Course:** Web Technology 1 (Final Project)
* **Team (Group 3):** Claudya, Astrid, Luthfi, Cris
