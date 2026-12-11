@props(['variant' => 'primary', 'type' => 'button', 'size' => 'md', 'href' => null])

@php
    $style = match ($variant) {
        'primary', 'accent' => 'bg-[#ffa916] text-[#0A0E2E] font-bold hover:bg-[#ffb738] shadow-sm border border-transparent focus-visible:ring-[#ffa916]/50',
        'navy' => 'bg-[#120F8B] text-white font-semibold hover:bg-[#0A0E2E] shadow-sm border border-transparent focus-visible:ring-[#120F8B]/35',
        'outline' => 'bg-white border border-[#DEE2E7] text-[#181B21] font-semibold hover:bg-[#F7F8F9] hover:border-slate-300 shadow-sm focus-visible:ring-[#120F8B]/25',
        'danger' => 'bg-[#EF4444] text-white font-semibold hover:bg-red-700 shadow-sm border border-transparent focus-visible:ring-red-500/35',
        'danger-light' => 'bg-red-50 border border-red-200 text-red-700 font-semibold hover:bg-red-100 focus-visible:ring-red-500/30',
        'ghost' => 'bg-transparent text-[#120F8B] font-semibold hover:bg-[#120F8B]/5 border border-transparent focus-visible:ring-[#120F8B]/25',
        'excel' => 'bg-white border border-[#DEE2E7] text-[#1D6F42] font-semibold hover:bg-[#1D6F42]/5 hover:border-[#1D6F42]/40 shadow-sm focus-visible:ring-[#1D6F42]/30',
        'pdf' => 'bg-white border border-[#DEE2E7] text-[#C8102E] font-semibold hover:bg-[#C8102E]/5 hover:border-[#C8102E]/40 shadow-sm focus-visible:ring-[#C8102E]/30',
        'edit' => 'bg-white border border-[#DEE2E7] text-[#120F8B] font-semibold hover:bg-[#120F8B]/5 hover:border-[#120F8B]/35 shadow-sm focus-visible:ring-[#120F8B]/30',
        default => 'bg-[#ffa916] text-[#0A0E2E] font-bold hover:bg-[#ffb738] border border-transparent',
    };
    $sizing = match ($size) {
        'sm' => 'px-3.5 py-2 min-h-[36px] text-xs rounded-xl',
        'lg' => 'px-6 py-3 min-h-[44px] text-base rounded-xl',
        default => 'px-4 py-2.5 min-h-[40px] text-xs sm:text-sm rounded-xl',
    };
    $classes = "$sizing transition-colors duration-150 active:scale-[0.98] $style disabled:opacity-50 disabled:cursor-not-allowed disabled:active:scale-100 inline-flex items-center justify-center gap-2 cursor-pointer focus:outline-none focus-visible:ring-2";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif