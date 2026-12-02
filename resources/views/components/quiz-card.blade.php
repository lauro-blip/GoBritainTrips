@props(['steps', 'formName' => 'hero_quiz'])
@php
    $qHeading = trim((string) setting('quiz_heading')) ?: 'Complete the Survey Below to Unlock Our Best Travel Packages';
    $qReviews = trim((string) setting('quiz_review_line')) ?: '4.9/5 from 456+ verified Google reviews';
    $qAssure = array_values(array_filter([
        trim((string) setting('quiz_assure_1')) ?: 'Free. No Obligation',
        trim((string) setting('quiz_assure_2')) ?: 'Your Data Stays Private',
        trim((string) setting('quiz_assure_3')) ?: 'Support All The Way',
    ]));
    $quizIcons = ['spring' => 'quiz-spring', 'summer' => 'quiz-summer', 'autumn' => 'quiz-autumn', 'winter' => 'quiz-winter', 'coach' => 'quiz-coach', 'car' => 'quiz-car', 'chauffeur' => 'quiz-chauffeur', 'help' => 'quiz-help'];
    $keys = $steps->pluck('key')->values()->all();
    $map = $steps->mapWithKeys(fn ($s) => [$s->key => $s->activeOptions->pluck('label', 'value')->all()])->all();
@endphp
{{-- Hero quiz. Steps and options come from the database (admin > Quiz). Without JavaScript only the final contact form shows. --}}
<div x-data="quiz(@js($keys), @js($map), @js($steps->where('type', '!=', 'tiles')->pluck('key')->values()->all()))" x-ref="card" class="border-4 border-highlight bg-white p-5 text-ink shadow-card sm:p-6" id="quiz">
    {{-- Heading + rating line (wording editable in Admin > Trust & tracking > Quiz box) --}}
    <h2 class="text-center !font-serif !text-xl !leading-snug !text-brand sm:!text-2xl">{{ $qHeading }}</h2>
    <p class="mt-2 flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-center text-sm font-medium text-brand">
        <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
        <span>{{ $qReviews }}</span>
    </p>

    <div class="quiz-steps mt-4 min-h-[15rem] sm:min-h-[17rem]" x-show="!final">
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
<ul class="mt-3 grid grid-cols-3 gap-2 bg-brand-dark/70 px-3 py-2.5 text-center text-[11px] font-semibold leading-tight text-white backdrop-blur-sm sm:mt-4 sm:flex sm:flex-wrap sm:justify-center sm:gap-x-6 sm:px-4 sm:py-3 sm:text-sm" aria-label="Our promise">
    @foreach($qAssure as $k => $line)
        <li class="flex flex-col items-center gap-1 sm:flex-row sm:gap-2"><x-icon :name="['check', 'lock', 'headset'][$k] ?? 'check'" class="h-5 w-5 shrink-0 text-highlight" /> <span>{{ $line }}</span></li>
    @endforeach
</ul>
