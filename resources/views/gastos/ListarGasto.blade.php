@extends('layouts.tailadmin')

@section('titulo', 'Mis Gastos')

@section('contenido')
    <h1 class="text-2xl font-bold mb-2">Mis Gastos</h1>
    <p class="mb-4">Total gastado: <strong>${{ number_format($totalGastos, 2) }}</strong></p>
    @if (session('mensaje'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('mensaje') }}
        </div>
    @endif

    <div class="flex gap-2 mb-4">
        <a href="{{ route('gastos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Nuevo Gasto
        </a>

        <form action="{{ route('gastos.reporte') }}" method="POST">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Enviar Reporte Mensual
            </button>
        </form>
    </div>

    @if ($gastos->count() == 0)
        <p class="bg-white p-4 border rounded">No tienes gastos registrados todavía.</p>
    @else
        <table class="w-full bg-white border">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Descripción</th>
                    <th class="p-3 text-left">Categorías</th>
                    <th class="p-3 text-left">Monto</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gastos as $gasto)
                    <tr class="border-b">
                        <td class="p-3">{{ $gasto->fecha->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $gasto->descripcion }}</td>
                        <td class="p-3">
                            @foreach ($gasto->categorias as $categoria)
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                    {{ $categoria->nombre }}
                                </span>
                            @endforeach
                        </td>
                        <td class="p-3">${{ number_format($gasto->monto, 2) }}</td>
                        <td class="p-3">
                            <a href="{{ route('gastos.show', $gasto) }}" class="text-blue-600 mr-2">Ver</a>
                            <a href="{{ route('gastos.edit', $gasto) }}" class="text-yellow-600 mr-2">Editar</a>

                            <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600" onclick="return confirm('¿Seguro que quieres borrar este gasto?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection