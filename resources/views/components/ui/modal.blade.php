@props(['open' => 'modalOpen', 'title' => '', 'titleExpr' => null, 'subtitle' => null, 'maxWidth' => 'md', 'zIndex' => 'z-50'])

@php
    $width = match ($maxWidth) {
        'sm' => 'max-w-sm',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        '4xl' => 'max-w-4xl',
        '5xl' => 'max-w-5xl',
        'full' => 'max-w-full',
        default => 'max-w-md',
    };
    $hasHeader = filled($title) || filled($titleExpr);
@endphp

<div x-show="{{ $open }}" x-cloak
    role="dialog"
    aria-modal="true"
    @keydown.escape.window="{{ $open }} = false"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-[#0A0E2E]/60 backdrop-blur-sm flex items-center justify-center {{ $zIndex }} p-4">

    <div x-show="{{ $open }}"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="{{ $open }} = false"
        class="bg-white rounded-2xl w-full {{ $width }} p-5 sm:p-6 max-h-[90vh] overflow-y-auto overscroll-contain whitespace-normal text-left shadow-2xl border border-[#DEE2E7]">

        @if ($hasHeader)
            <div class="flex items-start justify-between gap-3 mb-5 pb-3.5 border-b border-[#DEE2E7]">
                <div class="min-w-0">
                    @if ($titleExpr)
                        <h2 class="text-base font-bold text-[#181B21] tracking-tight" x-text="{{ $titleExpr }}"></h2>
                    @else
                        <h2 class="text-base font-bold text-[#181B21] tracking-tight">{{ $title }}</h2>
                    @endif
                    @if ($subtitle)
                        <p class="text-xs text-[#495465] mt-0.5">{{ $subtitle }}</p>
                    @endif
                </div>
                <button @click="{{ $open }} = false" type="button" aria-label="Tutup modal"
                    class="w-9 h-9 rounded-xl flex items-center justify-center text-[#495465] hover:text-[#181B21] hover:bg-[#F7F8F9] transition-colors shrink-0 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <x-heroicon-o-x-mark class="w-5 h-5" />
                </button>
            </div>
        @endif

        {{ $slot }}
    </div>
</div>