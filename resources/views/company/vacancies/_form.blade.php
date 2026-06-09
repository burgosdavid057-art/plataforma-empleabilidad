<div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
    <div>
        <x-input-label value="Título del cargo *" />
        <x-text-input name="title" class="block mt-1 w-full" :value="old('title', $vacancy->title ?? '')" required />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />
    </div>
    <div>
        <x-input-label value="Descripción *" />
        <textarea name="description" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required>{{ old('description', $vacancy->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1" />
    </div>
    <div>
        <x-input-label value="Requisitos" />
        <textarea name="requirements" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('requirements', $vacancy->requirements ?? '') }}</textarea>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <x-input-label value="Ubicación" />
            <x-text-input name="location" class="block mt-1 w-full" :value="old('location', $vacancy->location ?? '')" />
        </div>
        <div>
            <x-input-label value="Modalidad *" />
            <select name="modality" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                @foreach(['remote' => 'Remoto', 'hybrid' => 'Híbrido', 'on-site' => 'Presencial'] as $val => $label)
                    <option value="{{ $val }}" {{ old('modality', $vacancy->modality ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label value="Rango salarial" />
            <x-text-input name="salary_range" class="block mt-1 w-full" :value="old('salary_range', $vacancy->salary_range ?? '')" placeholder="Ej: $2.000.000 - $3.500.000" />
        </div>
    </div>
</div>
