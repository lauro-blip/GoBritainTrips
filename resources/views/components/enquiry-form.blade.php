@props([
    'formName',                 // hero_quiz | header_modal | package_quote | package_question | contact_page | tour_type_quote | cta_form
    'package' => null,          // App\Models\Package, sent with the enquiry
    'extras' => false,          // also ask time of year, group size and nights
    'submit' => 'Send my enquiry',
    'uid' => null,              // unique id prefix when the same form appears twice on a page
    'quiz' => false,            // inside the hero quiz: add the quiz answers as hidden fields
    'quizKeys' => [],
    'bindPackage' => false,     // modal: package_id / form_name come from the parent Alpine scope (packageId)
    'compact' => false,         // popup: labels hidden (placeholders instead) so the form fits without scrolling
])
@php
    $form = $uid ?: $formName.($package ? '-'.$package->id : '');
    $submitted = old('form_name') === $formName && (string) old('package_id') === (string) ($package->id ?? '');
    $siteKey = recaptcha_site_key();
@endphp
{{-- ONE form component for every enquiry form: same fields, consent, reCAPTCHA and endpoint. --}}
<div x-data="enquiryForm('{{ $formName }}')" class="enquiry-form" @focusin.once="window.renderCaptcha($el.querySelector('.captcha-slot'))">
    <div x-show="success" x-cloak role="status" class="bg-success/10 p-6 text-center text-success">
        <x-icon name="check" class="mx-auto mb-2 h-10 w-10" />
        <p class="text-lg font-semibold">Thank you! Your enquiry has been sent.</p>
        <p>Taking you to the next step&hellip;</p>
    </div>

    <form method="POST" action="{{ route('enquiry.store') }}" x-show="!success" @submit.prevent="submit" novalidate class="{{ $compact ? 'space-y-3' : 'space-y-4' }}" aria-label="Enquiry form">
        @csrf
        @if($bindPackage)
            <input type="hidden" name="form_name" :value="packageId ? 'package_quote' : '{{ $formName }}'">
            <input type="hidden" name="package_id" :value="packageId">
        @else
            <input type="hidden" name="form_name" value="{{ $formName }}">
            @if($package)<input type="hidden" name="package_id" value="{{ $package->id }}">@endif
        @endif

        @if($quiz)
            @foreach($quizKeys as $key)
                <input type="hidden" name="quiz[{{ $key }}]" :value="answers['{{ $key }}'] ?? ''">
                <input type="hidden" name="quiz_labels[{{ $key }}]" :value="labels['{{ $key }}'] ?? ''">
            @endforeach
        @endif

        {{-- Honeypot: humans never see or fill this --}}
        <div class="hp-field" aria-hidden="true">
            <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <p x-show="formError" x-text="formError" x-cloak class="bg-danger/10 p-3 text-sm font-semibold text-danger" role="alert"></p>
        @if($submitted && $errors->any())
            <p class="bg-danger/10 p-3 text-sm font-semibold text-danger" role="alert">Please check the highlighted fields.</p>
        @endif

        @if($compact)<p class="form-group-title">Your details</p>@endif
        <div class="grid gap-4 sm:grid-cols-2 {{ $compact ? '!gap-3' : '' }}">
            <x-field name="first_name" icon="users" label="First name" :form="$form" required autocomplete="given-name" :old="$submitted" :compact="$compact" />
            <x-field name="last_name" icon="users" label="Last name" :form="$form" required autocomplete="family-name" :old="$submitted" :compact="$compact" />
        </div>
        <x-field name="email" icon="mail" type="email" label="Email" :form="$form" required autocomplete="email" :old="$submitted" :compact="$compact" />

        <div>
            @if($compact)
                <span class="sr-only" id="{{ $form }}-phone-label">Phone (required)</span>
            @else
                <span class="field-label" id="{{ $form }}-phone-label">Phone <span aria-hidden="true">*</span><span class="sr-only">(required)</span></span>
            @endif
            {{-- Picking a country writes its dial code into the number field (enquiryForm.dialChange in app.js); the server then checks the whole number. --}}
            <div class="grid grid-cols-[minmax(0,10.5rem)_1fr] gap-2" role="group" aria-labelledby="{{ $form }}-phone-label">
                <div>
                    <label for="{{ $form }}-country_code" class="sr-only">Country</label>
                    <select id="{{ $form }}-country_code" name="country_code" class="field-input {{ $compact ? '!px-2.5 !text-sm' : '' }}" @change="dialChange()">
                        @foreach(config('gotour.dial_codes') as $c)
                            <option value="{{ $c[0] }}" data-dial="{{ $c[2] }}" data-fill="{{ $c[3] ?? $c[2] }}" @selected(old('country_code', config('gotour.default_country')) === $c[0])>{{ $c[1] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="{{ $compact ? 'field-wrap' : '' }}">
                    <label for="{{ $form }}-phone" class="sr-only">Phone number</label>
                    @if($compact)<x-icon name="phone" class="field-icon" />@endif
                    <input id="{{ $form }}-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" class="field-input {{ $compact ? 'has-icon' : '' }}" required maxlength="30"
                           placeholder="Phone number *" value="{{ $submitted ? old('phone') : '' }}" @input="phoneTyped()"
                           aria-describedby="{{ $form }}-phone-error" :aria-invalid="errors.phone || errors.country_code ? 'true' : 'false'">
                </div>
            </div>
            <p id="{{ $form }}-phone-error" class="field-error" x-show="errors.phone || errors.country_code" x-text="errors.phone || errors.country_code" x-cloak aria-live="polite"></p>
            @if($submitted && $errors->first('phone'))<p class="field-error">{{ $errors->first('phone') }}</p>@endif
        </div>

        @if($quiz)
        <details class="group border border-brand-soft/20 bg-surface" @if($submitted && ($errors->has('travel_date') || $errors->has('second_quote') || $errors->has('message'))) open @endif>
            <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-2 px-3 py-2 text-sm font-semibold text-brand"><span>Add more details <span class="font-normal text-ink">(optional)</span></span><x-icon name="chevron-down" class="h-4 w-4 transition group-open:rotate-180" /></summary>
            <div class="space-y-4 px-3 pb-4 pt-2">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-field name="travel_date" type="date" :min="now()->toDateString()" label="Preferred travel date (approx.)" :form="$form" :old="$submitted" />
                    <x-field name="second_quote" type="select" label="Would you like a second quote from a partner?" :form="$form"
                             :options="['' => 'Select…'] + config('gotour.second_quote_options')" :old="$submitted" />
                </div>

                @if($extras && ! $quiz)
                    <div class="grid gap-4 sm:grid-cols-3">
                        <x-field name="time_of_year" type="select" label="Time of year" :form="$form" :old="$submitted"
                                 :options="['' => 'Select', 'Spring' => 'Spring', 'Summer' => 'Summer', 'Autumn' => 'Autumn', 'Winter' => 'Winter']" />
                        <x-field name="group_size" type="select" label="Group size" :form="$form" :old="$submitted"
                                 :options="['' => 'Select'] + array_combine(config('gotour.group_size_options'), config('gotour.group_size_options'))" />
                        <x-field name="nights" type="select" label="Nights" :form="$form" :old="$submitted"
                                 :options="['' => 'Select'] + array_combine(config('gotour.nights_options'), config('gotour.nights_options'))" />
                    </div>
                @endif

                <x-field name="message" type="textarea" label="Special request" :form="$form" placeholder="Anything we should know?" :old="$submitted" />

            </div>
        </details>
        @else
        @if($compact)<p class="form-group-title !mt-5">Your trip</p>@endif
        <div class="grid items-end gap-4 {{ $compact ? 'grid-cols-1 sm:grid-cols-2 !gap-3' : 'sm:grid-cols-2' }}">
            <x-field name="travel_date" type="date" :min="now()->toDateString()" :label="$compact ? 'Travel date (approx.)' : 'Preferred travel date (approx.)'" :form="$form" :old="$submitted" :compact="$compact" />
            <x-field name="second_quote" icon="users" type="select" label="Would you like a second quote from a partner?" :form="$form" :compact="$compact"
                     :options="['' => $compact ? 'Second partner quote?' : 'Select…'] + config('gotour.second_quote_options')" :old="$submitted" />
        </div>

        @if($extras && ! $quiz)
            <div class="grid gap-4 {{ $compact ? 'grid-cols-2 sm:grid-cols-3 !gap-3' : 'sm:grid-cols-3' }}">
                <x-field name="time_of_year" type="select" label="Time of year" :form="$form" :old="$submitted" :compact="$compact" class="{{ $compact ? 'col-span-2 sm:col-span-1' : '' }}"
                         :options="['' => $compact ? 'Time of year' : 'Select', 'Spring' => 'Spring', 'Summer' => 'Summer', 'Autumn' => 'Autumn', 'Winter' => 'Winter']" />
                <x-field name="group_size" type="select" label="Group size" :form="$form" :old="$submitted" :compact="$compact"
                         :options="['' => $compact ? 'Group size' : 'Select'] + array_combine(config('gotour.group_size_options'), config('gotour.group_size_options'))" />
                <x-field name="nights" type="select" label="Nights" :form="$form" :old="$submitted" :compact="$compact"
                         :options="['' => $compact ? 'Nights' : 'Select'] + array_combine(config('gotour.nights_options'), config('gotour.nights_options'))" />
            </div>
        @endif

        <x-field name="message" type="textarea" label="Special request" :form="$form" placeholder="Anything we should know?" :old="$submitted" :compact="$compact" :rows="$compact ? 2 : 3" />

        @endif

        {{-- Required consent: unticked by default, wording fixed in config/gotour.php --}}
        <div>
            <div class="flex items-start gap-3">
                <input id="{{ $form }}-consent" name="consent" type="checkbox" value="1" required
                       class="mt-1 h-5 w-5 shrink-0 rounded border-brand-soft accent-brand"
                       aria-describedby="{{ $form }}-consent-error">
                <label for="{{ $form }}-consent" class="text-xs leading-relaxed text-ink">{!! consent_text() !!}</label>
            </div>
            <p id="{{ $form }}-consent-error" class="field-error" x-show="errors.consent" x-text="errors.consent" x-cloak aria-live="polite"></p>
            @if($submitted && $errors->first('consent'))<p class="field-error">{{ $errors->first('consent') }}</p>@endif
        </div>

        {{-- reCAPTCHA v2 checkbox (explicit render, loaded lazily) --}}
        <div>
            <div class="captcha-slot" data-sitekey="{{ $siteKey }}"></div>
            <noscript>
                <p class="field-error">JavaScript is needed for the security check. Please enable it, or email {{ setting('email') }}.</p>
            </noscript>
            <p class="field-error" x-show="errors['g-recaptcha-response']" x-text="errors['g-recaptcha-response']" x-cloak aria-live="polite"></p>
            @if($submitted && $errors->first('g-recaptcha-response'))<p class="field-error">{{ $errors->first('g-recaptcha-response') }}</p>@endif
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-full" :disabled="sending">
            <span x-show="!sending">{{ $submit }}</span>
            <span x-show="sending" x-cloak>Sending&hellip;</span>
        </button>
    </form>
</div>
