@props(['name', 'label', 'type' => 'text', 'required' => false, 'hint' => null, 'bag' => 'default', 'id' => null, 'value' => null])
{{-- Label + control + error, wired for screen readers. Use the slot for selects and textareas. --}}
@php
    $id ??= 'f-'.str_replace(['.', '[', ']'], '-', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $error = $errors->getBag($bag)->first($errorKey);
    $describedBy = collect([$hint ? $id.'-hint' : null, $error ? $id.'-error' : null])->filter()->implode(' ');
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="form-label">{{ $label }}@if ($required) <span class="text-danger" aria-hidden="true">*</span>@endif</label>
    @if ($slot->isEmpty())
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($errorKey, $value) }}"
               class="form-control" @if ($required) required aria-required="true" @endif
               @if ($error) aria-invalid="true" @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               {{ $attributes->except('class') }}>
    @else
        {{ $slot }}
    @endif
    @if ($hint)
        <p id="{{ $id }}-hint" class="form-hint">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="form-error">{{ $error }}</p>
    @endif
</div>
