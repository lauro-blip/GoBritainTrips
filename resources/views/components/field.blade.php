@props(['name', 'label', 'form', 'type' => 'text', 'required' => false, 'options' => null, 'placeholder' => null, 'autocomplete' => null, 'rows' => 3, 'value' => null, 'old' => false, 'compact' => false, 'icon' => null, 'min' => null])
@php
    $id = $form.'-'.$name;
    // A date input has no placeholder to carry the label, so its label stays visible in compact forms.
    $showLabel = ! $compact || $type === 'date';
    // Server errors/old input only for the form that was actually submitted (non-JS fallback).
    $serverError = $old ? $errors->first($name) : null;
    $current = $old ? old($name, $value) : $value;
    $describedBy = $id.'-error';
    // compact (popup forms): the label is visually hidden (still read by screen readers) and the placeholder carries it.
    if ($compact && ! in_array($type, ['select', 'date'], true)) {
        $placeholder = $label.($required ? ' *' : '');
    }
@endphp
<div {{ $attributes->only('class') }}>
    @php $ic = $compact && $icon && $type !== 'textarea'; @endphp
    <label for="{{ $id }}" class="{{ $showLabel ? 'field-label' : 'sr-only' }}">{{ $label }}@if($required) <span aria-hidden="true">*</span><span class="sr-only">(required)</span>@endif</label>
 <div class="{{ $ic ? 'field-wrap' : '' }}">
    @if($ic)<x-icon :name="$icon" class="field-icon" />@endif
    @if($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" class="field-input {{ $ic ? 'has-icon' : '' }}" @required($required) aria-describedby="{{ $describedBy }}"
                :aria-invalid="errors.{{ $name }} ? 'true' : 'false'" @if($serverError) aria-invalid="true" @endif>
            @foreach($options as $val => $text)
                <option value="{{ $val }}" @selected((string) $current === (string) $val)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" class="field-input" maxlength="3000" @required($required) placeholder="{{ $placeholder }}"
                  aria-describedby="{{ $describedBy }}" :aria-invalid="errors.{{ $name }} ? 'true' : 'false'">{{ $current }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" class="field-input {{ $ic ? 'has-icon' : '' }}" value="{{ $current }}" @required($required) @if($min) min="{{ $min }}" @endif
               @if($placeholder) placeholder="{{ $placeholder }}" @endif @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               aria-describedby="{{ $describedBy }}" :aria-invalid="errors.{{ $name }} ? 'true' : 'false'" @if($serverError) aria-invalid="true" @endif>
    @endif
    </div>
    <p id="{{ $describedBy }}" class="field-error" x-show="errors.{{ $name }}" x-text="errors.{{ $name }}" x-cloak aria-live="polite"></p>
    @if($serverError)<p class="field-error">{{ $serverError }}</p>@endif
</div>
