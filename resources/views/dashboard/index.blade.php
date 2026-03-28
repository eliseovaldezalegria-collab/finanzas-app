@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Dashboard</h1>
    
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card card-stats income-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Ingresos del Mes</h6>
                            <h3 class="mb-0 text-success">Q{{ number_format($monthlyIncome, 2) }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-arrow-up text-success fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card card-stats expense-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Gastos del Mes</h6>
                            <h3 class="mb-0 text-danger">Q{{ number_format($monthlyExpenses, 2) }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-arrow-down text-danger fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card card-stats balance-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Balance del Mes</h6>
                            <h3 class="mb-0 text-info">Q{{ number_format($balance, 2) }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="fas fa-wallet text-info fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Gastos por Categoría</h5>
                </div>
                <div class="card-body">
                    <canvas id="expensesChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Tendencia Últimos 6 Meses</h5>
                </div>
                <div class="card-body">
                    <canvas id="trendsChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5>Últimas Transacciones</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th>Monto</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->date->format('d/m/Y') }}</td>
                            <td>{{ $transaction->description }}</td>
                            <td>{{ $transaction->category->name }}</td>
                            <td class="{{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                                Q{{ number_format($transaction->amount, 2) }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaction->type == 'income' ? 'success' : 'danger' }}">
                                    {{ $transaction->type == 'income' ? 'Ingreso' : 'Gasto' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const ctxExpenses = document.getElementById('expensesChart').getContext('2d');
    new Chart(ctxExpenses, {
        type: 'pie',
        data: {
            labels: {!! json_encode($expensesByCategory->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($expensesByCategory->pluck('total')) !!},
                backgroundColor: ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#6f42c1', '#0dcaf0']
            }]
        }
    });
    
    const ctxTrends = document.getElementById('trendsChart').getContext('2d');
    new Chart(ctxTrends, {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($lastSixMonths)->pluck('month')) !!},
            datasets: [
                {
                    label: 'Ingresos',
                    data: {!! json_encode(collect($lastSixMonths)->pluck('income')) !!},
                    borderColor: '#28a745',
                    tension: 0.4
                },
                {
                    label: 'Gastos',
                    data: {!! json_encode(collect($lastSixMonths)->pluck('expenses')) !!},
                    borderColor: '#dc3545',
                    tension: 0.4
                }
            ]
        }
    });
</script>
@endpush