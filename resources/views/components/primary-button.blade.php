<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-nitro-accent border border-transparent rounded-md font-bold text-xs text-black uppercase tracking-widest hover:bg-white hover:text-black focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-nitro-accent focus:ring-offset-2 focus:ring-offset-nitro-dark transition ease-in-out duration-150 shadow-[0_0_15px_rgba(184,255,44,0.3)]']) }}>
    {{ $slot }}
</button>
