@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Sélectionner une option',
    'emptyPlaceholder' => null,
    'loadedPlaceholder' => null,
    'required' => false,
    'disabled' => false,
    'searchable' => null,
    'id' => null,
    'wrapperClass' => '',
    'labelClass' => '',
    'nativeClass' => '',
    'emptyMessage' => 'Aucune option disponible',
])
@php
    $id = $id ?: 'select-' . str_replace(['[', ']'], '-', $name) . '-' . \Illuminate\Support\Str::random(5);
    $selectedValue = old($name, $value);
    $selectOptions = collect($options)->map(function ($optionLabel, $optionValue) {
        return is_array($optionLabel)
            ? ['value' => $optionLabel['value'] ?? $optionValue, 'label' => $optionLabel['label'] ?? '', 'disabled' => $optionLabel['disabled'] ?? false]
            : ['value' => $optionValue, 'label' => $optionLabel, 'disabled' => false];
    });
    $isSearchable = $searchable ?? $selectOptions->count() > 8;
    $error = isset($errors) ? $errors->first($name) : null;
    $ariaLabel = $label ?: $attributes->get('aria-label', str_replace(['_', '[]'], ' ', $name));
@endphp
<div class="select-field {{ $wrapperClass }} {{ $error ? 'has-error' : '' }}" data-dari-select data-searchable="{{ $isSearchable ? 'true' : 'false' }}" data-placeholder="{{ $placeholder }}" data-empty-message="{{ $emptyMessage }}">
    @if ($label)
        <label class="select-label {{ $labelClass }}" id="{{ $id }}-label" for="{{ $id }}">{{ $label }}@if ($required)<span class="required-mark">*</span>@endif</label>
    @endif
    <select id="{{ $id }}" name="{{ $name }}" class="dari-select-native {{ $nativeClass }} {{ $attributes->get('class') }}" @required($required) @disabled($disabled) @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif data-placeholder="{{ $placeholder }}" data-empty-placeholder="{{ $emptyPlaceholder ?? $placeholder }}" @if ($loadedPlaceholder) data-loaded-placeholder="{{ $loadedPlaceholder }}" @endif>
        <option value="">{{ $placeholder }}</option>
        @foreach ($selectOptions as $option)
            <option value="{{ $option['value'] }}" @selected((string) $selectedValue === (string) $option['value']) @disabled($option['disabled'])>{{ $option['label'] }}</option>
        @endforeach
    </select>
    <button type="button" class="dari-select-trigger" aria-haspopup="listbox" aria-controls="{{ $id }}-options" aria-expanded="false" @if ($label) aria-labelledby="{{ $id }}-label {{ $id }}-value" @else aria-label="{{ $ariaLabel }}" @endif @if ($required) aria-required="true" @endif @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif @disabled($disabled)>
        <span class="dari-select-value" id="{{ $id }}-value">{{ $selectOptions->firstWhere('value', $selectedValue)['label'] ?? $placeholder }}</span>
        <svg class="dari-select-chevron" viewBox="0 0 20 20" aria-hidden="true"><path d="m5 7.5 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="dari-select-panel" popover="manual" aria-hidden="true">
        @if ($isSearchable)
            <div class="dari-select-search-wrap"><svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><input type="search" class="dari-select-search" placeholder="Rechercher…" autocomplete="off" aria-label="Rechercher {{ mb_strtolower($ariaLabel) }}"></div>
        @endif
        <div class="dari-select-options" id="{{ $id }}-options" role="listbox" aria-label="{{ $ariaLabel }}">
            @foreach ($selectOptions as $option)
                <button type="button" class="dari-select-option" role="option" data-value="{{ $option['value'] }}" @if ($option['disabled']) disabled @endif aria-selected="{{ (string) $selectedValue === (string) $option['value'] ? 'true' : 'false' }}">{{ $option['label'] }}</button>
            @endforeach
        </div>
        <p class="dari-select-empty" role="status" hidden>{{ $emptyMessage }}</p>
    </div>
    @if ($error)
        <p class="select-error" id="{{ $id }}-error">{{ $error }}</p>
    @endif
</div>
