<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        
        $transactions = Transaction::with('category')
            ->byMonth($month, $year)
            ->orderBy('date', 'desc')
            ->get();
            
        $totalIncome = Transaction::incomes()->byMonth($month, $year)->sum('amount');
        $totalExpenses = Transaction::expenses()->byMonth($month, $year)->sum('amount');
        $balance = $totalIncome - $totalExpenses;
        
        return view('transactions.index', compact('transactions', 'totalIncome', 'totalExpenses', 'balance', 'month', 'year'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('transactions.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'notes' => 'nullable|string'
        ]);
        
        Transaction::create($validated);
        
        return redirect()->route('transactions.index')
            ->with('success', 'Transacción creada exitosamente');
    }
    
    public function edit(Transaction $transaction)
    {
        $categories = Category::all();
        return view('transactions.edit', compact('transaction', 'categories'));
    }
    
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'notes' => 'nullable|string'
        ]);
        
        $transaction->update($validated);
        
        return redirect()->route('transactions.index')
            ->with('success', 'Transacción actualizada exitosamente');
    }
    
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        
        return redirect()->route('transactions.index')
            ->with('success', 'Transacción eliminada exitosamente');
    }
}