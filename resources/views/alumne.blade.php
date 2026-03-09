<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Llistat d'alumnes") }}
        </h2>
    </x-slot>

    <div class="container mx-auto mt-5 px-4">
        <div class="text-center">
            <h1 class="text-3xl font-semibold mb-4">{{ __("Llistat d'alumnes") }}</h1>
            <a href="{{ route('alumne.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                {{ __('Afegir alumne') }}
            </a>
        </div>

        <table class="table-auto w-full mt-5 border-collapse">
            <thead>
                <tr class="bg-green-100">
                    <th class="px-4 py-2 border">{{ __('Id') }}</th>
                    <th class="px-4 py-2 border">{{ __('Nom') }}</th>
                    <th class="px-4 py-2 border">{{ __('Cognoms') }}</th>
                    <th class="px-4 py-2 border">{{ __('Data naixement') }}</th>
                    <th class="px-4 py-2 border">{{ __('Accions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alumnes as $alumne)
                    <tr class="odd:bg-gray-100">
                        <th scope="row" class="px-4 py-2 border">{{ $alumne->id }}</th>
                        <td class="px-4 py-2 border">{{ $alumne->nom }}</td>
                        <td class="px-4 py-2 border">{{ $alumne->cognoms }}</td>
                        <td class="px-4 py-2 border">{{ date_format(new DateTime($alumne->data_naixement), 'd/m/Y') }}
                        </td>
                        <td class="px-4 py-2 border">
                            <a href="{{ route('alumne.edit', ['alumne' => $alumne]) }}"
                                class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">{{ __('Editar') }}</a>
                            <a href="#" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600"
                                onclick="event.preventDefault(); document.getElementById('delete-project-{{ $alumne->id }}-form').submit();">
                                {{ __('Eliminar') }}
                            </a>
                            <form id="delete-project-{{ $alumne->id }}-form"
                                action="{{ route('alumne.destroy', ['alumne' => $alumne]) }}" method="POST"
                                class="hidden">
                                @method('DELETE')
                                @csrf
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-4 py-2 border">
                            <div class="text-center text-red-500 font-bold">
                                <p>{{ __('No hi ha alumnes') }}</p>
                                <span>{{ __('No hi ha cap dada a mostrar') }}</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {!! $alumnes->links() !!}
        </div>
    </div>


</x-app-layout>
