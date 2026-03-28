@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Resumen Anual de Presupuestos</h1>
    <div>
        <form method="GET" action="{{ route('budgets.summary') }}" class="d-flex gap-2">
            <select name="year" class="form-select">
                @for($i = date('Y')-2; $i <= date('Y')+2; $i++)
                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-chart-line"></i> Ver
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <canvas id="budgetChart" height="400"></canvas>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5>Detalle Mensual</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th>Presupuesto Total</th>
                        <th>Gastado Total</th>
                        <th>Diferencia</th>
                        <th>Cumplimiento</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($months as $month)
                    <tr>
                        <td class="fw-bold">{{ $month['month_name'] }}</td>
                        <td>Q{{ number_format($month['total_budget'], 2) }}</td>
                        <td class="text-danger">Q{{ number_format($month['total_spent'], 2) }}</td>
                        <td class="{{ $month['total_budget'] - $month['total_spent'] >= 0 ? 'text-success' : 'text-danger' }}">
                            Q{{ number_format($month['total_budget'] - $month['total_spent'], 2) }}
                        </td>
                        <td>
                            @if($month['total_budget'] > 0)
                                @php $percentage = ($month['total_spent'] / $month['total_budget']) * 100; @endphp
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-{{ $percentage >= 100 ? 'danger' : ($percentage >= 80 ? 'warning' : 'success') }}" 
                                         style="width: {{ min(100, $percentage) }}%">
                                        {{ number_format($percentage, 1) }}%
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">Sin presupuesto</span>
                            @endif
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('budgetChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(collect($months)->pluck('month_name')) !!},
            datasets: [
                {
                    label: 'Presupuesto Total',
                    data: {!! json_encode(collect($months)->pluck('total_budget')) !!},
                    backgroundColor: 'rgba(102, 126, 234, 0.5)',
                    borderColor: '#667eea',
                    borderWidth: 1
                },
                {
                    label: 'Gastado Total',
                    data: {!! json_encode(collect($months)->pluck('total_spent')) !!},
                    backgroundColor: 'rgba(220, 53, 69, 0.5)',
                    borderColor: '#dc3545',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Monto (Q)'
                    }
                }
            }
        }
    });
</script>
@endpush