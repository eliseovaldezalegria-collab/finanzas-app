@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Categoría</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $category->name }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="type" class="form-label">Tipo</label>
                    <select name="type" id="type" class="form-control" required>
                        <option value="income" {{ $category->type == 'income' ? 'selected' : '' }}>Ingreso</option>
                        <option value="expense" {{ $category->type == 'expense' ? 'selected' : '' }}>Gasto</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="icon" class="form-label">Icono (FontAwesome)</label>
                    <input type="text" name="icon" id="icon" class="form-control" value="{{ $category->icon }}" placeholder="fa-tag">
                </div>
                
                <div class="mb-3">
                    <label for="color" class="form-label">Color</label>
                    <input type="color" name="color" id="color" class="form-control" value="{{ $category->color }}">
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
            </form>
        </div>
    </div>
@endsection