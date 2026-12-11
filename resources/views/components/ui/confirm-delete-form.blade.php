@props(['action', 'title' => 'Hapus Data', 'message' => 'Tindakan ini tidak dapat dibatalkan.', 'buttonClass' => null, 'ariaLabel' => null])

<form method="POST" action="{{ $action }}" x-data="{ open: false }" class="inline">
    @csrf
    @method('DELETE')

    <button type="button" @click="open = true"
        aria-label="{{ $ariaLabel ?? $title }}"
        title="{{ $ariaLabel ?? $title }}"
        class="{{ $buttonClass ?? 'px-3.5 py-2 min-h-[36px] text-xs rounded-xl font-semibold transition-colors bg-red-50 text-red-700 hover:bg-red-100 inline-flex items-center gap-1.5 border border-red-200 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30 cursor-pointer' }}">
        {{ $slot }}
    </button>

    <div x-show="open" x-cloak x-transition.opacity
        role="alertdialog"
        aria-modal="true"
        @keydown.escape.window="open = false"
        class="fixed inset-0 bg-[#0A0E2E]/60 backdrop-blur-sm flex items-center justify-center z-50 p-4"
        @click.self="open = false">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 border border-[#DEE2E7] text-left whitespace-normal overscroll-contain">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-[#EF4444] shrink-0">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                </div>
                <h3 class="font-bold text-base text-[#181B21] leading-tight whitespace-normal">{{ $title }}</h3>
            </div>
            <p class="text-sm text-[#495465] mb-6 leading-relaxed whitespace-normal break-words">{{ $message }}</p>
            <div class="flex justify-end gap-2.5">
                <x-ui.button type="button" variant="outline" size="sm" @click="open = false">Batal</x-ui.button>
                <x-ui.button type="submit" variant="danger" size="sm">Ya, Hapus</x-ui.button>
            </div>
        </div>
    </div>
</form>