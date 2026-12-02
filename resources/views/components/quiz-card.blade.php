@props(['steps', 'formName' => 'hero_quiz'])
@php
    $quizIcons = ['spring' => 'quiz-spring', 'summer' => 'quiz-summer', 'autumn' => 'quiz-autumn', 'winter' => 'quiz-winter', 'coach' => 'quiz-coach', 'car' => 'quiz-car', 'chauffeur' => 'quiz-chauffeur', 'help' => 'quiz-help'];
    $keys = $steps->pluck('key')->values()->all();
    $map = $steps->mapWithKeys(fn ($s) => [$s->key => $s->activeOptions->pluck('label', 'value')->all()])->all();
@endphp
{{-- Hero quiz. Steps and options come from the database (admin > Quiz). Without JavaScript only the final contact form shows. --}}
<div x-data="quiz(@js($keys), @js($map), @js($steps->where('type', '!=', 'tiles')->pluck('key')->values()->all()))" x-ref="card" class="border-4 border-highlight bg-white p-5 text-ink shadow-card sm:p-6" id="quiz">
    <p class="text-center text-sm font-bold uppercase tracking-[0.2em] text-brand">Start your adventure</p>

    <p class="quiz-count mt-2 text-center text-xs font-semibold uppercase tracking-wider text-ink" x-text="counter" aria-live="polite"></p>

    <div class="mt-2 h-2 overflow-hidden rounded-full bg-surface-alt" role="progressbar" aria-label="Quiz progress" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
        <div class="h-full rounded-full bg-accent transition-all" :style="`width:${progress}%`" style="width:0%"></div>
    </div>

    <div class="quiz-steps mt-5 min-h-[17rem]" x-show="!final">
        @foreach($steps as $i => $step)
            <fieldset x-show="step === {{ $i }}" x-cloak class="fade-up">
                <legend class="mb-4 w-full text-center font-serif text-2xl font-semibold text-brand">
                    <span data-step-heading tabindex="-1" class="outline-none">{{ $step->question }}</span>
                </legend>

                @if($step->type === 'tiles')
                    <div class="grid gap-3 {{ $step->activeOptions->count() === 2 ? 'grid-cols-2' : 'grid-cols-2 sm:grid-cols-2' }}">
                        @foreach($step->activeOptions as $opt)
                            <button type="button" class="tile" :aria-pressed="answers['{{ $step->key }}'] === @js($opt->value) ? 'true' : 'false'"
                                    @click="pick('{{ $step->key }}', @js($opt->value))">
                                @if($opt->icon)<x-icon :name="$quizIcons[$opt->icon] ?? $opt->icon" class="{{ in_array($opt->icon, ['england', 'wales']) ? 'h-8 w-12' : (isset($quizIcons[$opt->icon]) ? 'h-12 w-12 text-black' : 'h-10 w-10 text-black') }}" />@endif
                                <span>{{ $opt->label }}</span>
                            </button>
                        @endforeach
                    </div>
                @else
                    <label for="quiz-{{ $step->key }}" class="sr-only">{{ $step->question }}</label>
                    {{-- No Next button: picking an option moves on (keyboard: arrows to browse, Enter to continue) --}}
                    <select id="quiz-{{ $step->key }}" class="field-input" x-model="answers['{{ $step->key }}']" aria-describedby="quiz-{{ $step->key }}-hint"
                            @keydown="selectKeydown($event, {{ $i }})" @change="selectChange($event, {{ $i }})">
                        <option value="">Select…</option>
                        @foreach($step->activeOptions as $opt)
                            <option value="{{ $opt->value }}">{{ $opt->label }}</option>
                        @endforeach
                    </select>
                    <p id="quiz-{{ $step->key }}-hint" class="sr-only">Choose an option to continue. With the keyboard, use the arrow keys, then press Enter.</p>
                @endif

                <div class="mt-4 text-center">
                    <button type="button" class="link text-sm" x-show="step > 0" @click="back()">&larr; Back</button>
                    <button type="button" class="ml-4 text-sm text-ink underline underline-offset-2 hover:text-brand" x-show="step > 1" x-cloak @click="restart()">Start again</button>
                </div>
            </fieldset>
        @endforeach
    </div>

    {{-- Final step: contact details (also the whole card when JavaScript is off) --}}
    <div class="quiz-final mt-5" :class="{ 'is-shown': final }">
        <h3 class="mb-1 text-center font-serif text-2xl font-semibold text-brand"><span data-step-heading tabindex="-1" class="outline-none">Where should we send your quote?</span></h3>
        <template x-if="Object.keys(labels).length">
            <ul class="mb-4 flex flex-wrap justify-center gap-1.5 text-xs" aria-label="Your answers">
                <template x-for="(label, key) in labels" :key="key"><li class="rounded-full bg-surface-alt px-2.5 py-1 font-medium text-brand" x-text="label"></li></template>
            </ul>
        </template>
        <x-enquiry-form :form-name="$formName" uid="quiz" :quiz="true" :quiz-keys="$keys" submit="Get my free quote" />
        <div class="mt-3 text-center"><button type="button" class="link text-sm" @click="back()" x-show="final" x-cloak>&larr; Back</button></div>
    </div>

    <p class="mt-4 flex items-center justify-center gap-1.5 text-center text-xs font-medium text-ink"><x-icon name="lock" class="h-4 w-4" /> Takes less than 30 seconds</p>
    @if(($promise = trim((string) setting('response_promise'))) !== '' && ! str_contains($promise, '[CONFIRM'))<p class="mt-1 text-center text-xs font-medium text-brand">{{ $promise }}</p>@endif
</div>
