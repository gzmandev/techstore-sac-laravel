@extends('layouts.app')

@section('title', 'Inventario')

@section('content')
{{-- Encabezado --}}
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight">Inventario de productos</h1>
        <p class="mt-1.5 text-sm text-slate-600">Administra el catálogo y el stock de TechStore S.A.C.</p>
    </div>
    <a href="{{ route('productos.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 4a1 1 0 0 1 1 1v4h4a1 1 0 1 1 0 2h-4v4a1 1 0 1 1-2 0v-4H5a1 1 0 1 1 0-2h4V5a1 1 0 0 1 1-1Z"/></svg>
        Nuevo producto
    </a>
</div>

{{-- Resumen del inventario: una sola franja, el valor total es la cifra principal --}}
<dl class="mt-6 grid grid-cols-2 divide-slate-200 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm max-sm:divide-y sm:grid-cols-4 sm:divide-x">
    <div class="col-span-2 bg-brand-50/60 px-5 py-4 sm:col-span-1">
        <dt class="text-sm text-slate-600">Valor del inventario</dt>
        <dd class="tabular mt-1 text-2xl font-extrabold tracking-tight text-brand-800">S/ {{ number_format($resumen['valor'], 2) }}</dd>
    </div>
    <div class="px-5 py-4 max-sm:border-r max-sm:border-slate-200">
        <dt class="text-sm text-slate-600">Productos</dt>
        <dd class="tabular mt-1 text-2xl font-extrabold tracking-tight">{{ number_format($resumen['total']) }}</dd>
    </div>
    <div class="px-5 py-4">
        <dt class="text-sm text-slate-600">Unidades en stock</dt>
        <dd class="tabular mt-1 text-2xl font-extrabold tracking-tight">{{ number_format($resumen['stock']) }}</dd>
    </div>
    <div class="col-span-2 px-5 py-4 sm:col-span-1">
        <dt class="text-sm text-slate-600">Con stock bajo</dt>
        <dd class="tabular mt-1 text-2xl font-extrabold tracking-tight {{ $resumen['alertas'] > 0 ? 'text-amber-700' : '' }}">{{ $resumen['alertas'] }}</dd>
    </div>
</dl>

{{-- Búsqueda --}}
<form method="GET" action="{{ route('productos.index') }}" class="mt-6 flex gap-2" role="search">
    <label for="q" class="sr-only">Buscar productos</label>
    <input id="q" name="q" type="search" value="{{ $busqueda }}" placeholder="Buscar por código, nombre o categoría"
           class="block w-full max-w-md rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
    <button type="submit"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
        Buscar
    </button>
    @if ($busqueda)
        <a href="{{ route('productos.index') }}" class="self-center px-1 text-sm font-semibold text-brand-700 underline-offset-2 hover:underline">Limpiar</a>
    @endif
</form>

{{-- Tabla --}}
<div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-left text-slate-600">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Código</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Producto</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Categoría</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold">Precio</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold">Stock</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Estado</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($productos as $producto)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="tabular whitespace-nowrap px-4 py-3 font-semibold">{{ $producto->codigo }}</td>
                        <td class="px-4 py-3">{{ $producto->nombre }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $producto->categoria }}</td>
                        <td class="tabular whitespace-nowrap px-4 py-3 text-right">S/ {{ number_format($producto->precio, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if ($producto->stock === 0)
                                    <span class="inline-flex items-center rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-200">Agotado</span>
                                @elseif ($producto->tieneStockBajo())
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">Stock bajo</span>
                                @endif
                                <span class="tabular font-semibold {{ $producto->tieneStockBajo() ? 'text-amber-800' : '' }}">{{ $producto->stock }}</span>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">
                            @if ($producto->estado === 'Activo')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 ring-1 ring-inset ring-emerald-200">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Activo
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('productos.edit', $producto) }}"
                               class="rounded-md px-2 py-1 font-semibold text-brand-700 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600">Editar</a>
                            <button type="button"
                                    data-eliminar
                                    data-action="{{ route('productos.destroy', $producto) }}"
                                    data-nombre="{{ $producto->nombre }}"
                                    class="rounded-md px-2 py-1 font-semibold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-14 text-center">
                            @if ($busqueda)
                                <p class="font-semibold">Sin resultados para «{{ $busqueda }}»</p>
                                <p class="mt-1 text-slate-600">Prueba con otro código, nombre o categoría.</p>
                            @else
                                <p class="font-semibold">Aún no hay productos registrados</p>
                                <p class="mt-1 text-slate-600">Registra el primero para empezar a controlar el stock.</p>
                                <a href="{{ route('productos.create') }}" class="mt-4 inline-block rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white hover:bg-brand-700">Nuevo producto</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($productos->hasPages())
        <div class="border-t border-slate-200 px-4 py-3">{{ $productos->links() }}</div>
    @endif
</div>

{{-- Confirmación de eliminación (un solo diálogo reutilizado para todas las filas) --}}
<dialog id="modal-eliminar" aria-labelledby="modal-titulo" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl p-0 shadow-xl">
    <form method="POST" id="form-eliminar" class="p-6">
        @csrf
        @method('DELETE')
        <h2 id="modal-titulo" class="text-lg font-extrabold tracking-tight">¿Eliminar este producto?</h2>
        <p class="mt-2 text-sm text-slate-600">
            Se eliminará <strong id="modal-nombre" class="font-semibold text-ink"></strong> del inventario. Esta acción no se puede deshacer.
        </p>
        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <button type="button" id="modal-cancelar"
                    class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">Cancelar</button>
            <button type="submit"
                    class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-600 focus-visible:ring-offset-2">Eliminar producto</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    // Abre el diálogo con el producto elegido y apunta el formulario a su ruta DELETE
    const modal  = document.getElementById('modal-eliminar');
    const form   = document.getElementById('form-eliminar');
    const nombre = document.getElementById('modal-nombre');

    document.querySelectorAll('[data-eliminar]').forEach(boton => {
        boton.addEventListener('click', () => {
            form.action = boton.dataset.action;
            nombre.textContent = boton.dataset.nombre;
            modal.showModal();
        });
    });

    document.getElementById('modal-cancelar').addEventListener('click', () => modal.close());

    // Cierra al hacer clic en el fondo oscuro
    modal.addEventListener('click', e => { if (e.target === modal) modal.close(); });
</script>
@endpush
