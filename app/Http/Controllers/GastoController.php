<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreGastoRequest;
use App\Http\Requests\UpdateGastoRequest;
use App\Models\Categoria;
use App\Models\Gasto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class GastoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gastos = request()->user()->gastos()
        ->with('categoria:id,nombre')
        ->latest('fecha')
        ->latest('id')
        ->get();
        return Inertia::render('Gastos/Index', [
            'gastos' => $gastos,
        ]);
    }

    /**
     * Formulario para un registro nuevo
     */
    public function create()
    {
        return Inertia::render('Gastos/Create', [
            'categorias' => Categoria::OrderBy('nombre')->get(['nombre', 'id']),
        ]);
    }

    /**
     * Guardar un nuevo gasto.
     */
    public function store(Request $request)
    {
        $datos = $request->safe()->only([
            'fecha',
            'descripcion',
            'forma_de_pago',
            'monto',
        ]);
        
        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('gastos', 'public');
        }

        // Al crear desde $request->user()->gastos(), user_id se asigna automáticamente
        $gasto = $request->user()->gastos()->create($datos);

        // Guardar relación muchos a muchos en categoria_gasto
        $gasto->categorias()->sync($request->validated('categorias'));

        return redirect()
            ->route('gastos.index')
            ->with('success', 'Gasto registrado correctamente.');
    }

    /**
     * Muestra la información de un gasto.
     */
    public function show(Gasto $gasto)
    {
        Gate::authorize('view', $gasto);
        $gasto->load('categorias:id,nombre');
        return Inertia::render('Gastos/Show', [
            'gasto' => $gasto,
            'imagenUrl' => $gasto->imagen ? Storage::url($gasto->imagen) : null,
        ]);
    }

    /**
     * Muestra el formulario para editar un gasto.
     */
    public function edit(Gasto $gasto)
    {
        Gate::authorize('update', $gasto);

        $gasto->load('categorias:id,nombre');

        return Inertia::render('Gastos/Edit', [
            'gasto' => $gasto,
            'categorias' => Categoria::orderBy('nombre')->get(['id', 'nombre']),
            'categoriasSeleccionadas' => $gasto->categorias->pluck('id'),
            'imagenUrl' => $gasto->imagen ? '/storage/' . $gasto->imagen : null,
        ]);
    }

    /**
     * Actualiza la información de un gasto existente en el almacenamiento.
     */
    public function update(Request $request, Gasto $gasto)
    {
        $datos = $request->safe()->only([
            'fecha',
            'descripcion',
            'forma_de_pago',
            'monto',
        ]);

        if ($request->hasFile('imagen')) {
            if ($gasto->imagen) {
                Storage::disk('public')->delete($gasto->imagen);
            }

            $datos['imagen'] = $request->file('imagen')->store('gastos', 'public');
        }

        $gasto->update($datos);
        $gasto->categorias()->sync($request->validated('categorias'));

        return redirect()
            ->route('gastos.index')
            ->with('success', 'Gasto actualizado correctamente.');
    }

    /**
     * Elimina el gasto especificado del almacenamiento.
     */
    public function destroy(Gasto $gasto)
    {
        Gate::authorize('delete', $gasto);

        if ($gasto->imagen) {
            Storage::disk('public')->delete($gasto->imagen);
            $gasto->update(['imagen' => null]);
        }

        $gasto->delete();

        return redirect()
            ->route('gastos.index')
            ->with('success', 'Gasto eliminado correctamente.');
    }
}
