@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h1>Presupuestos Mensuales</h1>
    <div class="mt-2 mt-md-0">
        <form method="GET" action="{{ route('budgets.index') }}" class="d-flex gap-2">
            <select name="month" class="form-select" style="width: auto;">
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-select" style="width: auto;">
                @for($i = date('Y')-2; $i <= date('Y')+2; $i++)
                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-calendar-alt"></i> Ver
            </button>
        </form>
    </div>
</div>

<!-- Resumen -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Presupuesto Total</h6>
                <h3>Q{{ number_format($totalBudget, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6>Gastado Total</h6>
                <h3>Q{{ number_format($totalSpent, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Disponible</h6>
                <h3>Q{{ number_format($totalBudget - $totalSpent, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Formulario de presupuestos -->
<form action="{{ route('budgets.store') }}" method="POST" id="budgetForm">
    @csrf
    <input type="hidden" name="month" value="{{ $month }}">
    <input type="hidden" name="year" value="{{ $year }}">
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Definir Presupuestos por Categoría</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Presupuesto Actual (Q)</th>
                            <th>Nuevo Presupuesto (Q)</th>
                            <th>Gastado (Q)</th>
                            <th>Restante (Q)</th>
                            <th>Progreso</th>
                        </thead>
                    <tbody>
                        @foreach($budgetData as $index => $data)
                        <tr>
                            <td>
                                <i class="fas {{ $data['category']->icon }} me-2" style="color: {{ $data['category']->color }}"></i>
                                {{ $data['category']->name }}
                                <input type="hidden" name="budgets[{{ $index }}][category_id]" value="{{ $data['category']->id }}">
                             </td>
                            <td class="fw-bold text-primary">
                                Q{{ number_format($data['budget_amount'], 2) }}
                            </td>
                            <td style="width: 150px;">
                                <input type="number" 
                                       name="budgets[{{ $index }}][amount]" 
                                       class="form-control budget-input" 
                                       step="0.01"
                                       value="{{ $data['budget_amount'] > 0 ? $data['budget_amount'] : '' }}"
                                       placeholder="0.00"
                                       style="border: 2px solid #ddd;">
                            </td>
                            <td class="text-danger fw-bold">
                                Q{{ number_format($data['spent'], 2) }}
                            </td>
                            <td class="{{ $data['remaining'] >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
                                Q{{ number_format($data['remaining'], 2) }}
                            </td>
                            <td style="width: 150px;">
                                @if($data['budget_amount'] > 0)
                                    @php
                                        $percent = min(100, $data['percentage']);
                                        $color = $data['status'];
                                    @endphp
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-{{ $color }} progress-bar-striped" 
                                             style="width: {{ $percent }}%">
                                            {{ number_format($data['percentage'], 1) }}%
                                        </div>
                                    </div>
                                @else
                                    <span class="badge bg-secondary">Sin presupuesto</span>
                                @endif
                            </td>
                         </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> GUARDAR PRESUPUESTOS
            </button>
            <button type="button" class="btn btn-danger" onclick="borrarTodos()">
                <i class="fas fa-trash"></i> Borrar Todos
            </button>
        </div>
    </div>
</form>

<script>
function borrarTodos() {
    if(confirm('¿Estás seguro? Esto eliminará TODOS los presupuestos del mes actual.')) {
        document.querySelectorAll('.budget-input').forEach(input => {
            input.value = '';
        });
        document.getElementById('budgetForm').submit();
    }
}

// Confirmación antes de guardar
document.getElementById('budgetForm').addEventListener('submit', function(e) {
    let hasChanges = false;
    document.querySelectorAll('.budget-input').forEach(input => {
        if(input.value !== '') {
            hasChanges = true;
        }
    });
    if(!hasChanges) {
        if(!confirm('No has ingresado ningún presupuesto. ¿Continuar?')) {
            e.preventDefault();
        }
    }
});
</script>
@endsection