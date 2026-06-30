<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->input('report_type');
        $fuelType = $request->input('fuel_type');
        $customDate = $request->input('custom_date');
        $results = null;

        // Fixed date range as per your original code
        $startDate = '2025-01-01';
        $endDate = '2025-12-31';

        if ($reportType) {
            $query = DB::table('sales');

            // Apply Fuel Filter
            if ($fuelType) {
                $query->where('fuel_type', $fuelType);
            }

            if ($reportType === 'weekly') {
                $results = $query->select(
                    DB::raw('WEEK(sale_date, 1) as week_number'),
                    DB::raw('MIN(sale_date) as week_start'),
                    DB::raw('MAX(sale_date) as week_end'),
                    DB::raw('COUNT(*) as total_sales'),
                    DB::raw('SUM(total_amount) as total_amount')
                )
                ->whereBetween('sale_date', [$startDate, $endDate])
                ->groupBy('week_number')
                ->orderBy('week_number', 'asc')
                ->get();

            } elseif ($reportType === 'monthly') {
                $results = $query->select(
                    DB::raw("DATE_FORMAT(sale_date, '%Y-%m') as month"),
                    DB::raw('COUNT(*) as total_sales'),
                    DB::raw('SUM(total_amount) as total_amount')
                )
                ->whereBetween('sale_date', [$startDate, $endDate])
                ->groupBy('month')
                ->orderBy('month', 'asc')
                ->get();

            } elseif ($reportType === 'custom' && $customDate) {
                $results = $query->whereDate('sale_date', $customDate)
                                ->orderBy('sale_date', 'asc')
                                ->get();
            }
        }

        return view('report', compact('results', 'reportType', 'fuelType', 'customDate'));
    }
}