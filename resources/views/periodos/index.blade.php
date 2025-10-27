<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-text leading-tight">
            {{ __('Gestión de Periodos Académicos') }}
        </h2>
    </x-slot>

    <div class="bg-base-100 overflow-hidden shadow-md sm:rounded-lg">
        
        <div class="p-6 flex justify-between items-center border-b border-gray-200">
            <h3 class="text-lg font-medium text-base-text">
                Listado de Periodos
            </h3>
            
            <a href="#" class="inline-flex items-center px-4 py-2 bg-accent border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-opacity-80 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 transition ease-in-out duration-150">
                + Crear Nuevo Periodo
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"> 
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            ID
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nombre
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Código
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($periodos as $periodo)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-base-text">
                                {{ $periodo->periodo_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-base-text">
                                {{ $periodo->nombre }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-base-text">
                                {{ $periodo->codigo }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($periodo->estado == 'ACTIVO')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $periodo->estado }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        {{ $periodo->estado }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-accent hover:text-opacity-80">Editar</a>
                                <a href="#" class="text-action ml-4 hover:text-opacity-80">Eliminar</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>