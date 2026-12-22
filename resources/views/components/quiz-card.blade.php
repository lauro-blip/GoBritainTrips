@props(['steps', 'formName' => 'hero_quiz', 'package' => null])
@php
    $qHeading = trim((string) setting('quiz_heading')) ?: 'Your Britain Trip, In 30 Seconds';
    $qAssure = array_values(array_filter([
        trim((string) setting('quiz_assure_1')) ?: 'Your Data Stays Private',
        trim((string) setting('quiz_assure_2')) ?: 'Free. No Obligation',
        trim((string) setting('quiz_assure_3')) ?: 'Support All the Way',
    ]));
    $quizIcons = ['spring' => 'quiz-spring', 'summer' => 'quiz-summer', 'autumn' => 'quiz-autumn', 'winter' => 'quiz-winter', 'coach' => 'quiz-coach', 'car' => 'quiz-car', 'chauffeur' => 'quiz-chauffeur', 'help' => 'quiz-help'];
    $keys = $steps->pluck('key')->values()->all();
    $map = $steps->mapWithKeys(fn ($s) => [$s->key => $s->activeOptions->pluck('label', 'value')->all()])->all();
@endphp
{{-- Hero quiz. Steps and options come from the database (admin > Quiz). Without JavaScript only the final contact form shows. --}}
<div x-data="quiz(@js($keys), @js($map), @js($steps->where('type', '!=', 'tiles')->pluck('key')->values()->all()))" x-ref="card" class="relative z-10 overflow-hidden bg-white text-ink shadow-card" id="quiz">
    {{-- Navy header band: rating pill + title (title editable in Admin > Trust & tracking > Quiz box) --}}
    <div class="on-dark bg-brand px-5 py-6 text-center text-white sm:px-6">
        <p class="inline-flex max-w-full items-center justify-center gap-x-2 rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-[11px] sm:gap-x-3 sm:text-sm">
            <span class="flex shrink-0 -space-x-1.5" aria-hidden="true">
                @foreach([['JP', 'bg-success text-white'], ['SL', 'bg-highlight text-brand-dark'], ['MR', 'bg-accent text-brand-dark'], ['AT', 'bg-surface-alt text-brand-dark']] as [$ini, $cls])
                    <span class="grid h-6 w-6 place-items-center rounded-full border border-white/80 text-[8px] font-bold sm:h-7 sm:w-7 sm:text-[10px] {{ $cls }}">{{ $ini }}</span>
                @endforeach
            </span>
            <span class="h-4 w-px bg-white/30" aria-hidden="true"></span>
            <span class="flex shrink-0 text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-3 w-3 sm:h-3.5 sm:w-3.5" />@endfor</span>
            <span class="whitespace-nowrap"><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span>
        </p>
        <h2 class="mt-4 text-balance !font-serif !text-2xl !leading-tight !text-white sm:!text-3xl">{{ $qHeading }}</h2>
    </div>

    <div class="p-5 sm:p-6">
    <div class="quiz-steps" x-show="!final">
        @foreach($steps as $i => $step)
            <fieldset x-show="step === {{ $i }}" @if($i) x-cloak @endif class="fade-up">
                <legend class="mb-4 w-full text-center font-serif text-xl font-semibold text-brand sm:text-2xl">
                    <span data-step-heading tabindex="-1" class="outline-none">{{ $step->question }}</span>
                </legend>

                @if($step->type === 'tiles')
                    <div class="grid gap-3 {{ $step->activeOptions->count() === 2 ? 'grid-cols-2' : 'grid-cols-2 sm:grid-cols-2' }}">
                        @foreach($step->activeOptions as $opt)
                            <button type="button" class="tile" :aria-pressed="answers['{{ $step->key }}'] === @js($opt->value) ? 'true' : 'false'"
                                    @click="pick('{{ $step->key }}', @js($opt->value))">
                                @if($opt->icon)<x-icon :name="$quizIcons[$opt->icon] ?? $opt->icon" class="{{ in_array($opt->icon, ['england', 'wales']) ? 'h-12 w-12 rounded-full border border-line' : (isset($quizIcons[$opt->icon]) ? 'h-12 w-12 text-black' : 'h-10 w-10 text-black') }}" />@endif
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
    <div class="quiz-final" :class="{ 'is-shown': final }">
        <h3 class="mb-1 text-center font-serif text-2xl font-semibold text-brand"><span data-step-heading tabindex="-1" class="outline-none">Where should we send your quote?</span></h3>
        <template x-if="Object.keys(labels).length">
            <ul class="mb-4 flex flex-wrap justify-center gap-1.5 text-xs" aria-label="Your answers">
                <template x-for="(label, key) in labels" :key="key"><li class="rounded-full bg-surface-alt px-2.5 py-1 font-medium text-brand" x-text="label"></li></template>
            </ul>
        </template>
        <x-enquiry-form :form-name="$formName" :package="$package" uid="quiz" :quiz="true" :quiz-keys="$keys" submit="Get my free quote" />
        <div class="mt-3 text-center"><button type="button" class="link text-sm" @click="back()" x-show="final" x-cloak>&larr; Back</button></div>
    </div>

    <ul class="mt-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs text-ink sm:text-[13px]" aria-label="Our promise">
        @foreach($qAssure as $k => $line)
            <li class="flex items-center gap-1.5"><x-icon :name="['lock', 'check', 'headset'][$k] ?? 'check'" class="h-4 w-4 shrink-0" /> {{ $line }}</li>
        @endforeach
    </ul>
    @if(($promise = trim((string) setting('response_promise'))) !== '' && ! str_contains($promise, '[CONFIRM'))<p class="mt-2 text-center text-xs font-medium text-brand">{{ $promise }}</p>@endif
    </div>
</div>
