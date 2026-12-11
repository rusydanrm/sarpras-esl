@props(['interactive' => false])

<div {{ $attributes->merge(['class' => 'bg-white border border-[#DEE2E7] rounded-2xl p-5 sm:p-6 shadow-sm' . ($interactive ? ' hover:border-slate-300 hover:shadow-md transition-shadow duration-150' : '')]) }}>
    {{ $slot }}
</div>