@props(['variant' => 'default', 'dot' => false])

@php
    $style = match ($variant) {
        'success' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
        'warning' => 'bg-amber-50 text-amber-800 border border-amber-200',
        'danger' => 'bg-red-50 text-red-800 border border-red-200',
        'primary', 'navy' => 'bg-[#120F8B]/10 text-[#120F8B] border border-[#120F8B]/20',
        'info' => 'bg-blue-50 text-blue-800 border border-blue-200',
        'accent' => 'bg-amber-50 text-amber-900 border border-amber-300',
        default => 'bg-slate-100 text-[#495465] border border-[#DEE2E7]',
    };
    $dotColor = match ($variant) {
        'success' => 'bg-[#10B981]',
        'warning', 'accent' => 'bg-[#F59E0B]',
        'danger' => 'bg-[#EF4444]',
        'primary', 'navy' => 'bg-[#120F8B]',
        'info' => 'bg-blue-600',
        default => 'bg-slate-400',
    };
@endphp

<span {{ $attributes->merge(['class' => "px-2.5 py-0.5 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 whitespace-nowrap $style"]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $dotColor }}" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>