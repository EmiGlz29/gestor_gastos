@extends('layouts.tailadmin')
@section('titulo', 'Editar Gasto')
@section('contenido')
    <h1 class="text-2xl font-bold mb-4">Editar Gasto</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gastos.update', $gasto) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 border rounded max-w-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Fecha:</label>
            <input type="date" name="fecha" value="{{ old('fecha', $gasto->fecha->format('Y-m-d')) }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Descripción:</label>
            <input type="text" name="descripcion" value="{{ old('descripcion', $gasto->descripcion) }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Monto:</label>
            <input type="number" step="0.01" name="monto" value="{{ old('monto', $gasto->monto) }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Forma de pago:</label>
            <select name="forma_de_pago" class="w-full border p-2 rounded">
                <option value="efectivo" {{ old('forma_de_pago', $gasto->forma_de_pago) == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                <option value="credito" {{ old('forma_de_pago', $gasto->forma_de_pago) == 'credito' ? 'selected' : '' }}>Crédito</option>
                <option value="debito" {{ old('forma_de_pago', $gasto->forma_de_pago) == 'debito' ? 'selected' : '' }}>Débito</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Categorías:</label>
            @foreach ($categorias as $categoria)
                <div>
                    <label>
                        <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                            {{ in_array($categoria->id, old('categorias', $categoriasSeleccionadas)) ? 'checked' : '' }}>
                        {{ $categoria->nombre }}
                    </label>
                </div>
            @endforeach
        </div>

        <div class="mb-4">
            <label class="block mb-1">Cambiar imagen (opcional):</label>

            @if ($imagenUrl)
                <div class="mb-2">
                    <img src="{{ $imagenUrl }}" alt="Comprobante actual" class="w-40 border rounded">
                </div>
            @endif

            <input type="file" name="imagen" accept="image/*">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Actualizar</button>
        <a href="{{ route('gastos.index') }}" class="ml-3 text-gray-600">Cancelar</a>
    </form>
@endsection