<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWordRequest;
use App\Http\Requests\UpdateWordRequest;
use App\Models\Word;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WordController extends Controller
{
    public function index(): View
    {
        $words = auth()->user()
            ->words()
            ->latest()
            ->get();

        return view('dashboard', [
            'words' => $words,
        ]);
    }

    public function store(StoreWordRequest $request): RedirectResponse
    {
        $request->user()->words()->create($request->validated());

        return to_route('dashboard')->with('status', 'word-created');
    }

    public function edit(Word $word): View
    {
        $this->authorize('update', $word);

        return view('words.edit', [
            'word' => $word,
        ]);
    }

    public function update(UpdateWordRequest $request, Word $word): RedirectResponse
    {
        $this->authorize('update', $word);

        $word->update($request->validated());

        return to_route('dashboard')->with('status', 'word-updated');
    }

    public function destroy(Word $word): RedirectResponse
    {
        $this->authorize('delete', $word);

        $word->delete();

        return to_route('dashboard')->with('status', 'word-deleted');
    }
}
