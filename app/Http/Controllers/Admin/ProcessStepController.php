<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessStep;
use Illuminate\Http\Request;

class ProcessStepController extends Controller
{
    public function index()
    {
        $steps = ProcessStep::orderBy('step_number', 'asc')->get();
        return view('admin.process.index', compact('steps'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'step_number' => 'required|integer',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string',
        ]);

        ProcessStep::create($validated);
        return back()->with('success', 'Process step created successfully!');
    }

    public function update(Request $request, $id)
    {
        $step = ProcessStep::findOrFail($id);
        $validated = $request->validate([
            'step_number' => 'required|integer',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string',
        ]);

        $step->update($validated);
        return back()->with('success', 'Process step updated successfully!');
    }

    public function destroy($id)
    {
        $step = ProcessStep::findOrFail($id);
        $step->delete();
        return back()->with('success', 'Process step deleted successfully!');
    }
}
