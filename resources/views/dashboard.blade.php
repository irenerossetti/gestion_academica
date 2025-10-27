<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-text leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-base-100 overflow-hidden shadow-md sm:rounded-lg">
        <div class="p-6 text-base-text">
            {{ __("You're logged in!") }}
            
            <p class="mt-4">
                (Aquí es donde pondremos los gráficos y tarjetas de tu dashboard "EduControl" más adelante).
            </p>
        </div>
    </div>
</x-app-layout>