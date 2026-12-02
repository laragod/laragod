@props(['name', 'label', 'type' => 'text', 'required' => false, 'maxlength' => null, 'placeholder' => '', 'autocomplete' => null])

<div>
    <x-form-label :for="$name" :required="$required">{{ $label }}</x-form-label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}"
        @if($required) required @endif @if($maxlength) maxlength="{{ $maxlength }}" @endif @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif class="form-control">
</div>
