# Project Structure — Kamdhenu ERP System (Laravel)

Complete directory and module reference for `d:\Erp-system-laravel`.

---

## 1. Tech Stack & Packages

- **Backend:** PHP (`^8.3`, running PHP 8.4), Laravel Framework (`^13.17`)
- **PDF Generation:** `barryvdh/laravel-dompdf` (`^3.1`) + custom SVG/PNG QR generator (`App\Services\QrCodeGenerator`)
- **Permissions & Audit:** `spatie/laravel-permission` (`^8.3`), `spatie/laravel-activitylog` (`^5.1`)
- **Frontend UI & Assets:** Bootstrap 5, Bootstrap Icons, Plus Jakarta Sans font, DataTables, Select2, Chart.js (served from `public/admin-assets/`), Vite (`^8.0.0`) + Tailwind CSS (`^4.0.0`)
- **Testing & Quality:** PHPUnit (`^12.5.12`), Laravel Pint (`^1.27`), Laravel Boost (`^2.10`)

---

## 2. Top-Level Directory Layout

```text
Erp-system-laravel/
├── app/                        # Core application logic (Controllers, Models, Services, Requests, etc.)
├── bootstrap/                  # Framework bootstrap & providers configuration (`app.php`, `providers.php`)
├── config/                     # App configuration (`app.php`, `auth.php`, `database.php`, `dompdf.php`, `permission.php`, `activitylog.php`, etc.)
├── database/
│   ├── factories/              # Model factories (`GodownFactory`, `ItemFactory`, `UserFactory`)
│   ├── migrations/             # Schema migrations for masters, inventory, operations, billing & notes
│   └── seeders/                # `DatabaseSeeder`, `GodownSeeder`, `ItemSampleSeeder`, `ClientSampleSeeder`
├── public/
│   └── admin-assets/           # Bundled CSS (`admin-theme.css`, `login-theme.css`), JS (`admin-theme.js`), logos & vendor libraries
├── resources/
│   ├── css/ & js/              # Vite entry CSS & JS (`app.css`, `app.js`)
│   └── views/                  # Blade templates (`auth/`, `layouts/`, `admin/`, `admin/pdf/`)
├── routes/
│   ├── web.php                 # Web authentication and `/admin` ERP routes
│   └── console.php             # Console commands schedule/closures
├── storage/                    # Logs, compiled Blade cache, framework files
├── tests/
│   ├── Feature/                # End-to-end feature tests for all ERP modules & theme checks
│   └── Unit/                   # Unit tests (`StockServiceTest`, `ExampleTest`)
├── AGENTS.md                   # Coding guidelines & Laravel Boost conventions
├── ARCHITECTURE.md             # 4-layer architectural principles guide
├── PROJECT_STRUCTURE.md        # This project directory & module guide
├── composer.json               # PHP dependencies & Composer scripts
├── package.json                # Node/Vite dev dependencies & build scripts
└── phpunit.xml                 # PHPUnit configuration
```

---

## 3. Application Layer (`app/`)

