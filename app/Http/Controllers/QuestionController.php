<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::all();
        return view('questions.index', compact('questions'));
    }

    public function create()
    {
        return view('questions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|string|in:A,B,C,D',
        ]);

        Question::create($request->all());
        return redirect()->route('questions.index')->with('success', 'Question added successfully!');
    }

    public function edit(Question $question)
    {
        return view('questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|string|in:A,B,C,D',
        ]);

        $question->update($request->all());
        return redirect()->route('questions.index')->with('success', 'Question updated successfully!');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('questions.index')->with('success', 'Question deleted successfully!');
    }

    // صفحة الامتحان
    public function exam()
    {
        $questions = Question::all();
        return view('questions.exam', compact('questions'));
    }

    // عند تسليم الامتحان
    public function submitExam(Request $request)
    {
        $score = 0;
        $answers = $request->except('_token');

        foreach ($answers as $id => $answer) {
            $question = Question::find($id);
            if ($question && strtoupper($answer) == strtoupper($question->correct_answer)) {
                $score++;
            }
        }

        $total = Question::count();
        return view('questions.result', compact('score', 'total'));
    }
}