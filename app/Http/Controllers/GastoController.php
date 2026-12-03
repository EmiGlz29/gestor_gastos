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
use Illuminate\View\View;
use App\Mail\ReporteMensualGastos;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class GastoController extends Controller
{
    public function index(Request $request): View
    {
        $gastos = $request->user()
            ->gastos()->with('categorias:id,nombre')->latest('fecha')->latest('id')->get();
        return view('gastos.ListarGasto', [
            'gastos' => $gastos,
            'totalGastos' => $gastos->sum('monto'),
        ]);
    }

    public function create(): View
    {
        return view('gastos.CrearGasto', [
            'categorias' => Categoria::orderBy('nombre')->get(['id', 'nombre']),
        ]);
    }

    public function store(StoreGastoRequest $request): RedirectResponse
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
        $gasto = $request->user()->gastos()->create($datos);
        $gasto->categorias()->sync($request->validated('categorias'));
        return redirect()
            ->route('gastos.index')->with('success', 'Gasto registrado correctamente.');
    }

    public function show(Gasto $gasto): View
    {
        Gate::authorize('view', $gasto);
        $gasto->load('categorias:id,nombre');
        return view('gastos.DetallesGasto', [
            'gasto' => $gasto,
            'imagenUrl' => $gasto->imagen ? '/storage/' . $gasto->imagen : null,
        ]);
    }

    public function edit(Gasto $gasto): View
    {
        Gate::authorize('update', $gasto);
        $gasto->load('categorias:id,nombre');
        return view('gastos.EditarGasto', [
            'gasto' => $gasto,
            'categorias' => Categoria::orderBy('nombre')->get(['id', 'nombre']),
            'categoriasSeleccionadas' => $gasto->categorias->pluck('id')->toArray(),
            'imagenUrl' => $gasto->imagen ? '/storage/' . $gasto->imagen : null,
        ]);
    }

    public function update(UpdateGastoRequest $request, Gasto $gasto): RedirectResponse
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
            ->route('gastos.index')->with('success', 'Gasto actualizado correctamente.');
    }

    /**
     * Eliminar imagen física y realizar borrado lógico del gasto.
     */
    public function destroy(Gasto $gasto): RedirectResponse
    {
        Gate::authorize('delete', $gasto);
        if ($gasto->imagen) {
            Storage::disk('public')->delete($gasto->imagen);
            $gasto->update(['imagen' => null]);
        }
        $gasto->delete();
        return redirect()
            ->route('gastos.index')->with('success', 'Gasto eliminado correctamente.');
    }

    public function enviarReporte()
    {
        $usuario = auth()->user();
        $gastos = $usuario->gastos()->whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)->orderBy('fecha', 'desc')->get();
        $total = $gastos->sum('monto');
        $mes = now()->format('m/Y');
        try {
            Mail::to($usuario->email)->send(
                new ReporteMensualGastos($usuario, $gastos, $total, $mes));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->route('gastos.index')->with(
                'error',
                'No se pudo enviar el reporte. Espera un momento e inténtalo de nuevo; si el problema continúa, revisa la configuración del correo.'
            );
        }

        return redirect()
            ->route('gastos.index')->with('mensaje', 'Reporte mensual enviado a tu correo (' . $usuario->email . ').');
    }
}