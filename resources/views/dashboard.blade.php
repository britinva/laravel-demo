<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-amber-700">Words</p>
                <h2 class="text-2xl font-semibold text-slate-900">
                    {{ __("Your word list") }}
                </h2>
            </div>
            <p class="text-sm text-slate-500">{{ $words->count() }} saved</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:px-6 lg:grid-cols-[320px,1fr] lg:px-8">
            <section class="rounded-3xl border border-amber-200 bg-white/95 p-6 shadow-sm">
                <div class="space-y-2">
                    <p class="text-sm font-medium uppercase tracking-[0.3em] text-amber-700">Add word</p>
                    <h3 class="text-xl font-semibold text-slate-900">Capture a new word</h3>
                    <p class="text-sm text-slate-600">Keep the first version lightweight and focused on one word at a time.</p>
                </div>

                <form method="POST" action="{{ route('words.store') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="text" :value="__('Word')" />
                        <x-text-input id="text" name="text" type="text" class="mt-1 block w-full" :value="old('text')" required autofocus maxlength="120" />
                        <x-input-error :messages="$errors->get('text')" class="mt-2" />
                    </div>

                    <x-primary-button>
                        {{ __('Save Word') }}
                    </x-primary-button>
                </form>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white/95 p-6 shadow-sm">
                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        @switch(session('status'))
                            @case('word-created')
                                Word created.
                                @break
                            @case('word-updated')
                                Word updated.
                                @break
                            @case('word-deleted')
                                Word deleted.
                                @break
                        @endswitch
                    </div>
                @endif

                <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900">Saved words</h3>
                        <p class="text-sm text-slate-500">Edit or remove words as you refine the list.</p>
                    </div>
                </div>

                @if ($words->isEmpty())
                    <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center">
                        <p class="text-lg font-medium text-slate-700">No words yet.</p>
                        <p class="mt-2 text-sm text-slate-500">Add your first word using the form on the left.</p>
                    </div>
                @else
                    <div class="mt-6 space-y-3">
                        @foreach ($words as $word)
                            <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-lg font-semibold text-slate-900">{{ $word->text }}</p>
                                    <p class="text-sm text-slate-500">Updated {{ $word->updated_at->diffForHumans() }}</p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <a href="{{ route('words.edit', $word) }}" class="inline-flex items-center rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:text-slate-900">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('words.destroy', $word) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="inline-flex items-center rounded-full border border-rose-200 px-4 py-2 text-sm font-medium text-rose-700 transition hover:border-rose-300 hover:text-rose-900">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
