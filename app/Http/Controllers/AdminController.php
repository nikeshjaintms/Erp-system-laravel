<?php

namespace App\Http\Controllers;

use App\Models\BillingInvoice;
use App\Models\BillingNote;
use App\Models\ClientIssue;
use App\Models\ClientReceive;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\ItemService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Display the main ERP Admin Dashboard.
     */
    public function dashboard(Request $request): View
    {
        $availableYears = $this->resolveAvailableYears();
        $selectedYear = $request->filled('year') ? (int) $request->input('year') : (int) now()->year;
        if (! in_array($selectedYear, $availableYears, true)) {
            $availableYears[] = $selectedYear;
            rsort($availableYears);
        }

        // 1. Live Core Business Metrics
        $totalBilling = (float) BillingInvoice::where('status', 'Active')->sum('net_amt');
        $totalInvoicesCount = BillingInvoice::count();
        $activeInvoicesCount = BillingInvoice::where('status', 'Active')->count();
        $cancelledInvoicesCount = max(0, $totalInvoicesCount - $activeInvoicesCount);

        $activeWorkOrdersCount = WorkOrder::where('status', 'Active')->count();
        $completedWorkOrdersCount = WorkOrder::where('status', 'Completed')->count();
        $totalWorkOrdersCount = WorkOrder::count();

        $totalClientsCount = clients::count();
        $activeClientsCount = clients::where(function ($query) {
            $query->whereHas('clientIssues', fn ($q) => $q->where('status', '!=', 'Cancelled'))
                ->orWhereHas('workOrders', fn ($q) => $q->where('status', 'Active'))
                ->orWhereHas('billingInvoices', fn ($q) => $q->where('status', 'Active'));
        })->count();

        $totalQuotationsCount = Quotation::count();
        $activeQuotationsCount = Quotation::whereIn('status', ['Active', 'Approved'])->count();

        $totalGodownsCount = Godown::where('is_active', true)->count();
        $totalItemsCount = Item::count();
        $activeItemsCount = Item::where('is_active', true)->count();
        $totalStockQty = (float) Item::sum('current_stock');
        $lowStockCount = Item::active()->lowStock()->count();

        $totalIssuesAllCount = ClientIssue::count();
        $activeIssuesCount = ClientIssue::where('status', '!=', 'Cancelled')->count();
        $totalReceivesAllCount = ClientReceive::count();
        $activeReceivesCount = ClientReceive::where('status', '!=', 'Cancelled')->count();

        $totalIssuedItems = (float) ClientIssue::where('status', '!=', 'Cancelled')->sum('total_quantity');
        $totalReturnedItems = (float) ClientReceive::where('status', '!=', 'Cancelled')->sum('total_quantity');

        $creditNotesCount = BillingNote::where('note_type', 'Credit Note')->where('status', 'Active')->count();
        $creditNotesTotal = (float) BillingNote::where('note_type', 'Credit Note')->where('status', 'Active')->sum('net_amt');
        $debitNotesCount = BillingNote::where('note_type', 'Debit Note')->where('status', 'Active')->count();
        $debitNotesTotal = (float) BillingNote::where('note_type', 'Debit Note')->where('status', 'Active')->sum('net_amt');

        $billingSubtext = "Across {$activeInvoicesCount} active ".($activeInvoicesCount === 1 ? 'invoice' : 'invoices');
        if ($cancelledInvoicesCount > 0) {
            $billingSubtext .= " · {$cancelledInvoicesCount} cancelled";
        }

        // Formatted metrics for display
        $metrics = [
            'total_billing' => [
                'raw' => $totalBilling,
                'value' => '₹'.number_format($totalBilling, 2),
                'count' => $totalInvoicesCount,
                'active_count' => $activeInvoicesCount,
                'cancelled_count' => $cancelledInvoicesCount,
                'subtext' => $billingSubtext,
            ],
            'work_orders' => [
                'value' => number_format($activeWorkOrdersCount),
                'total' => $totalWorkOrdersCount,
                'completed' => $completedWorkOrdersCount,
                'subtext' => "{$totalWorkOrdersCount} total rate contracts",
            ],
            'clients' => [
                'value' => number_format($totalClientsCount),
                'active_count' => $activeClientsCount,
                'subtext' => "{$activeClientsCount} active · {$totalQuotationsCount} quotations",
            ],
            'inventory_stock' => [
                'value' => number_format($totalStockQty, 0).' PCS',
                'raw' => $totalStockQty,
                'low_stock_count' => $lowStockCount,
                'subtext' => "{$activeItemsCount} active of {$totalItemsCount} SKUs · {$totalGodownsCount} yards",
            ],
            'dispatches' => [
                'issues_count' => $totalIssuesAllCount,
                'active_issues_count' => $activeIssuesCount,
                'issued_qty' => number_format($totalIssuedItems, 0).' PCS',
                'receives_count' => $totalReceivesAllCount,
                'active_receives_count' => $activeReceivesCount,
                'returned_qty' => number_format($totalReturnedItems, 0).' PCS',
            ],
            'billing_notes' => [
                'credit_count' => $creditNotesCount,
                'credit_total' => $creditNotesTotal,
                'debit_count' => $debitNotesCount,
                'debit_total' => $debitNotesTotal,
            ],
            'quotations' => [
                'total_count' => $totalQuotationsCount,
                'active_count' => $activeQuotationsCount,
            ],
        ];

        // 2. Dynamic Chart Data: Monthly Material Flow & Billing Revenue
        $chartData = $this->buildMonthlyAnalytics($selectedYear);

        // 3. Dynamic Godowns Allocation & Operations Analytics
        $godownAnalytics = $this->buildGodownsAnalytics($totalStockQty);
        $godownsList = $godownAnalytics['godowns'];
        $godownChartData = $godownAnalytics['chart'];

        // 4. Recent Operations: Delivery Challans (Issues)
        $recentIssues = ClientIssue::with(['client', 'creator', 'godownFacility'])
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // 5. Recent Operations: Inward Return Receipts
        $recentReceives = ClientReceive::with(['client', 'creator', 'godownRecord'])
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // 6. Recent Work Orders
        $recentWorkOrders = WorkOrder::with(['client', 'items'])
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // 7. Recent Invoices
        $recentInvoices = BillingInvoice::with('client')
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // 8. Recent Quotations
        $recentQuotations = Quotation::with('client')
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // 9. Real-time Audit Trail Activities
        $recentActivities = Activity::with('causer')
            ->latest()
            ->take(6)
            ->get();

        // 10. Low / Reorder Stock Items
        $criticalStockItems = Item::active()
            ->lowStock()
            ->orderBy('current_stock', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'availableYears',
            'selectedYear',
            'metrics',
            'chartData',
            'godownsList',
            'godownChartData',
            'recentIssues',
            'recentReceives',
            'recentWorkOrders',
            'recentInvoices',
            'recentQuotations',
            'recentActivities',
            'criticalStockItems'
        ));
    }

    /**
     * Collect distinct years present across operational and billing tables.
     *
     * @return list<int>
     */
    private function resolveAvailableYears(): array
    {
        $driver = DB::connection()->getDriverName();
        $yearExpr = $driver === 'sqlite' ? "CAST(strftime('%Y', date) AS INTEGER)" : 'YEAR(date)';

        $years = collect([(int) now()->year]);

        foreach (['client_issues', 'client_receives', 'billing_invoices'] as $table) {
            $tableYears = DB::table($table)
                ->whereNotNull('date')
                ->selectRaw("DISTINCT {$yearExpr} as yr")
                ->pluck('yr')
                ->map(fn ($yr) => (int) $yr)
                ->filter(fn (int $yr) => $yr > 1900);

            $years = $years->merge($tableYears);
        }

        return $years->unique()->sortDesc()->values()->all();
    }

    /**
     * Build 12-month material dispatch, return, and billing analytics for the given year.
     *
     * @return array{
     *     year: int,
     *     labels: list<string>,
     *     issued: list<float>,
     *     returned: list<float>,
     *     billing: list<float>,
     *     year_issued_total: float,
     *     year_returned_total: float,
     *     year_billing_total: float,
     *     has_movement_data: bool,
     *     has_billing_data: bool
     * }
     */
    private function buildMonthlyAnalytics(int $year): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $issuedBuckets = array_fill(1, 12, 0.0);
        $returnedBuckets = array_fill(1, 12, 0.0);
        $billingBuckets = array_fill(1, 12, 0.0);

        $issues = ClientIssue::where('status', '!=', 'Cancelled')
            ->whereYear('date', $year)
            ->get(['date', 'total_quantity']);

        foreach ($issues as $issue) {
            if ($issue->date) {
                $issuedBuckets[(int) $issue->date->month] += (float) $issue->total_quantity;
            }
        }

        $receives = ClientReceive::where('status', '!=', 'Cancelled')
            ->whereYear('date', $year)
            ->get(['date', 'total_quantity']);

        foreach ($receives as $receive) {
            if ($receive->date) {
                $returnedBuckets[(int) $receive->date->month] += (float) $receive->total_quantity;
            }
        }

        $invoices = BillingInvoice::where('status', 'Active')
            ->whereYear('date', $year)
            ->get(['date', 'net_amt']);

        foreach ($invoices as $invoice) {
            if ($invoice->date) {
                $billingBuckets[(int) $invoice->date->month] += (float) $invoice->net_amt;
            }
        }

        $issued = array_map(fn (float $val) => round($val, 2), array_values($issuedBuckets));
        $returned = array_map(fn (float $val) => round($val, 2), array_values($returnedBuckets));
        $billing = array_map(fn (float $val) => round($val, 2), array_values($billingBuckets));

        $yearIssuedTotal = round(array_sum($issued), 2);
        $yearReturnedTotal = round(array_sum($returned), 2);
        $yearBillingTotal = round(array_sum($billing), 2);

        return [
            'year' => $year,
            'labels' => $labels,
            'issued' => $issued,
            'returned' => $returned,
            'billing' => $billing,
            'year_issued_total' => $yearIssuedTotal,
            'year_returned_total' => $yearReturnedTotal,
            'year_billing_total' => $yearBillingTotal,
            'has_movement_data' => ($yearIssuedTotal > 0 || $yearReturnedTotal > 0),
            'has_billing_data' => $yearBillingTotal > 0,
        ];
    }

    /**
     * Build dynamic storage yard stock & operational activity breakdown per active godown.
     *
     * @return array{
     *     godowns: Collection<int, Godown>,
     *     chart: array{
     *         labels: list<string>,
     *         values: list<float>,
     *         colors: list<string>,
     *         mode: string,
     *         unit: string,
     *         has_data: bool,
     *         unallocated_stock: float
     *     }
     * }
     */
    private function buildGodownsAnalytics(float $totalGlobalStock): array
    {
        $palette = ['#264294', '#009fe3', '#f59e0b', '#10b981', '#8b5cf6', '#ef4444', '#14b8a6', '#ec4899'];

        $godowns = Godown::where('is_active', true)
            ->withSum('itemStocks', 'current_stock')
            ->withCount([
                'clientIssues as active_issues_count' => fn ($q) => $q->where('status', '!=', 'Cancelled'),
                'clientReceives as active_receives_count' => fn ($q) => $q->where('status', '!=', 'Cancelled'),
                'billingInvoices as active_invoices_count' => fn ($q) => $q->where('status', 'Active'),
            ])
            ->orderBy('id')
            ->get();

        $totalGodownStock = (float) $godowns->sum(fn (Godown $godown) => (float) ($godown->item_stocks_sum_current_stock ?? 0));
        $mode = $totalGodownStock > 0 ? 'stock' : 'operations';
        $unit = $mode === 'stock' ? 'PCS' : 'Ops';

        $labels = [];
        $values = [];
        $colors = [];

        foreach ($godowns as $index => $godown) {
            $color = $palette[$index % count($palette)];
            $stockQty = round((float) ($godown->item_stocks_sum_current_stock ?? 0), 2);
            $opsCount = (int) $godown->active_issues_count + (int) $godown->active_receives_count + (int) $godown->active_invoices_count;
            $metricValue = $mode === 'stock' ? $stockQty : (float) $opsCount;

            $godown->setAttribute('dashboard_color', $color);
            $godown->setAttribute('dashboard_stock_qty', $stockQty);
            $godown->setAttribute('dashboard_ops_count', $opsCount);
            $godown->setAttribute('dashboard_metric_value', $metricValue);

            $labels[] = $godown->city ? "{$godown->name} ({$godown->city})" : $godown->name;
            $values[] = $metricValue;
            $colors[] = $color;
        }

        $unallocatedStock = $mode === 'stock'
            ? max(0.0, round($totalGlobalStock - $totalGodownStock, 2))
            : 0.0;

        return [
            'godowns' => $godowns,
            'chart' => [
                'labels' => $labels,
                'values' => $values,
                'colors' => $colors,
                'mode' => $mode,
                'unit' => $unit,
                'has_data' => array_sum($values) > 0,
                'unallocated_stock' => $unallocatedStock,
            ],
        ];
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
