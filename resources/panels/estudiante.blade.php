<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Portal Estudiantil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                Bienvenido, {{ auth()->user()->name }}. <br>
                Tu rol asignado en la UATF es: <span
                    class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm font-bold">{{ ucfirst(auth()->user()->role) }}</span>.
            </div>
        </div>
    </div>
</x-app-layout>
