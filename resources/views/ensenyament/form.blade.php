<div class="w-full flex justify-center">
    <div class="w-full max-w-lg bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-center mb-6">{{ $title }}</h1>

        <form method="POST" action="{{ $route }}" class="space-y-4">
            @csrf
            @isset($update)
                @method('PUT')
            @endisset

            <div>
                <label for="nom"
                    class="block text-sm font-medium text-gray-700">{{ __("Nom de l'ensenyament") }}</label>
                <input name="nom" type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2"
                    value="{{ old('nom') ?? ($ensenyament->nom ?? '') }}">
                @error('nom')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex justify-center pt-4">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md shadow-sm">
                    {{ $textButton }}
                </button>
            </div>
        </form>
    </div>
</div>
