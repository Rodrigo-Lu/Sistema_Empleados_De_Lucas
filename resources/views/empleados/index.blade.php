@extends('adminlte::page')

@section('title', 'Empleados')

@section('content')
<div class="container">
    <h1>Listado de Empleados</h1>
    <a href="{{ route('empleados.create') }}" class="btn btn-primary mb-3">Nuevo Empleado</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Documento</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
        @foreach($empleados as $emp)
        <tr>
            <td>{{ $emp->numero_documento }}</td>
            <td>{{ $emp->nombres_apellidos }}</td>
            <td>
                <a href="{{ route('empleados.show', $emp->id) }}" class="btn btn-info btn-sm">PDF</a>
                <a href="{{ route('empleados.edit', $emp->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('empleados.destroy', $emp->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection 