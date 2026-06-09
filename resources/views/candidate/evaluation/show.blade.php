<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-4"
         x-data="{
            saving: false,
            saved: false,
            saveAnswer(questionId, optionId, textAnswer) {
                this.saving = true;
                this.saved  = false;
                fetch('{{ route('candidate.evaluation.answer', $candidateEvaluation) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        question_id: questionId,
                        selected_option_id: optionId,
                        text_answer: textAnswer
                    })
                }).then(() => { this.saved = true; })
                  .finally(() => { this.saving = false; });
            }
         }">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-800">{{ $candidateEvaluation->evaluation->title }}</h1>
                <p class="text-sm text-slate-500 mt-0.5">{{ $candidateEvaluation->evaluation->questions->count() }} preguntas &middot; Respuestas guardadas automaticamente</p>
            </div>
            <div class="text-sm">
                <span x-show="saving" class="text-brand-600 font-medium">Guardando...</span>
                <span x-show="saved && !saving" class="text-emerald-600 font-medium">Guardado</span>
            </div>
        </div>

        {{-- Preguntas --}}
        @foreach($candidateEvaluation->evaluation->questions->sortBy('order_index') as $idx => $question)
            @php $answer = $answers->get($question->id); @endphp

            <div class="card">
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-brand-100 text-brand-700 text-xs font-bold flex items-center justify-center mt-0.5">
                        {{ $idx + 1 }}
                    </span>
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-1">
                            {{ ucfirst(str_replace('_', ' ', $question->category)) }}
                        </p>
                        <p class="font-medium text-slate-800 mb-4">{{ $question->question_text }}</p>

                        @if($question->question_type === 'text')
                            <textarea rows="3"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 focus:outline-none transition-all resize-none"
                                placeholder="Escribe tu respuesta aqui..."
                                @change="saveAnswer({{ $question->id }}, null, $event.target.value)"
                            >{{ $answer?->text_answer }}</textarea>

                        @elseif($question->question_type === 'scale')
                            <div class="flex gap-2 flex-wrap">
                                @foreach($question->options->sortBy('order_index') as $opt)
                                    <label class="flex flex-col items-center gap-1.5 cursor-pointer group">
                                        <input type="radio"
                                            name="q{{ $question->id }}"
                                            value="{{ $opt->id }}"
                                            {{ $answer?->selected_option_id == $opt->id ? 'checked' : '' }}
                                            @change="saveAnswer({{ $question->id }}, {{ $opt->id }}, null)"
                                            class="w-4 h-4 text-brand-600 focus:ring-brand-500" />
                                        <span class="text-sm font-semibold text-slate-600">{{ $opt->option_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="flex justify-between text-xs text-slate-400 mt-2 px-1">
                                <span>Muy en desacuerdo</span>
                                <span>Muy de acuerdo</span>
                            </div>

                        @else
                            <div class="space-y-2">
                                @foreach($question->options->sortBy('order_index') as $opt)
                                    <label class="flex items-center gap-3 p-3.5 border rounded-xl cursor-pointer transition-all
                                        {{ $answer?->selected_option_id == $opt->id
                                            ? 'border-brand-400 bg-brand-50 ring-1 ring-brand-300'
                                            : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
                                        <input
                                            type="{{ $question->question_type === 'multiple' ? 'checkbox' : 'radio' }}"
                                            name="q{{ $question->id }}{{ $question->question_type === 'multiple' ? '[]' : '' }}"
                                            value="{{ $opt->id }}"
                                            {{ $answer?->selected_option_id == $opt->id ? 'checked' : '' }}
                                            @change="saveAnswer({{ $question->id }}, {{ $opt->id }}, null)"
                                            class="w-4 h-4 text-brand-600 focus:ring-brand-500 shrink-0" />
                                        <span class="text-sm text-slate-700">{{ $opt->option_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Submit --}}
        <div class="card flex items-center justify-between gap-4">
            <p class="text-sm text-slate-500">
                Cuando termines de responder todas las preguntas, envia la evaluacion.
                <strong class="text-slate-700">Esta accion no se puede deshacer.</strong>
            </p>
            <form method="POST" action="{{ route('candidate.evaluation.submit', $candidateEvaluation) }}"
                  onsubmit="return confirm('Enviar la evaluacion ahora? No podras modificar tus respuestas.')">
                @csrf
                <x-primary-button class="whitespace-nowrap">
                    Enviar evaluacion
                </x-primary-button>
            </form>
        </div>

    </div>
</x-app-layout>
