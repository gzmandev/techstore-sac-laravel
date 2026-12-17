@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('productos.index') }}" class="text-sm font-semibold text-brand-700 underline-offset-2 hover:underline">Volver al inventario</a>
    <h1 class="mt-3 text-2xl font-extrabold tracking-tight">Editar producto</h1>
    <p class="mt-1.5 text-sm text-slate-600">Modificando <strong class="font-semibold text-ink">{{ $producto->codigo }}</strong>.</p>

    <form method="POST" action="{{ route('productos.update', $producto) }}" class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" novalidate>
        @csrf
        @method('PUT')
        @include('productos._form', ['producto' => $producto, 'boton' => 'Guardar cambios'])
    </form>
</div>
@endsection
