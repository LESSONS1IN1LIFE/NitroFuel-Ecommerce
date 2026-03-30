@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-white/20 bg-nitro-dark text-white focus:border-nitro-accent focus:ring-nitro-accent rounded-lg shadow-sm placeholder-white/30']) }}>
