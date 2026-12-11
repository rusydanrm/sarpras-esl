@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl font-medium text-xs sm:text-sm text-emerald-800 flex items-start gap-2.5 shadow-sm']) }}>
        <x-heroicon-o-check-circle class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
        <span class="leading-relaxed">{{ $status }}</span>
    </div>
@endif
