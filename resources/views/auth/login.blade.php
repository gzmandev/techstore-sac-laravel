@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="mx-auto mt-6 max-w-md sm:mt-12">
    <h1 class="text-2xl font-extrabold tracking-tight">Inicia sesión</h1>
    <p class="mt-1.5 text-sm text-slate-600">Accede al inventario de TechStore S.A.C.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" novalidate>
        @csrf

        {{-- Error de credenciales incorrectas o campos vacíos --}}
        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label for="email" class="block text-sm font-semibold">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required
                   class="mt-1.5 block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 @error('email') border-rose-400 @else border-slate-300 focus:border-brand-600 @enderror">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-brand-600">
            Mantener la sesión iniciada
        </label>

        <button type="submit"
                class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
            Iniciar sesión
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        ¿Aún no tienes cuenta?
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 underline-offset-2 hover:underline">Regístrate</a>
    </p>
</div>
@endsection
