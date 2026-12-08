<?php

namespace App\Http\Controllers;

use App\Models\BillingInvoice;
use App\Models\ClientIssue;
use App\Models\ClientIssueItem;
use App\Models\ClientReceive;
use App\Models\ClientReceiveItem;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\ItemService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Display the main ERP Admin Dashboard.
     */
    public function dashboard()
    {
        // 1. Live Core Business Metrics
        $totalBilling = BillingInvoice::where('status', '!=', 'Cancelled')->sum('net_amt');
        $totalInvoicesCount = BillingInvoice::count();
        $activeInvoicesCount = BillingInvoice::where('status', 'Active')->count();

        $activeWorkOrdersCount = WorkOrder::where('status', 'Active')->count();
        $totalWorkOrdersCount = WorkOrder::count();

        $totalClientsCount = clients::count();
        $totalGodownsCount = Godown::count();
        $totalItemsCount = Item::count();
        $totalStockQty = Item::sum('current_stock');

        $totalIssuesCount = ClientIssue::count();
        $totalReceivesCount = ClientReceive::count();
        $totalIssuedItems = ClientIssueItem::sum('quantity');
        $totalReturnedItems = ClientReceiveItem::sum('quantity');

        // Formatted metrics for display
        $metrics = [
            'total_billing' => [
                'raw' => $totalBilling,
                'value' => '₹'.number_format($totalBilling, 2),
                'count' => $totalInvoicesCount,
                'subtext' => "Across {$activeInvoicesCount} active billing cycles",
            ],
            'work_orders' => [
                'value' => number_format($activeWorkOrdersCount),
                'total' => $totalWorkOrdersCount,
                'subtext' => "{$totalWorkOrdersCount} total rate contracts",
            ],
            'clients' => [
                'value' => number_format($totalClientsCount),
                'subtext' => 'Enterprise corporate contractors',
            ],
            'inventory_stock' => [
                'value' => number_format($totalStockQty, 0).' PCS',
                'subtext' => "{$totalItemsCount} catalogued SKUs across {$totalGodownsCount} yards",
            ],
            'dispatches' => [
                'issues_count' => $totalIssuesCount,
                'issued_qty' => number_format($totalIssuedItems, 0).' PCS',
                'receives_count' => $totalReceivesCount,
                'returned_qty' => number_format($totalReturnedItems, 0).' PCS',
            ],
        ];

        // 2. Recent Operations: Delivery Challans (Issues)
        $recentIssues = ClientIssue::with(['client', 'creator'])
            ->latest('date')
            ->take(5)
            ->get();

        // 3. Recent Operations: Inward Return Receipts
        $recentReceives = ClientReceive::with(['client', 'creator'])
            ->latest('date')
            ->take(5)
            ->get();

        // 4. Recent Work Orders
        $recentWorkOrders = WorkOrder::with('client')
            ->latest('date')
            ->take(5)
            ->get();

        // 5. Recent Invoices
        $recentInvoices = BillingInvoice::with('client')
            ->latest('date')
            ->take(5)
            ->get();

        // 6. Real-time Audit Trail Activities
        $recentActivities = Activity::with('causer')
            ->latest()
            ->take(6)
            ->get();

        // 7. Storage Yards / Godowns with active data
        $godownsList = Godown::where('is_active', true)
            ->withCount('clientIssues')
            ->get();

        // 8. Low / Reorder Stock Items
        $criticalStockItems = Item::where('current_stock', '<=', 100)
            ->orderBy('current_stock', 'asc')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'metrics',
            'recentIssues',
            'recentReceives',
            'recentWorkOrders',
            'recentInvoices',
            'recentActivities',
            'godownsList',
            'criticalStockItems'
        ));
    }

    /**
     * Display the ERP Inventory Management page with real database inventory.
     */
    public function inventory(Request $request, ItemService $itemService)
    {
        $filters = $request->only(['search', 'category', 'status', 'sort_by', 'sort_direction']);
        $items = $itemService->getPaginatedItems($filters, 15);
        $metrics = $itemService->getInventoryMetrics();
        $categories = ['Mechanical Parts', 'Electronics & Motors', 'Hydraulics', 'Pneumatics', 'Hardware & Fasteners', 'Sensors & Automation'];

        return view('admin.stock.index', compact('items', 'metrics', 'categories', 'filters'));
    }

    /**
     * Display the ERP Sales & Orders page.
     */
    public function orders()
    {
        $orders = [
            [
                'order_no' => 'SO-2026-0042',
                'customer' => 'Acme Industrial Corp',
                'customer_code' => 'CUST-881',
                'date' => '2026-10-17',
                'amount' => '$14,250.00',
                'tax' => '$1,282.50',
                'payment' => 'Paid',
                'status' => 'Delivered',
                'sales_rep' => 'Alex Turner',
            ],
            [
                'order_no' => 'SO-2026-0041',
                'customer' => 'Apex Logistics Ltd',
                'customer_code' => 'CUST-742',
                'date' => '2026-10-16',
                'amount' => '$8,720.50',
                'tax' => '$784.85',
                'payment' => 'Paid',
                'status' => 'In Transit',
                'sales_rep' => 'David Miller',
            ],
            [
                'order_no' => 'SO-2026-0040',
                'customer' => 'Vanguard Technologies',
                'customer_code' => 'CUST-619',
                'date' => '2026-10-15',
                'amount' => '$29,480.00',
                'tax' => '$2,653.20',
                'payment' => 'Pending',
                'status' => 'Processing',
                'sales_rep' => 'Elena Rostova',
            ],
            [
                'order_no' => 'SO-2026-0039',
                'customer' => 'Global Marine Supply',
                'customer_code' => 'CUST-403',
                'date' => '2026-10-14',
                'amount' => '$3,190.00',
                'tax' => '$287.10',
                'payment' => 'Paid',
                'status' => 'Delivered',
                'sales_rep' => 'Alex Turner',
            ],
            [
                'order_no' => 'SO-2026-0038',
                'customer' => 'Horizon Energy Systems',
                'customer_code' => 'CUST-912',
                'date' => '2026-10-12',
                'amount' => '$18,340.00',
                'tax' => '$1,650.60',
                'payment' => 'Overdue',
                'status' => 'On Hold',
                'sales_rep' => 'Marcus Vance',
            ],
        ];

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the Customers / CRM page.
     */
    public function customers()
    {
        $customers = [
            [
                'code' => 'CUST-881',
                'name' => 'Acme Industrial Corp',
                'contact_person' => 'Robert Fox',
                'email' => 'robert.fox@acmecorp.com',
                'phone' => '+1 (555) 234-8901',
                'city' => 'Chicago, IL',
                'credit_limit' => '$100,000.00',
                'balance' => '$14,250.00',
                'orders_count' => 42,
                'status' => 'Active',
            ],
            [
                'code' => 'CUST-742',
                'name' => 'Apex Logistics Ltd',
                'contact_person' => 'Jessica Chen',
                'email' => 'jessica@apexlogistics.io',
                'phone' => '+1 (555) 876-5432',
                'city' => 'Atlanta, GA',
                'credit_limit' => '$75,000.00',
                'balance' => '$8,720.50',
                'orders_count' => 29,
                'status' => 'Active',
            ],
            [
                'code' => 'CUST-619',
                'name' => 'Vanguard Technologies',
                'contact_person' => 'Michael Sterling',
                'email' => 'm.sterling@vanguardtech.com',
                'phone' => '+1 (555) 345-6789',
                'city' => 'Austin, TX',
                'credit_limit' => '$150,000.00',
                'balance' => '$29,480.00',
                'orders_count' => 64,
                'status' => 'Active',
            ],
            [
                'code' => 'CUST-403',
                'name' => 'Global Marine Supply',
                'contact_person' => 'Liam Henderson',
                'email' => 'liam@globalmarine.com',
                'phone' => '+1 (555) 901-2345',
                'city' => 'Seattle, WA',
                'credit_limit' => '$50,000.00',
                'balance' => '$0.00',
                'orders_count' => 15,
                'status' => 'Active',
            ],
            [
                'code' => 'CUST-912',
                'name' => 'Horizon Energy Systems',
                'contact_person' => 'Claire Dupont',
                'email' => 'c.dupont@horizonenergy.com',
                'phone' => '+1 (555) 432-1098',
                'city' => 'Denver, CO',
                'credit_limit' => '$80,000.00',
                'balance' => '$18,340.00',
                'orders_count' => 11,
                'status' => 'Credit Hold',
            ],
        ];

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Display System Settings.
     */
    public function settings()
    {
        return view('admin.settings.index');
    }

    /**
     * Download Commercial Tax Invoice PDF using Barryvdh\DomPDF.
     */
    public function downloadInvoice($orderNo = 'SO-2026-0042')
    {
        $order = [
            'order_no' => $orderNo,
            'customer' => 'Acme Industrial Corp',
            'customer_code' => 'CUST-881',
            'date' => '2026-10-17',
            'amount' => '$14,250.00',
            'tax' => '$1,282.50',
            'payment' => 'Paid',
            'status' => 'Delivered',
            'sales_rep' => 'Alex Turner',
        ];

        if (function_exists('activity')) {
            activity()
                ->withProperties(['order_no' => $orderNo, 'format' => 'PDF', 'ip' => request()->ip()])
                ->log("Downloaded Tax Invoice PDF for order {$orderNo}");
        }

        $pdf = Pdf::loadView('admin.pdf.invoice', compact('order'));

        return $pdf->download("invoice-{$orderNo}.pdf");
    }

    /**
     * Stream Invoice PDF for inline viewing.
     */
    public function streamInvoice($orderNo = 'SO-2026-0042')
    {
        $order = [
            'order_no' => $orderNo,
            'customer' => 'Acme Industrial Corp',
            'customer_code' => 'CUST-881',
            'date' => '2026-10-17',
            'amount' => '$14,250.00',
            'tax' => '$1,282.50',
            'payment' => 'Paid',
            'status' => 'Delivered',
            'sales_rep' => 'Alex Turner',
        ];

        $pdf = Pdf::loadView('admin.pdf.invoice', compact('order'));

        return $pdf->stream("invoice-{$orderNo}.pdf");
    }

    /**
     * Display Audit & Activity Logs using Spatie Activitylog.
     */
    public function activityLog(Request $request)
    {
        $query = Activity::with(['causer.roles'])->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('log_name', 'like', "%{$search}%")
                    ->orWhere('event', 'like', "%{$search}%")
                    ->orWhere('properties', 'like', "%{$search}%")
                    ->orWhereHasMorph('causer', [User::class], function ($userQ) use ($search) {
                        $userQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($event = $request->input('event')) {
            $query->where(function ($q) use ($event) {
                $q->where('event', $event)
                    ->orWhere('properties->type', $event);
            });
        }

        $totalEvents = Activity::count();
        $todayEvents = Activity::whereDate('created_at', today())->count();
        $distinctOperators = Activity::whereNotNull('causer_id')->distinct('causer_id')->count('causer_id');

        $activities = $query->paginate(15)->withQueryString();

        return view('admin.activity-log.index', compact('activities', 'totalEvents', 'todayEvents', 'distinctOperators'));
    }

    /**
     * Export activity logs to CSV.
     */
    public function exportActivityLog(): StreamedResponse
    {
        $logs = Activity::with(['causer'])->latest()->limit(500)->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="audit-trail-logs-'.now()->format('Y-m-d').'.csv"',
        ];

        return response()->stream(function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Sr No.', 'Timestamp', 'Operator', 'Action / Description', 'Event Type', 'Subject']);

            foreach ($logs as $index => $log) {
                $eventType = strtoupper($log->event ?: ($log->properties['type'] ?? 'RECORD'));
                $subject = $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : '—';

                fputcsv($handle, [
                    $index + 1,
                    $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '',
                    $log->causer?->name ?? 'System Automated',
                    $log->description,
                    $eventType,
                    $subject,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Display Roles & Permissions using Spatie Permission.
     */
    public function roles()
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'description' => 'Full administrative access across all ERP departments and system configs.',
                'permissions' => ['view-dashboard', 'manage-inventory', 'manage-orders', 'manage-customers', 'manage-settings', 'view-activity-log', 'manage-roles-permissions'],
                'users_count' => 1,
            ],
            [
                'name' => 'Warehouse Manager',
                'description' => 'Manage multi-facility stock adjustments, safety thresholds, and packing slips.',
                'permissions' => ['view-dashboard', 'manage-inventory', 'manage-orders'],
                'users_count' => 3,
            ],
            [
                'name' => 'Sales Executive',
                'description' => 'Create commercial quotations, client orders, and view customer records.',
                'permissions' => ['view-dashboard', 'manage-orders', 'manage-customers'],
                'users_count' => 5,
            ],
            [
                'name' => 'Accountant',
                'description' => 'Process customer payments, tax deductions, and download invoice PDFs.',
                'permissions' => ['view-dashboard', 'manage-orders', 'view-activity-log'],
                'users_count' => 2,
            ],
        ];

        $permissionMatrix = [
            [
                'name' => 'view-dashboard',
                'description' => 'Access real-time KPI metrics and executive overview graphs',
                'module' => 'Dashboard',
                'roles' => ['Super Admin', 'Warehouse Manager', 'Sales Executive', 'Accountant'],
            ],
            [
                'name' => 'manage-inventory',
                'description' => 'Create SKUs, adjust quantities, transfer stock between hubs',
                'module' => 'Inventory',
                'roles' => ['Super Admin', 'Warehouse Manager'],
            ],
            [
                'name' => 'manage-orders',
                'description' => 'Book sales orders, dispatch shipments, generate invoices',
                'module' => 'Sales & Orders',
                'roles' => ['Super Admin', 'Warehouse Manager', 'Sales Executive', 'Accountant'],
            ],
            [
                'name' => 'manage-customers',
                'description' => 'Register clients, set credit limits, view balance ledgers',
                'module' => 'CRM',
                'roles' => ['Super Admin', 'Sales Executive'],
            ],
            [
                'name' => 'manage-settings',
                'description' => 'Configure legal entity, tax rates, SMTP, and daily backups',
                'module' => 'System',
                'roles' => ['Super Admin'],
            ],
            [
                'name' => 'view-activity-log',
                'description' => 'Inspect comprehensive audit trail records and login sessions',
                'module' => 'Security & Audit',
                'roles' => ['Super Admin', 'Accountant'],
            ],
            [
                'name' => 'manage-roles-permissions',
                'description' => 'Assign capabilities and define enterprise access roles',
                'module' => 'Security & Audit',
                'roles' => ['Super Admin'],
            ],
        ];

        return view('admin.roles.index', compact('roles', 'permissionMatrix'));
    }
}
