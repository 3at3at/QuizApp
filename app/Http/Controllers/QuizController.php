<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function start() {
        $categories = Category::all();
        return view('quiz.start', compact('categories'));
    }


    public function begin(Request $request) {
        $data = $request->validate([
            'category_id'=>'required|exists:categories,id',
            'difficulty'=>'required|in:easy,medium,hard',
            'count'=>'required|integer|min:1|max:20'
        ]);

        $questions = Question::where('category_id',$data['category_id'])
            ->where('difficulty',$data['difficulty'])
            ->inRandomOrder()
            ->take($data['count'])
            ->get();

        session([
            'quiz.questions' => $questions->pluck('id')->toArray(),
            'quiz.index' => 0,
            'quiz.answers' => [],
            'quiz.selected' => [],
        ]);

        return redirect()->route('quiz.question');
    }

    public function showQuestion() {
        $questions = session('quiz.questions', []);
        $index = session('quiz.index', 0);

        if (empty($questions)) {
            return redirect()->route('quiz.start');
        }

        if (!isset($questions[$index])) {
            return redirect()->route('quiz.result');
        }

        $question = Question::with(['options', 'category'])->find($questions[$index]);
        $total = count($questions);
        $isLast = $index === $total - 1;
        $hasPrevious = $index > 0;
        $selected = session('quiz.selected', []);
        $selectedOptionId = $selected[$question->id] ?? null;

        return view('quiz.question', compact('question', 'isLast', 'hasPrevious', 'selectedOptionId'));
    }

    public function submitAnswer(Request $request) {
        $request->validate([
            'option_id'=>'required|exists:options,id'
        ]);

        $option = Option::findOrFail($request->option_id);

        $questions = session('quiz.questions', []);
        $index = session('quiz.index', 0);

        if (!isset($questions[$index])) {
            return redirect()->route('quiz.result');
        }

        $questionId = $questions[$index];

        if ($option->question_id !== $questionId) {
            return back()->withErrors(['option_id' => 'Invalid option selected.']);
        }

        $answers = session('quiz.answers', []);
        $answers[$questionId] = $option->is_correct;

        $selected = session('quiz.selected', []);
        $selected[$questionId] = $option->id;

        $nextIndex = $index + 1;

        session([
            'quiz.answers' => $answers,
            'quiz.selected' => $selected,
            'quiz.index' => $nextIndex,
        ]);

        if ($nextIndex >= count($questions)) {
            return redirect()->route('quiz.result');
        }

        return redirect()->route('quiz.question');
    }

    public function previousQuestion()
    {
        $index = session('quiz.index', 0);
        $questions = session('quiz.questions', []);

        if ($index <= 0 || empty($questions)) {
            return redirect()->route('quiz.question');
        }

        session(['quiz.index' => $index - 1]);

        return redirect()->route('quiz.question');
    }

    public function result() {
        $answers = session('quiz.answers', []);
        $correct = collect($answers)->filter()->count();
        $questions = session('quiz.questions', []);

        $view = view('quiz.result', [
            'correct' => $correct,
            'total' => count($questions)
        ]);

        session()->forget(['quiz.questions', 'quiz.index', 'quiz.answers', 'quiz.selected']);

        return $view;
    }
}
