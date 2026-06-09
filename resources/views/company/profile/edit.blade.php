<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Perfil de Empresa</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('company.profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                    <div>
                        <x-input-label value="Nombre de la empresa *" />
                        <x-text-input name="company_name" class="block mt-1 w-full" :value="old('company_name', $company->company_name)" required />
                        <x-input-error :messages="$errors->get('company_name')" class="mt-1" />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label value="NIT" />
                            <x-text-input name="nit" class="block mt-1 w-full" :value="old('nit', $company->nit)" />
                        </div>
                        <div>
                            <x-input-label value="Industria / Sector" />
                            <x-text-input name="industry" class="block mt-1 w-full" :value="old('industry', $company->industry)" />
                        </div>
                        <div>
                            <x-input-label value="Tamaño de empresa" />
                            <select name="company_size" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Seleccionar</option>
                                @foreach(['1-10', '11-50', '51-200', '201-500', '500+'] as $size)
                                    <option value="{{ $size }}" {{ old('company_size', $company->company_size) === $size ? 'selected' : '' }}>{{ $size }} empleados</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label value="Sitio web" />
                            <x-text-input name="website" class="block mt-1 w-full" :value="old('website', $company->website)" placeholder="https://..." />
                            <x-input-error :messages="$errors->get('website')" class="mt-1" />
                        </div>
                    </div>
                    <div>
                        <x-input-label value="Descripción de la empresa" />
                        <textarea name="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $company->description) }}</textarea>
                    </div>
                    <div>
                        <x-input-label value="Logo (imagen, máx. 2 MB)" />
                        @if($company->logo_path)
                            <img src="{{ Storage::url($company->logo_path) }}" alt="Logo" class="h-16 mt-2 mb-2 rounded" />
                        @endif
                        <input type="file" name="logo" accept="image/*" class="block text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                        <x-input-error :messages="$errors->get('logo')" class="mt-1" />
                    </div>
                    <div class="flex justify-end">
                        <x-primary-button>Guardar</x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
