<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function index(): Response
    {
        $driver = DB::connection()->getDriverName();
        $dateExpr = $driver === 'sqlite'
            ? "date(paid_at)"
            : 'DATE(paid_at)';

        $rows = Order::query()
            ->selectRaw("{$dateExpr} as sale_date")
            ->selectRaw('SUM(total) as revenue')
            ->selectRaw('COUNT(*) as orders_count')
            ->where('status', OrderStatus::Completed)
            ->whereNotNull('paid_at')
            ->groupByRaw($dateExpr)
            ->orderByRaw("{$dateExpr} DESC")
            ->get()
            ->map(fn ($row) => [
                'date' => $row->sale_date,
                'revenue' => (float) $row->revenue,
                'orders_count' => (int) $row->orders_count,
            ]);

        return Inertia::render('Admin/Reports/Index', [
            'rows' => $rows,
        ]);
    }
}
