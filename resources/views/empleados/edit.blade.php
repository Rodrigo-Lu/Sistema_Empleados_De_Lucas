@extends('adminlte::page')

@section('title', 'Editar Empleado')

@section('content')
<div class="container">
    <h1>Editar Empleado</h1>
    <form method="POST" action="{{ route('empleados.update', $empleado->id) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Número de Documento</label>
            <input type="text" name="numero_documento" class="form-control" value="{{ $empleado->numero_documento }}" required>
        </div>
        <div class="form-group">
            <label>Nombres y Apellidos</label>
            <input type="text" name="nombres_apellidos" class="form-control" value="{{ $empleado->nombres_apellidos }}" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Actualizar</button>
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary mt-2">Cancelar</a>
    </form>
</div>
@endsection