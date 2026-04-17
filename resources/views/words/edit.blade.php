<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-amber-700">Words</p>
                <h2 class="text-2xl font-semibold text-slate-900">Edit word</h2>
            </div>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                Back to dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('words.update', $word) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="text" :value="__('Word')" />
                        <x-text-input id="text" name="text" type="text" class="mt-1 block w-full" :value="old('text', $word->text)" required autofocus maxlength="120" />
                        <x-input-error :messages="$errors->get('text')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>
                            {{ __('Update Word') }}
                        </x-primary-button>

                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-800">
                            Cancel
                        </a>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
