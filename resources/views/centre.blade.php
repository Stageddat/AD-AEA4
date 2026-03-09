<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Llistat de centres') }}
        </h2>
    </x-slot>

    <div class="container mx-auto mt-5 px-4">
        <div class="text-center">
            <h1 class="text-3xl font-semibold mb-4">{{ __('Llistat de centres') }}</h1>
            <a href="{{ route('centre.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                {{ __('Afegir centre') }}
            </a>
        </div>

        <table class="table-auto w-full mt-5 border-collapse">
            <thead>
                <tr class="bg-green-100">
                    <th class="px-4 py-2 border">{{ __('Id') }}</th>
                    <th class="px-4 py-2 border">{{ __('Nom') }}</th>
                    <th class="px-4 py-2 border">{{ __('Accions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($centres as $centre)
                    <tr class="odd:bg-gray-100">
                        <th scope="row" class="px-4 py-2 border">{{ $centre->id }}</th>
                        <td class="px-4 py-2 border">{{ $centre->nom }}</td>
                        <td class="px-4 py-2 border">
                            <a href="{{ route('centre.edit', ['centre' => $centre]) }}"
                                class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">{{ __('Editar') }}</a>
                            <a href="#" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600"
                                onclick="event.preventDefault(); document.getElementById('delete-centre-{{ $centre->id }}-form').submit();">
                                {{ __('Eliminar') }}
                            </a>
                            <form id="delete-centre-{{ $centre->id }}-form"
                                action="{{ route('centre.destroy', ['centre' => $centre]) }}" method="POST"
                                class="hidden">
                                @method('DELETE')
                                @csrf
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center px-4 py-2 border">
                            <div class="text-center text-red-500 font-bold">
                                <p>{{ __('No hi ha centres') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {!! $centres->links() !!}
        </div>
    </div>
</x-app-layout>
