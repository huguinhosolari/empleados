@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detalles del Empleado</h2>

    <table class="table table-bordered">
        <tr>
            <th>Nombre</th>
            <td>{{ $employee->nombre }}</td>
        </tr>
        <tr>
            <th>Estado</th>
            <td>{{ $employee->estado ? 'Activo' : 'Inactivo' }}</td>
        </tr>
        <tr>
            <th>Correo</th>
            <td>{{ $employee->correo }}</td>
        </tr>
        <tr>
            <th>Cargo</th>
            <td>{{ $employee->cargo }}</td>
        </tr>
        <tr>
            <th>Salario</th>
            <td>${{ number_format($employee->salario, 2) }}</td>
        </tr>
    </table>

    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Volver</a>
</div>