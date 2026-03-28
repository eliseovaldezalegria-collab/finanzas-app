<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BudgetController extends Controller
{
    // Listar presupuestos
    public function index(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        
        // Obtener TODAS las categorías de gastos
        $categories = Category::where('type', 'expense')->orderBy('name')->get();
        
        // Obtener presupuestos existentes para el mes/año
        $budgets = Budget::where('month', $month)
            ->where('year', $year)
            ->get()
            ->keyBy('category_id');
        
        // Calcular gastos reales por categoría
        $expenses = Transaction::where('type', 'expense')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->get()
            ->keyBy('category_id');
        
        // Preparar datos para la vista
        $budgetData = [];
        $totalBudget = 0;
        $totalSpent = 0;
        
        foreach ($categories as $category) {
            $budget = $budgets[$category->id] ?? null;
            $spent = $expenses[$category->id]->total ?? 0;
            
            $budgetAmount = $budget ? floatval($budget->amount) : 0;
            $percentage = $budgetAmount > 0 ? ($spent / $budgetAmount) * 100 : 0;
            
            $budgetData[] = [
                'category' => $category,
                'budget' => $budget,
                'budget_amount' => $budgetAmount,
                'spent' => $spent,
                'remaining' => $budgetAmount - $spent,
                'percentage' => $percentage,
                'status' => $this->getStatus($percentage)
            ];
            
            $totalBudget += $budgetAmount;
            $totalSpent += $spent;
        }
        
        return view('budgets.index', compact('budgetData', 'month', 'year', 'totalBudget', 'totalSpent'));
    }
    
public function store(Request $request)
{
    // Guardar los datos recibidos en un log para depurar
    \Log::info('=== PRESUPUESTOS RECIBIDOS ===');
    \Log::info('Mes: ' . $request->month);
    \Log::info('Año: ' . $request->year);
    \Log::info('Datos completos:', $request->all());
    
    $month = $request->month;
    $year = $request->year;
    
    // Procesar los datos
    if ($request->has('budgets')) {
        foreach ($request->budgets as $budgetData) {
            \Log::info('Procesando categoría:', $budgetData);
            
            if (isset($budgetData['category_id'])) {
                $amount = isset($budgetData['amount']) && $budgetData['amount'] !== '' ? floatval($budgetData['amount']) : 0;
                
                if ($amount > 0) {
                    // Actualizar o crear
                    Budget::updateOrCreate(
                        [
                            'category_id' => $budgetData['category_id'],
                            'month' => $month,
                            'year' => $year,
                        ],
                        [
                            'amount' => $amount
                        ]
                    );
                    \Log::info("Guardado presupuesto para categoría {$budgetData['category_id']}: Q{$amount}");
                } else {
                    // Eliminar si es 0
                    Budget::where('category_id', $budgetData['category_id'])
                        ->where('month', $month)
                        ->where('year', $year)
                        ->delete();
                    \Log::info("Eliminado presupuesto para categoría {$budgetData['category_id']}");
                }
            }
        }
    } else {
        \Log::info('No se recibieron datos de presupuestos');
    }
    
    $total = Budget::where('month', $month)->where('year', $year)->sum('amount');
    \Log::info("Total presupuestos: Q{$total}");
    
    return redirect()->route('budgets.index', ['month' => $month, 'year' => $year])
        ->with('success', "✅ Presupuestos guardados! Total: Q" . number_format($total, 2));
}
    // Ver resumen de presupuestos
    public function summary(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        // Obtener todos los meses
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = [
                'month' => $i,
                'month_name' => $this->getMonthName($i),
                'total_budget' => Budget::where('month', $i)->where('year', $year)->sum('amount'),
                'total_spent' => Transaction::where('type', 'expense')
                    ->whereMonth('date', $i)
                    ->whereYear('date', $year)
                    ->sum('amount')
            ];
        }
        
        return view('budgets.summary', compact('months', 'year'));
    }
    
    // Determinar estado del presupuesto
    private function getStatus($percentage)
    {
        if ($percentage >= 100) return 'danger';
        if ($percentage >= 80) return 'warning';
        if ($percentage >= 50) return 'info';
        return 'success';
    }
    
    // Obtener nombre del mes
    private function getMonthName($month)
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        return $meses[$month];
    }
}