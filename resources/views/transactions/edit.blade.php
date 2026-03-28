@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Transacción</h1>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="type" class="form-label">Tipo</label>
                    <select name="type" id="type" class="form-control" required>
                        <option value="income" {{ $transaction->type == 'income' ? 'selected' : '' }}>Ingreso</option>
                        <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>Gasto</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="category_id" class="form-label">Categoría</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $transaction->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <input type="text" name="description" id="description" class="form-control" value="{{ $transaction->description }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="amount" class="form-label">Monto</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="{{ $transaction->amount }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="date" class="form-label">Fecha</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ $transaction->date->format('Y-m-d') }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="notes" class="form-label">Notas</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3">{{ $transaction->notes }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar Transacción</button>
            </form>
        </div>
    </div>
@endsection