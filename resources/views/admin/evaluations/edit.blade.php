<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Editar: {{ $evaluation->title }}</h2>
            <a href="{{ route('admin.evaluations.index') }}" class="text-sm text-gray-500 hover:underline">← Volver</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Edit metadata -->
            <form method="POST" action="{{ route('admin.evaluations.update', $evaluation) }}">
                @csrf @method('PUT')
                <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label value="Título *" />
                            <x-text-input name="title" class="block mt-1 w-full" :value="old('title', $evaluation->title)" required />
                        </div>
                        <div>
                            <x-input-label value="Tiempo límite (min)" />
                            <x-text-input type="number" name="time_limit_minutes" class="block mt-1 w-full" :value="old('time_limit_minutes', $evaluation->time_limit_minutes)" />
                        </div>
                    </div>
                    <div>
                        <x-input-label value="Instrucciones" />
                        <textarea name="instructions" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('instructions', $evaluation->instructions) }}</textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ $evaluation->is_active ? 'checked' : '' }} class="rounded text-indigo-600" />
                        <label class="text-sm text-gray-700">Evaluación activa (visible para candidatos)</label>
                    </div>
                    <div class="flex justify-end">
                        <x-primary-button>Guardar cambios</x-primary-button>
                    </div>
                </div>
            </form>

            <!-- Questions list -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-700 mb-4">Preguntas ({{ $evaluation->questions->count() }})</h3>

                @foreach($evaluation->questions as $idx => $question)
                    <div class="border border-gray-200 rounded-lg p-4 mb-3">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="text-xs text-gray-400 uppercase mb-1">{{ $idx+1 }}. {{ $question->question_type }} · {{ $question->category }}</p>
                                <p class="text-sm text-gray-800 font-medium">{{ $question->question_text }}</p>
                                @if($question->options->count())
                                    <ul class="mt-2 space-y-1">
                                        @foreach($question->options->sortBy('order_index') as $opt)
                                            <li class="text-xs text-gray-500 flex gap-2">
                                                <span>{{ $opt->option_text }}</span>
                                                <span class="text-indigo-500 font-medium">+{{ $opt->score_value }}pts</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('admin.questions.destroy', $question) }}" onsubmit="return confirm('¿Eliminar pregunta?')" class="ml-4">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                @if($evaluation->questions->isEmpty())
                    <p class="text-sm text-gray-400 mb-4">Aún no hay preguntas. Agrega la primera.</p>
                @endif

                <!-- Add question form -->
                <div class="border-t pt-4 mt-4" x-data="{ type: '{{ old('question_type', 'single') }}', optCount: 2 }">
                    <h4 class="font-medium text-gray-700 mb-3 text-sm">Agregar pregunta</h4>
                    <form method="POST" action="{{ route('admin.evaluations.questions.store', $evaluation) }}">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600">Texto de la pregunta *</label>
                                <textarea name="question_text" rows="2" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('question_text') }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600">Tipo *</label>
                                    <select name="question_type" x-model="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="single">Selección única</option>
                                        <option value="multiple">Selección múltiple</option>
                                        <option value="scale">Escala 1-5</option>
                                        <option value="text">Respuesta abierta</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600">Categoría *</label>
                                    <select name="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}">{{ ucfirst(str_replace('_', ' ', $cat)) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Options (hidden for text/scale) -->
                            <div x-show="type !== 'text' && type !== 'scale'">
                                <label class="block text-xs font-medium text-gray-600 mb-2">Opciones de respuesta</label>
                                <template x-for="i in optCount" :key="i">
                                    <div class="flex gap-2 mb-2">
                                        <input type="text" :name="'options['+(i-1)+'][option_text]'" placeholder="Texto de la opción" class="flex-1 border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                        <input type="number" :name="'options['+(i-1)+'][score_value]'" placeholder="Pts" min="0" step="0.5" class="w-20 border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500" />
                                    </div>
                                </template>
                                <button type="button" @click="optCount++" class="text-xs text-indigo-600 hover:underline">+ Agregar opción</button>
                            </div>
                            <div x-show="type === 'scale'" class="text-xs text-gray-500 italic">
                                Las opciones de escala (1-5) se generan automáticamente con valores 0, 25, 50, 75 y 100 puntos.
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">Agregar pregunta</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
