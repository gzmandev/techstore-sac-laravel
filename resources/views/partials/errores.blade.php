{{-- Alerta general de validación: aparece sobre el formulario cuando hay errores --}}
@if ($errors->any())
    <div role="alert" class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
        <p class="font-semibold">
            {{ $errors->count() === 1 ? 'Hay 1 campo por corregir.' : "Hay {$errors->count()} campos por corregir." }}
        </p>
        <ul class="mt-1.5 list-disc space-y-0.5 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
