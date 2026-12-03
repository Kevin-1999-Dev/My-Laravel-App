<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLearningNoteRequest;
use App\Http\Requests\UpdateLearningNoteRequest;
use App\Models\LearningNote;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LearningNoteController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'version' => ['nullable', Rule::in(['13', '14', '15'])],
            'status' => ['nullable', Rule::in(['pending', 'done'])],
        ]);

        $learningNotes = LearningNote::filter($filters)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $hasFilters = collect($filters)->filter()->isNotEmpty();

        return view('learning-notes.index', compact('learningNotes', 'filters', 'hasFilters'));
    }

    public function create(): View
    {
        return view('learning-notes.create');
    }

    public function store(StoreLearningNoteRequest $request): RedirectResponse
    {
        LearningNote::create($request->validated());

        return redirect()->route('learning-notes.index')
            ->with('status', 'Learning note created successfully.');
    }

    public function edit(LearningNote $learningNote): View
    {
        return view('learning-notes.edit', compact('learningNote'));
    }

    public function update(UpdateLearningNoteRequest $request, LearningNote $learningNote): RedirectResponse
    {
        $learningNote->update($request->validated());

        return redirect()->route('learning-notes.index')
            ->with('status', 'Learning note updated successfully.');
    }

    public function destroy(LearningNote $learningNote): RedirectResponse
    {
        $learningNote->delete();

        return redirect()->route('learning-notes.index')
            ->with('status', 'Learning note deleted successfully.');
    }
}
