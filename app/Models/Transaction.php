<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['category_id', 'amount', 'description', 'date', 'type', 'notes'];
    
    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function scopeIncomes($query)
    {
        return $query->where('type', 'income');
    }
    
    public function scopeExpenses($query)
    {
        return $query->where('type', 'expense');
    }
    
    public function scopeByMonth($query, $month, $year)
    {
        return $query->whereMonth('date', $month)->whereYear('date', $year);
    }
}