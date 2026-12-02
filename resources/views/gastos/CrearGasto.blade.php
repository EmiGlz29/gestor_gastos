@extends('layouts.tailadmin')
@section('titulo', 'Registrar Gasto')
@section('contenido')
    <h1 class="text-2xl font-bold mb-4">Registrar Gasto</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gastos.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 border rounded max-w-lg">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Fecha:</label>
            <input type="date" name="fecha" value="{{ old('fecha') }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Descripción:</label>
            <input type="text" name="descripcion" value="{{ old('descripcion') }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Monto:</label>
            <input type="number" step="0.01" name="monto" value="{{ old('monto') }}" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Forma de pago:</label>
            <select name="forma_de_pago" class="w-full border p-2 rounded">
                <option value="efectivo" {{ old('forma_de_pago') == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                <option value="credito" {{ old('forma_de_pago') == 'credito' ? 'selected' : '' }}>Crédito</option>
                <option value="debito" {{ old('forma_de_pago') == 'debito' ? 'selected' : '' }}>Débito</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Categorías:</label>
            @foreach ($categorias as $categoria)
                <div>
                    <label>
                        <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                            {{ in_array($categoria->id, old('categorias', [])) ? 'checked' : '' }}>
                        {{ $categoria->nombre }}
                    </label>
                </div>
            @endforeach
        </div>

        <div class="mb-4">
            <label class="block mb-1">Imagen (opcional):</label>
            <input type="file" name="imagen" accept="image/*">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
        <a href="{{ route('gastos.index') }}" class="ml-3 text-gray-600">Cancelar</a>
    </form>
@endsection