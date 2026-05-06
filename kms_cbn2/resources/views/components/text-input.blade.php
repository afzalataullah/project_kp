@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-white/10 bg-deep-700 text-white focus:border-neon-cyan focus:ring-neon-cyan rounded-xl shadow-inner placeholder-slate-500']) }}>
