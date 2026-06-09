<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Mi Perfil</h2>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500">Completitud:</span>
                <div class="w-32 bg-gray-200 rounded-full h-2">
                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $profile->completion_percentage }}%"></div>
                </div>
                <span class="text-sm font-medium text-indigo-600">{{ $profile->completion_percentage }}%</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ tab: 'personal' }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Tabs -->
            <div class="flex border-b border-gray-200 mb-6 gap-1">
                @foreach(['personal' => 'Datos personales', 'academic' => 'Formación académica', 'experience' => 'Experiencia laboral', 'cv' => 'Hoja de vida'] as $key => $label)
                    <button @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500 hover:text-gray-700'"
                        class="px-4 py-2 text-sm font-medium transition-colors">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <!-- Personal -->
            <div x-show="tab === 'personal'">
                <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label value="Teléfono" />
                                <x-text-input name="phone" class="block mt-1 w-full" :value="old('phone', $profile->phone)" />
                                <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label value="Fecha de nacimiento" />
                                <x-text-input type="date" name="date_of_birth" class="block mt-1 w-full" :value="old('date_of_birth', $profile->date_of_birth?->format('Y-m-d'))" />
                                <x-input-error :messages="$errors->get('date_of_birth')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label value="Ciudad" />
                                <x-text-input name="city" class="block mt-1 w-full" :value="old('city', $profile->city)" />
                            </div>
                            <div>
                                <x-input-label value="Departamento" />
                                <x-text-input name="state" class="block mt-1 w-full" :value="old('state', $profile->state)" />
                            </div>
                            <div>
                                <x-input-label value="LinkedIn" />
                                <x-text-input name="linkedin_url" class="block mt-1 w-full" :value="old('linkedin_url', $profile->linkedin_url)" placeholder="https://linkedin.com/in/tu-perfil" />
                                <x-input-error :messages="$errors->get('linkedin_url')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label value="Portafolio / Web" />
                                <x-text-input name="portfolio_url" class="block mt-1 w-full" :value="old('portfolio_url', $profile->portfolio_url)" />
                                <x-input-error :messages="$errors->get('portfolio_url')" class="mt-1" />
                            </div>
                        </div>
                        <div>
                            <x-input-label value="Resumen profesional" />
                            <textarea name="professional_summary" rows="4"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">{{ old('professional_summary', $profile->professional_summary) }}</textarea>
                            <x-input-error :messages="$errors->get('professional_summary')" class="mt-1" />
                        </div>
                        <div class="flex justify-end">
                            <x-primary-button>Guardar cambios</x-primary-button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Academic -->
            <div x-show="tab === 'academic'" x-data="{
                items: {{ $profile->academicHistories->map(fn($h) => ['institution'=>$h->institution,'degree'=>$h->degree,'field_of_study'=>$h->field_of_study??'','start_date'=>$h->start_date->format('Y-m-d'),'end_date'=>$h->end_date?->format('Y-m-d')??'','is_current'=>$h->is_current,'description'=>$h->description??''])->values()->toJson() }},
                addItem() { this.items.push({institution:'',degree:'',field_of_study:'',start_date:'',end_date:'',is_current:false,description:''}); }
            }">
                <form method="POST" action="{{ route('candidate.profile.academic') }}">
                    @csrf
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <template x-for="(item, idx) in items" :key="idx">
                            <div class="border border-gray-200 rounded-lg p-4 mb-4 space-y-3">
                                <div class="flex justify-between">
                                    <span class="font-medium text-sm text-gray-700" x-text="'Estudio ' + (idx+1)"></span>
                                    <button type="button" @click="items.splice(idx,1)" class="text-red-500 text-xs hover:underline">Eliminar</button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Institución *</label>
                                        <input type="text" :name="'academic['+idx+'][institution]'" x-model="item.institution" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Título obtenido *</label>
                                        <input type="text" :name="'academic['+idx+'][degree]'" x-model="item.degree" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Área de estudio</label>
                                        <input type="text" :name="'academic['+idx+'][field_of_study]'" x-model="item.field_of_study" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Fecha inicio *</label>
                                        <input type="date" :name="'academic['+idx+'][start_date]'" x-model="item.start_date" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Fecha fin</label>
                                        <input type="date" :name="'academic['+idx+'][end_date]'" x-model="item.end_date" :disabled="item.is_current" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500 disabled:bg-gray-100" />
                                    </div>
                                    <div class="flex items-center gap-2 mt-4">
                                        <input type="checkbox" :name="'academic['+idx+'][is_current]'" x-model="item.is_current" :value="1" class="rounded text-indigo-600" />
                                        <label class="text-xs text-gray-600">Actualmente cursando</label>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="addItem()" class="text-sm text-indigo-600 hover:underline mb-4">+ Agregar estudio</button>
                        <div class="flex justify-end">
                            <x-primary-button>Guardar formación</x-primary-button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Experience -->
            <div x-show="tab === 'experience'" x-data="{
                items: {{ $profile->workExperiences->map(fn($e) => ['company_name'=>$e->company_name,'position'=>$e->position,'city'=>$e->city??'','start_date'=>$e->start_date->format('Y-m-d'),'end_date'=>$e->end_date?->format('Y-m-d')??'','is_current'=>$e->is_current,'description'=>$e->description??''])->values()->toJson() }},
                addItem() { this.items.push({company_name:'',position:'',city:'',start_date:'',end_date:'',is_current:false,description:''}); }
            }">
                <form method="POST" action="{{ route('candidate.profile.experience') }}">
                    @csrf
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <template x-for="(item, idx) in items" :key="idx">
                            <div class="border border-gray-200 rounded-lg p-4 mb-4 space-y-3">
                                <div class="flex justify-between">
                                    <span class="font-medium text-sm text-gray-700" x-text="'Experiencia ' + (idx+1)"></span>
                                    <button type="button" @click="items.splice(idx,1)" class="text-red-500 text-xs hover:underline">Eliminar</button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Empresa *</label>
                                        <input type="text" :name="'experience['+idx+'][company_name]'" x-model="item.company_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Cargo *</label>
                                        <input type="text" :name="'experience['+idx+'][position]'" x-model="item.position" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Ciudad</label>
                                        <input type="text" :name="'experience['+idx+'][city]'" x-model="item.city" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Fecha inicio *</label>
                                        <input type="date" :name="'experience['+idx+'][start_date]'" x-model="item.start_date" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600">Fecha fin</label>
                                        <input type="date" :name="'experience['+idx+'][end_date]'" x-model="item.end_date" :disabled="item.is_current" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500 disabled:bg-gray-100" />
                                    </div>
                                    <div class="flex items-center gap-2 mt-4">
                                        <input type="checkbox" :name="'experience['+idx+'][is_current]'" x-model="item.is_current" :value="1" class="rounded text-indigo-600" />
                                        <label class="text-xs text-gray-600">Trabajo actual</label>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-medium text-gray-600">Descripción de funciones</label>
                                        <textarea :name="'experience['+idx+'][description]'" x-model="item.description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="addItem()" class="text-sm text-indigo-600 hover:underline mb-4">+ Agregar experiencia</button>
                        <div class="flex justify-end">
                            <x-primary-button>Guardar experiencia</x-primary-button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- CV -->
            <div x-show="tab === 'cv'">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    @if($profile->cv_path)
                        <div class="flex items-center justify-between p-4 border border-green-200 bg-green-50 rounded-lg mb-4">
                            <div>
                                <p class="text-sm font-medium text-green-800">{{ $profile->cv_original_name }}</p>
                                <p class="text-xs text-green-600">Hoja de vida cargada</p>
                            </div>
                            <a href="{{ route('candidate.cv.download') }}" class="text-sm text-indigo-600 hover:underline">Descargar</a>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $profile->cv_path ? 'Reemplazar hoja de vida (PDF, máx. 5 MB)' : 'Cargar hoja de vida (PDF, máx. 5 MB)' }}
                        </label>
                        <input type="file" name="cv" accept="application/pdf" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                        <x-input-error :messages="$errors->get('cv')" class="mt-2" />
                        <div class="flex justify-end mt-4">
                            <x-primary-button>Guardar CV</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
