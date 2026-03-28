<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            // Ingresos
            [
                'name' => 'Salario',
                'type' => 'income',
                'icon' => 'fa-briefcase',
                'color' => '#28a745',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Freelance',
                'type' => 'income',
                'icon' => 'fa-laptop-code',
                'color' => '#20c997',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Inversiones',
                'type' => 'income',
                'icon' => 'fa-chart-line',
                'color' => '#17a2b8',
                'created_at' => now(),
                'updated_at' => now()
            ],
            
            // Gastos
            [
                'name' => 'Alimentación',
                'type' => 'expense',
                'icon' => 'fa-utensils',
                'color' => '#dc3545',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Transporte',
                'type' => 'expense',
                'icon' => 'fa-car',
                'color' => '#fd7e14',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Vivienda',
                'type' => 'expense',
                'icon' => 'fa-home',
                'color' => '#ffc107',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Entretenimiento',
                'type' => 'expense',
                'icon' => 'fa-film',
                'color' => '#6f42c1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Salud',
                'type' => 'expense',
                'icon' => 'fa-heartbeat',
                'color' => '#e83e8c',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];
        
        DB::table('categories')->insert($categories);
    }
}