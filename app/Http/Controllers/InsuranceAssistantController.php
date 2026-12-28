<?php

namespace App\Http\Controllers;

use App\Services\InsuranceAssistantService;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class InsuranceAssistantController extends Controller
{
    public function index()
    {
        return view('assistant.index');
    }

    public function ask(Request $request, InsuranceAssistantService $assistant)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:1000'],
            'ai_consent' => ['accepted'],
        ]);

        try {
            $answer = $assistant->answer(
                (int) $request->user()->agency_id,
                $validated['question'],
                $request->user()->locale ?? 'en'
            );

            return redirect()->route('assistant.index')
                ->with('assistant_question', $validated['question'])
                ->with('assistant_answer', $answer);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['assistant' => $exception->getMessage()])->withInput();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'assistant' => 'The AI assistant could not answer right now. Please try again later.',
            ])->withInput();
        }
    }
}
