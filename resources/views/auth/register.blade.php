@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
<div class="mx-auto mt-6 max-w-md sm:mt-12">
    <h1 class="text-2xl font-extrabold tracking-tight">Crea tu cuenta</h1>
    <p class="mt-1.5 text-sm text-slate-600">Regístrate para administrar el inventario de TechStore S.A.C.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" novalidate>
        @csrf

        @include('partials.errores')

        <div class="space-y-5">
            <div>
                <label for="name" class="block text-sm font-semibold">Nombre completo</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" autofocus required
                       class="mt-1.5 block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 @error('name') border-rose-400 @else border-slate-300 focus:border-brand-600 @enderror">
                @error('name')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                       class="mt-1.5 block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 @error('email') border-rose-400 @else border-slate-300 focus:border-brand-600 @enderror">
                @error('email')<p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                       class="mt-1.5 block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 @error('password') border-rose-400 @else border-slate-300 focus:border-brand-600 @enderror">
                @error('password')
                    <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                @else
                    <p class="mt-1.5 text-xs text-slate-500">Mínimo 6 caracteres.</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                       class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/30">
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
                Crear cuenta
            </button>
        </div>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 underline-offset-2 hover:underline">Inicia sesión</a>
    </p>
</div>
@endsection
