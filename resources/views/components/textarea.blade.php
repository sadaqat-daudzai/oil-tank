@props(['label', 'name', 'value' => null, 'required' => false])
<div>
    <label for="{{ $name }}" class="label">{{ $label }} @if($required)<span class="text-rose-500">*</span>@endif</label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $required ? 'required' : '' }} {{ $attributes->merge(['class' => 'field min-h-24']) }}>{{ old($name, $value) }}</textarea>
    @error($name)<p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
</div>
