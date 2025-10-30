@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Agregar Nuevo Empleado</h2>

        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"  required>
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" class="form-control" id="correo" name="correo"  required>
            </div>
            <div class="mb-3">
                <label for="cargo" class="form-label">Cargo</label>
                <input type="text" class="form-control" id="cargo" name="cargo"  required>
            </div>
            <div class="mb-3">
                <label for="salario" class="form-label">Salario</label>
                <input type="number" step="0.01" class="form-control" id="salario" name="salario"  required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>