```text
app/
├── DTOs/
│   └── ItemDTO.php
├── Enums/
│   ├── AdjustmentDirection.php
│   ├── StockMovementType.php
│   └── UserStatus.php
├── Exceptions/
│   └── InsufficientStockException.php
├── Http/
│   ├── Controllers/
│   │   ├── Controller.php
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   └── Admin/
│   │       ├── BillingController.php
│   │       ├── BillingNoteController.php
│   │       ├── ClientIssueController.php
│   │       ├── ClientReceiveController.php
│   │       ├── ClientsController.php
│   │       ├── GodownController.php
│   │       ├── ItemController.php
│   │       ├── QuotationController.php
│   │       ├── StockController.php
│   │       ├── UserController.php
│   │       └── WorkOrderController.php
│   └── Requests/
│       ├── StoreUserRequest.php
│       ├── UpdateUserRequest.php
│       ├── Billing/
│       │   ├── StoreBillingNoteRequest.php
│       │   ├── StoreBillingRequest.php
│       │   └── UpdateBillingRequest.php
│       ├── ClientIssue/
│       │   └── StoreClientIssueRequest.php
│       ├── ClientReceive/
│       │   └── StoreClientReceiveRequest.php
│       ├── Clients/
│       │   ├── StoreClientRequest.php
│       │   └── UpdateClientRequest.php
│       ├── Godown/
│       │   ├── StoreGodownRequest.php
│       │   └── UpdateGodownRequest.php
│       ├── Items/
│       │   ├── StoreItemRequest.php
│       │   └── UpdateItemRequest.php
│       ├── Quotation/
│       │   ├── StoreQuotationRequest.php
│       │   └── UpdateQuotationRequest.php
│       ├── Stock/
│       │   ├── AddStockRequest.php
│       │   └── AdjustStockRequest.php
│       └── WorkOrder/
│           ├── StoreWorkOrderRequest.php
│           └── UpdateWorkOrderRequest.php
├── Models/
│   ├── BillingInvoice.php
│   ├── BillingInvoiceItem.php
│   ├── BillingNote.php
│   ├── BillingNoteItem.php
│   ├── ClientIssue.php
│   ├── ClientIssueItem.php
│   ├── ClientReceive.php
│   ├── ClientReceiveItem.php
│   ├── clients.php
│   ├── Godown.php
│   ├── Item.php
│   ├── Quotation.php
│   ├── QuotationItem.php
│   ├── StockMovement.php
│   ├── User.php
│   ├── WorkOrder.php
│   └── WorkOrderItem.php
├── Policies/
│   └── ItemPolicy.php
├── Providers/
│   ├── AppServiceProvider.php
│   └── RepositoryServiceProvider.php
├── Repositories/
│   ├── Contracts/
│   │   ├── ItemRepositoryInterface.php
│   │   └── StockMovementRepositoryInterface.php
│   └── Eloquent/
│       ├── ItemRepository.php
│       └── StockMovementRepository.php
└── Services/
    ├── ItemService.php
    ├── QrCodeGenerator.php
    └── StockService.php
```

---

## 4. Database Schema (`database/migrations/`)

| Module | Tables / Migrations | Purpose |
|---|---|---|
| **Core & Auth** | `users`, `cache`, `jobs`, `permissions`/`roles`, `activity_log`, ERP user fields | Authentication, RBAC (`manage-inventory`, etc.), activity auditing |
| **Masters** | `items` (+ `unit` default), `clients`, `godowns` | Master catalog, client addresses/GST numbers, warehouse/godown locations |
| **Inventory** | `stock_movements` | Immutable stock ledger tracking additions, adjustments, issues, and returns |
| **Quotations** | `quotations`, `quotation_items` | Pre-order pricing quotations and PDFs |
| **Work Orders** | `work_orders`, `work_order_items` (+ days/totals migration) | Client rental/project work orders (`WO-xxxx`), used when issuing materials |
| **Issue To Client** | `client_issues`, `client_issue_items` (+ `godown_id` migration) | Outward challans (`SHIxxxx`) deducting stock & linking pending work orders |
| **Receive From Client** | `client_receives`, `client_receive_items` (+ detailed fields migration) | Inward return challans linked to issued challans (supports full, 50%, partial returns & load/unload notes) |
| **Billing & Invoices** | `billing_invoices`, `billing_invoice_items` | Rental/days-wise & Receive-based GST tax invoices |
| **Credit & Debit Notes** | `billing_notes`, `billing_note_items` | Invoice-linked Credit Notes (`CN-00001`) and Debit Notes (`DN-00001`) with GST & balance controls |

---

## 5. Views & PDF Templates (`resources/views/`)

