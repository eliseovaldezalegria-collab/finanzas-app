<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $currentMonth = date('m');
        $currentYear = date('Y');
        
        // Totales del mes actual
        $monthlyIncome = Transaction::incomes()->byMonth($currentMonth, $currentYear)->sum('amount');
        $monthlyExpenses = Transaction::expenses()->byMonth($currentMonth, $currentYear)->sum('amount');
        $balance = $monthlyIncome - $monthlyExpenses;
        
        // Gastos por categoría
        $expensesByCategory = Category::where('type', 'expense')
            ->with(['transactions' => function($query) use ($currentMonth, $currentYear) {
                $query->byMonth($currentMonth, $currentYear);
            }])
            ->get()
            ->map(function($category) {
                $category->total = $category->transactions->sum('amount');
                return $category;
            })
            ->filter(function($category) {
                return $category->total > 0;
            });
            
        // Últimas transacciones
        $recentTransactions = Transaction::with('category')
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();
            
        // Estadísticas de los últimos 6 meses
        $lastSixMonths = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = date('m', strtotime("-$i months"));
            $year = date('Y', strtotime("-$i months"));
            $monthName = date('M', strtotime("-$i months"));
            
            $lastSixMonths[] = [
                'month' => $monthName,
                'income' => Transaction::incomes()->byMonth($month, $year)->sum('amount'),
                'expenses' => Transaction::expenses()->byMonth($month, $year)->sum('amount')
            ];
        }
        
        return view('dashboard.index', compact(
            'monthlyIncome', 'monthlyExpenses', 'balance',
            'expensesByCategory', 'recentTransactions', 'lastSixMonths'
        ));
    }
}