<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWordRequest;
use App\Http\Requests\UpdateWordRequest;
use App\Http\Resources\WordResource;
use App\Models\Word;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class WordApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return WordResource::collection(
            request()->user()->words()->latest()->get()
        );
    }

    public function store(StoreWordRequest $request): WordResource
    {
        $word = $request->user()->words()->create($request->validated());

        return new WordResource($word);
    }

    public function show(Word $word): WordResource
    {
        $this->authorize('view', $word);

        return new WordResource($word);
    }

    public function update(UpdateWordRequest $request, Word $word): WordResource
    {
        $this->authorize('update', $word);

        $word->update($request->validated());

        return new WordResource($word);
    }

    public function destroy(Word $word): Response
    {
        $this->authorize('delete', $word);

        $word->delete();

        return response()->noContent();
    }
}
