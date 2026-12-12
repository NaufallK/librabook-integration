<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->date('start_date');
        $endDate = $request->date('end_date');
        $status = $request->query('status');

        $loans = DB::table('loans')
            ->join('users', 'users.id', '=', 'loans.user_id')
            ->leftJoin('loan_details', 'loan_details.loan_id', '=', 'loans.id')
            ->when($startDate, fn ($query) => $query->whereDate('loans.loan_date', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('loans.loan_date', '<=', $endDate))
            ->when($status, fn ($query) => $query->where('loans.status', $status))
            ->select([
                'loans.loan_number',
                'loans.loan_date',
                'loans.status',
                'users.name as member_name',
            ])
            ->selectRaw('COALESCE(SUM(loan_details.quantity), 0) as total_quantity')
            ->groupBy('loans.id', 'loans.loan_number', 'loans.loan_date', 'loans.status', 'users.name')
            ->orderByDesc('loans.loan_date')
            ->paginate(10, ['*'], 'loan_page')
            ->withQueryString();

        $returns = DB::table('return_records')
            ->join('loan_details', 'loan_details.id', '=', 'return_records.loan_detail_id')
            ->join('loans', 'loans.id', '=', 'loan_details.loan_id')
            ->join('books', 'books.id', '=', 'loan_details.book_id')
            ->join('users', 'users.id', '=', 'return_records.officer_id')
            ->when($startDate, fn ($query) => $query->whereDate('return_records.returned_at', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('return_records.returned_at', '<=', $endDate))
            ->select([
                'return_records.returned_at',
                'return_records.quantity',
                'return_records.late_days',
                'return_records.fine_amount',
                'books.title',
                'loans.loan_number',
                'users.name as officer_name',
            ])
            ->latest('return_records.returned_at')
            ->limit(25)
            ->get();

        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m-01', loans.loan_date)"
            : "DATE_TRUNC('month', loans.loan_date)";

        $monthly = DB::table('loans')
            ->leftJoin('loan_details', 'loan_details.loan_id', '=', 'loans.id')
            ->leftJoin('return_records', 'return_records.loan_detail_id', '=', 'loan_details.id')
            ->selectRaw("{$monthExpression} as month")
            ->selectRaw('COUNT(DISTINCT loans.id) as transaction_count')
            ->selectRaw('COALESCE(SUM(loan_details.quantity), 0) as borrowed_quantity')
            ->selectRaw('COALESCE(SUM(return_records.fine_amount), 0) as total_fines')
            ->when($startDate, fn ($query) => $query->whereDate('loans.loan_date', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('loans.loan_date', '<=', $endDate))
            ->groupByRaw($monthExpression)
            ->orderByDesc('month')
            ->get();

        return view('admin.reports.index', compact(
            'loans',
            'returns',
            'monthly',
            'startDate',
            'endDate',
            'status'
        ));
    }
}
