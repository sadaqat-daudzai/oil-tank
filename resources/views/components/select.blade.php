@props(['label', 'name', 'required' => false])
<div>
    <label for="{{ $name }}" class="label">{{ $label }} @if($required)<span class="text-rose-500">*</span>@endif</label>
    <select id="{{ $attributes->get('id', $name) }}" name="{{ $name }}" {{ $required ? 'required' : '' }} {{ $attributes->except('id')->merge(['class' => 'field']) }}>{{ $slot }}</select>
    @error($name)<p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
</div>
