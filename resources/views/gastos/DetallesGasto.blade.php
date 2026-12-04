@extends('layouts.tailadmin')

@section('titulo', 'Detalle del Gasto')

@section('contenido')
    <h1 class="text-2xl font-bold mb-4">Detalle del Gasto</h1>

    <div class="bg-white p-6 border rounded max-w-lg">
        <p class="mb-2"><strong>Fecha:</strong> {{ $gasto->fecha->format('d/m/Y') }}</p>
        <p class="mb-2"><strong>Descripción:</strong> {{ $gasto->descripcion }}</p>
        <p class="mb-2"><strong>Monto:</strong> ${{ number_format($gasto->monto, 2) }}</p>
        <p class="mb-2"><strong>Forma de pago:</strong> {{ $gasto->forma_de_pago }}</p>

        <div class="mb-4">
            <strong>Categorías:</strong>
            @foreach ($gasto->categorias as $categoria)
                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                    {{ $categoria->nombre }}
                </span>
            @endforeach
        </div>

        <div class="mb-4">
            <strong>Imagen / Comprobante:</strong>
            @if ($imagenUrl)
                <div class="mt-2">
                    <img src="{{ $imagenUrl }}" alt="Comprobante" class="max-w-full border rounded">
                </div>
            @else
                <p class="text-gray-500">Este gasto no tiene imagen.</p>
            @endif
        </div>

        <div class="mt-4">
            <a href="{{ route('gastos.edit', $gasto) }}" class="bg-yellow-500 text-white px-4 py-2 rounded mr-2">
                Editar
            </a>
            <a href="{{ route('gastos.index') }}" class="text-gray-600">Volver</a>
        </div>
    </div>
@endsection