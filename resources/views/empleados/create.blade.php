@extends('adminlte::page')

@section('title', 'Nuevo Empleado')

@section('content')
<div class="container">
    <h1>Nuevo Empleado</h1>
    <form method="POST" action="{{ route('empleados.store') }}">
        @csrf
        <div class="form-group">
            <label>Número de Documento</label>
            <input type="text" name="numero_documento" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nombres y Apellidos</label>
            <input type="text" name="nombres_apellidos" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Guardar</button>
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary mt-2">Cancelar</a>
    </form>
</div>
@endsection