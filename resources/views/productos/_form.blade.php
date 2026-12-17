{{--
    Campos compartidos por create y edit.
    Variables: $producto (Producto existente o null) y $boton (texto del botón).
    old() conserva lo escrito si la validación falla; si no, usa los datos del producto.
--}}
@php
    $campo = fn (string $nombre, $defecto = '') => old($nombre, $producto->{$nombre} ?? $defecto);
    $input = 'mt-1.5 block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30';
    $ok    = 'border-slate-300 focus:border-brand-600';
    $mal   = 'border-rose-400';
@endphp

@include('partials.errores')

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="codigo" class="block text-sm font-semibold">Código</label>
        <input id="codigo" name="codigo" type="text" value="{{ $campo('codigo') }}" placeholder="Ej. LAP-009" required
               class="{{ $input }} {{ $errors->has('codigo') ? $mal : $ok }}">
        @error('codigo')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="categoria" class="block text-sm font-semibold">Categoría</label>
        <input id="categoria" name="categoria" type="text" list="categorias" value="{{ $campo('categoria') }}" placeholder="Ej. Laptops" required
               class="{{ $input }} {{ $errors->has('categoria') ? $mal : $ok }}">
        <datalist id="categorias">
            @foreach (['Laptops', 'Monitores', 'Periféricos', 'Almacenamiento', 'Audio', 'Tablets', 'Impresoras', 'Redes', 'Accesorios'] as $cat)
                <option value="{{ $cat }}"></option>
            @endforeach
        </datalist>
        @error('categoria')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div class="sm:col-span-2">
        <label for="nombre" class="block text-sm font-semibold">Nombre del producto</label>
        <input id="nombre" name="nombre" type="text" value="{{ $campo('nombre') }}" placeholder="Ej. Laptop Lenovo IdeaPad 3 15&quot;" required
               class="{{ $input }} {{ $errors->has('nombre') ? $mal : $ok }}">
        @error('nombre')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="precio" class="block text-sm font-semibold">Precio (S/)</label>
        <input id="precio" name="precio" type="number" step="0.01" min="0.01" inputmode="decimal" value="{{ $campo('precio') }}" placeholder="0.00" required
               class="tabular {{ $input }} {{ $errors->has('precio') ? $mal : $ok }}">
        @error('precio')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="stock" class="block text-sm font-semibold">Stock (unidades)</label>
        <input id="stock" name="stock" type="number" step="1" min="0" inputmode="numeric" value="{{ $campo('stock') }}" placeholder="0" required
               class="tabular {{ $input }} {{ $errors->has('stock') ? $mal : $ok }}">
        @error('stock')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="estado" class="block text-sm font-semibold">Estado</label>
        <select id="estado" name="estado" required
                class="{{ $input }} bg-white {{ $errors->has('estado') ? $mal : $ok }}">
            @foreach (['Activo', 'Inactivo'] as $opcion)
                <option value="{{ $opcion }}" @selected($campo('estado', 'Activo') === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
        @error('estado')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
    <a href="{{ route('productos.index') }}"
       class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
        Cancelar
    </a>
    <button type="submit"
            class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
        {{ $boton }}
    </button>
</div>
