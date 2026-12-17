<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD de productos. Todas sus rutas están protegidas con el middleware "auth".
 */
class ProductoController extends Controller
{
    /** Listado con búsqueda y tarjetas resumen. */
    public function index(Request $request)
    {
        $busqueda = $request->query('q');

        $productos = Producto::buscar($busqueda)
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString(); // conserva ?q= al cambiar de página

        // El resumen siempre refleja todo el inventario, no solo la búsqueda
        $resumen = [
            'total'  => Producto::count(),
            'stock'  => (int) Producto::sum('stock'),
            'valor'  => (float) Producto::selectRaw('COALESCE(SUM(precio * stock), 0) as valor')->value('valor'),
            'alertas' => Producto::where('stock', '<=', Producto::STOCK_MINIMO)->count(),
        ];

        return view('productos.index', compact('productos', 'resumen', 'busqueda'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'codigo'    => ['required', 'string', 'max:50', 'unique:productos,codigo'],
            'nombre'    => ['required', 'string', 'max:255'],
            'categoria' => ['required', 'string', 'max:100'],
            'precio'    => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'stock'     => ['required', 'integer', 'min:0'],
            'estado'    => ['required', 'in:Activo,Inactivo'],
        ]);

        $producto = Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('success', "Producto «{$producto->nombre}» registrado correctamente.");
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validate([
            // El código debe ser único, ignorando el producto que se está editando
            'codigo'    => ['required', 'string', 'max:50', Rule::unique('productos', 'codigo')->ignore($producto->id)],
            'nombre'    => ['required', 'string', 'max:255'],
            'categoria' => ['required', 'string', 'max:100'],
            'precio'    => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'stock'     => ['required', 'integer', 'min:0'],
            'estado'    => ['required', 'in:Activo,Inactivo'],
        ]);

        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('success', "Producto «{$producto->nombre}» actualizado correctamente.");
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $nombre = $producto->nombre;
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', "Producto «{$nombre}» eliminado correctamente.");
    }
}
