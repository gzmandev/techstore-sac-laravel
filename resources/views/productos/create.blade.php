@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('productos.index') }}" class="text-sm font-semibold text-brand-700 underline-offset-2 hover:underline">Volver al inventario</a>
    <h1 class="mt-3 text-2xl font-extrabold tracking-tight">Nuevo producto</h1>
    <p class="mt-1.5 text-sm text-slate-600">Completa los datos para registrarlo en el inventario.</p>

    <form method="POST" action="{{ route('productos.store') }}" class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" novalidate>
        @csrf
        @include('productos._form', ['producto' => null, 'boton' => 'Registrar producto'])
    </form>
</div>
@endsection
