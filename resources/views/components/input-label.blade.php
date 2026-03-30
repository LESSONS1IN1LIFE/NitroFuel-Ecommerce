@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-nitro-textMuted mb-1 uppercase tracking-wider text-xs']) }}>
    {{ $value ?? $slot }}
</label>