```text
resources/views/
├── welcome.blade.php
├── auth/
│   └── login.blade.php
├── layouts/
│   ├── admin.blade.php                     # Main ERP Admin shell
│   └── partials/
│       ├── navbar.blade.php
│       ├── sidebar.blade.php               # Grouped navigation (Main, Masters, Operations, Billing & Invoices, Admin)
│       ├── footer.blade.php
│       └── delete-modal.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── items/                              # index, create, edit
    ├── godowns/                            # index, create, edit
    ├── clients/                            # index, create, edit
    ├── stock/                              # index, adjust, history
    ├── quotations/                         # index, create, edit, show, partials/{actions,form}
    ├── work-orders/                        # index, create, edit, show, partials/actions
    ├── issue-to-client/                    # index, create, show, partials/modals
    ├── receive-from-client/                # index, create, show, partials/modals
    ├── billing/                            # index, create, show
    ├── billing-notes/                      # index, create, show (serves Credit Notes, Debit Notes & unified routes)
    ├── pdf/                                # A4 DomPDF templates
    │   ├── billing-invoice.blade.php
    │   ├── billing-note.blade.php
    │   ├── invoice.blade.php
    │   ├── issue-challan.blade.php
    │   ├── quotation.blade.php
    │   ├── receive-challan.blade.php
    │   └── work-order.blade.php
    ├── users/                              # index
    ├── roles/                              # index
    ├── activity-log/                       # index
    ├── settings/                           # index
    ├── customers/                          # index
    ├── inventory/                          # index
    └── orders/                             # index
```

---

## 6. Key Routes Overview (`routes/web.php`)

All ERP routes live under the authenticated `/admin` prefix (`admin.*` route names):

- **Main:** `admin.dashboard`, `admin.dashboard.alias`, `admin.inventory`
- **Masters:** `admin.items.*` (+ `toggle-status`), `admin.godowns.*`, `admin.clients.*`
- **Operations:**
  - `admin.stock.*` (`index`, `add.store`, `history`, `adjust.form`, `adjust.store`)
  - `admin.quotations.*` (+ `pdf`, `approve`, `cancel`, `activate`)
  - `admin.work-orders.*` (+ `admin.clients.work-orders`, `pdf`, `activate`)
  - `admin.issue-to-client.*` (+ `pdf`, `approve`, `send-email`)
  - `admin.receive-from-client.*` (+ `pdf`, `approve`, `send-email`, `client-stock`, `client-issues`)
- **Finance / Billing & Invoices:**
  - `admin.billing.*` (+ `generate-data`, `client-receives`, `generate-from-receive`, `pdf`, `cancel`, `cancel-zero`, `uncancel`)
  - `admin.credit-notes.*` (`index`, `create`) — dedicated Credit Note register & creation page
  - `admin.debit-notes.*` (`index`, `create`) — dedicated Debit Note register & creation page
  - `admin.billing-notes.*` (`index`, `create`, `store`, `show`, `destroy`, `pdf`, `cancel`, `uncancel`, `invoice-details`)
- **Administration:** `admin.users*` (+ `export`), `admin.roles`, `admin.settings`, `admin.activity-log` (+ `export`), `admin.orders*`, `admin.customers`

---

## 7. Automated Test Suite (`tests/`)

| Test File | Coverage |
|---|---|
| `tests/Feature/AllPagesThemeTest.php` | Smoke checks that all ERP routes return HTTP 200 with theme assets and flash scripts |
| `tests/Feature/ItemManagementTest.php` | Item CRUD & stock initialization |
| `tests/Feature/GodownManagementTest.php` | Godown CRUD & validation |
| `tests/Feature/ClientManagementTest.php` | Client CRUD & GST/address validation |
| `tests/Feature/StockMovementTest.php` | Stock additions, adjustments & ledger invariants |
| `tests/Feature/QuotationTest.php` | Quotation creation, updates & PDF |
| `tests/Feature/WorkOrderTest.php` | Work Order lifecycle, client lookup, cancel/restore & PDF |
| `tests/Feature/ClientIssueTest.php` | Outward challans, stock deduction, Work Order auto-fill & load instructions |
| `tests/Feature/ClientReceiveTest.php` | Inward return challans, partial/half returns, over-return guard & unload notes |
| `tests/Feature/BillingTest.php` | Invoices, days-wise receive billing & GST PDF |
| `tests/Feature/BillingNoteTest.php` | Credit & Debit Notes (separate & unified routes), balance guards, PDF, cancel/restore |
| `tests/Feature/FullErpWorkflowTest.php` | End-to-end ERP workflow across modules |
| `tests/Feature/UsersAndActivityLogTest.php` | User management, permissions & activity log |
| `tests/Unit/StockServiceTest.php` | Unit tests for `StockService` locking and movement calculations |
