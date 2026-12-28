<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Services\PolicyAiService;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class PolicyAiController extends Controller
{
    public function summarize(Request $request, Policy $policy, PolicyAiService $ai)
    {
        abort_unless($policy->agency_id === $request->user()->agency_id,404);\n        if ($request->user()->role === 'agent') {\n            abort_unless($policy->assigned_agent_id === $request->user()->id, 404);\n        }
        $data = $request->validate(['consent'=>['accepted']]);
        try {
            $summary = $ai->summarize($policy->load(['insurer','product']));
            return back()->with('ai_summary',$summary);
        } catch (RuntimeException $e) {
            return back()->withErrors(['ai'=>$e->getMessage()]);
        } catch (Throwable $e) {
            report($e);
            return back()->withErrors(['ai'=>'The AI service could not complete this request. Please try again later.']);
        }
    }
}