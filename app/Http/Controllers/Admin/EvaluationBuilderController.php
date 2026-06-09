<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Question;
use Illuminate\Http\Request;

class EvaluationBuilderController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::withCount('questions')->latest()->get();

        return view('admin.evaluations.index', compact('evaluations'));
    }

    public function create()
    {
        return view('admin.evaluations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'              => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'instructions'       => ['nullable', 'string'],
            'time_limit_minutes' => ['nullable', 'integer', 'min:5', 'max:180'],
        ]);

        $evaluation = Evaluation::create($request->only(['title', 'description', 'instructions', 'time_limit_minutes']));

        return redirect()->route('admin.evaluations.edit', $evaluation)->with('success', 'Evaluación creada. Ahora agrega preguntas.');
    }

    public function edit(Evaluation $evaluation)
    {
        $evaluation->load('questions.options');
        $categories = array_keys(config('evaluation.weights'));

        return view('admin.evaluations.edit', compact('evaluation', 'categories'));
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $request->validate([
            'title'              => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'instructions'       => ['nullable', 'string'],
            'time_limit_minutes' => ['nullable', 'integer', 'min:5', 'max:180'],
            'is_active'          => ['nullable', 'boolean'],
        ]);

        $evaluation->update($request->only(['title', 'description', 'instructions', 'time_limit_minutes', 'is_active']));

        return back()->with('success', 'Evaluación actualizada.');
    }

    public function storeQuestion(Request $request, Evaluation $evaluation)
    {
        $request->validate([
            'question_text' => ['required', 'string'],
            'question_type' => ['required', 'in:single,multiple,scale,text'],
            'category'      => ['required', 'string'],
            'options'       => ['required_unless:question_type,text', 'array'],
            'options.*.option_text'  => ['required_with:options', 'string'],
            'options.*.score_value'  => ['required_with:options', 'numeric', 'min:0'],
        ]);

        $question = $evaluation->questions()->create([
            'question_text' => $request->question_text,
            'question_type' => $request->question_type,
            'category'      => $request->category,
            'order_index'   => $evaluation->questions()->count(),
        ]);

        if ($request->question_type === 'scale') {
            // Auto-generate scale options 1-5
            $scaleValues = [0, 25, 50, 75, 100];
            foreach (range(1, 5) as $i) {
                $question->options()->create([
                    'option_text' => (string) $i,
                    'score_value' => $scaleValues[$i - 1],
                    'order_index' => $i,
                ]);
            }
        } elseif ($request->question_type !== 'text') {
            foreach ($request->input('options', []) as $idx => $opt) {
                $question->options()->create([
                    'option_text' => $opt['option_text'],
                    'score_value' => $opt['score_value'],
                    'order_index' => $idx,
                ]);
            }
        }

        return back()->with('success', 'Pregunta agregada.');
    }

    public function destroyQuestion(Question $question)
    {
        $question->delete();

        return back()->with('success', 'Pregunta eliminada.');
    }
}
