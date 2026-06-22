@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false])
<div>
    <label for="{{ $name }}" class="label">{{ $label }} @if($required)<span class="text-rose-500">*</span>@endif</label>
    <input id="{{ $attributes->get('id', $name) }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $required ? 'required' : '' }} {{ $attributes->except('id')->merge(['class' => 'field']) }}>
    @error($name)<p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
</div>
