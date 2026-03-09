<div class="w-full flex justify-center">
    <div class="w-full max-w-lg bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-center mb-6">{{ $title }}</h1>

        <form method="POST" action="{{ $route }}" class="space-y-4">
            @csrf
            @isset($update)
                @method('PUT')
            @endisset

            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700">{{ __('Nom') }}</label>
                <input name="nom" type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2"
                    value="{{ old('nom', $alumne->nom) }}">
                @error('nom')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="cognoms" class="block text-sm font-medium text-gray-700">{{ __('Cognoms') }}</label>
                <input name="cognoms" type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2"
                    value="{{ old('cognoms', $alumne->cognoms) }}">
                @error('cognoms')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="data_naixement"
                    class="block text-sm font-medium text-gray-700">{{ __('Data de naixement') }}</label>
                <input name="data_naixement" type="date"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2"
                    value="{{ old('data_naixement', $alumne->data_naixement) }}">
                @error('data_naixement')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="centre_id" class="block text-sm font-medium text-gray-700">{{ __('Centre') }}</label>
                <select name="centre_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
                    <option value="">{{ __('Selecciona un centre') }}</option>
                    @foreach ($centres as $centre)
                        <option value="{{ $centre->id }}"
                            {{ old('centre_id', $alumne->centre_id) == $centre->id ? 'selected' : '' }}>
                            {{ $centre->nom }}
                        </option>
                    @endforeach
                </select>
                @error('centre_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="ensenyament_id"
                    class="block text-sm font-medium text-gray-700">{{ __('Ensenyament') }}</label>
                <select name="ensenyament_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2">
                    <option value="">{{ __('Selecciona un ensenyament') }}</option>
                    @foreach ($ensenyaments as $ensenyament)
                        <option value="{{ $ensenyament->id }}"
                            {{ old('ensenyament_id', $alumne->ensenyament_id) == $ensenyament->id ? 'selected' : '' }}>
                            {{ $ensenyament->nom }}
                        </option>
                    @endforeach
                </select>
                @error('ensenyament_id')
                    <div class="text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex justify-center">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md shadow-sm">
                    {{ $textButton }}
                </button>
            </div>
        </form>
    </div>
</div>
