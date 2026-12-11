@if ($paginator->hasPages() || $paginator->total() > 0)
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between flex-wrap gap-4 select-none">
        {{-- Mobile View --}}
        <div class="flex items-center justify-between flex-1 sm:hidden gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 px-3.5 py-2 min-h-[40px] text-xs font-medium text-[#9EA9B9] bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl cursor-not-allowed select-none">
                    <svg class="w-3.5 h-3.5 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                    <span>Prev</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex items-center gap-1 px-3.5 py-2 min-h-[40px] text-xs font-semibold text-[#181B21] bg-white border border-[#DEE2E7] rounded-xl hover:bg-[#F7F8F9] transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <svg class="w-3.5 h-3.5 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                    <span>Prev</span>
                </a>
            @endif

            <span class="text-xs text-[#495465] font-semibold tabular-nums">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex items-center gap-1 px-3.5 py-2 min-h-[40px] text-xs font-semibold text-[#181B21] bg-white border border-[#DEE2E7] rounded-xl hover:bg-[#F7F8F9] transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <span>Next</span>
                    <svg class="w-3.5 h-3.5 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            @else
                <span class="inline-flex items-center gap-1 px-3.5 py-2 min-h-[40px] text-xs font-medium text-[#9EA9B9] bg-[#F7F8F9] border border-[#DEE2E7] rounded-xl cursor-not-allowed select-none">
                    <span>Next</span>
                    <svg class="w-3.5 h-3.5 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif
        </div>

        {{-- Desktop View --}}
        <div class="hidden sm:flex sm:items-center sm:justify-between sm:flex-1 gap-4">
            <div>
                <p class="text-[13px] text-[#495465] font-normal tabular-nums">
                    Menampilkan <span class="text-[#181B21] font-semibold">{{ $paginator->firstItem() ?? 0 }}</span> sampai <span class="text-[#181B21] font-semibold">{{ $paginator->lastItem() ?? 0 }}</span> dari <span class="text-[#181B21] font-semibold">{{ $paginator->total() }}</span> data
                </p>
            </div>

            @if ($paginator->hasPages())
                <div class="flex items-center gap-1.5 tabular-nums">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}"
                            class="w-9 h-9 flex items-center justify-center text-[#9EA9B9] cursor-not-allowed select-none">
                            <svg class="w-4 h-4 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            class="w-9 h-9 flex items-center justify-center text-[#495465] hover:text-[#181B21] hover:bg-[#F7F8F9] rounded-xl transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30"
                            aria-label="{{ __('pagination.previous') }}">
                            <svg class="w-4 h-4 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true" class="w-9 h-9 flex items-center justify-center text-xs font-semibold text-[#495465] select-none">
                                {{ $element }}
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page"
                                        class="w-9 h-9 flex items-center justify-center rounded-xl bg-[#120F8B] text-white text-xs font-bold shadow-sm select-none">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-xl text-xs font-semibold text-[#495465] hover:text-[#181B21] hover:bg-[#F7F8F9] transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30"
                                        aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                            class="w-9 h-9 flex items-center justify-center text-[#495465] hover:text-[#181B21] hover:bg-[#F7F8F9] rounded-xl transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30"
                            aria-label="{{ __('pagination.next') }}">
                            <svg class="w-4 h-4 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}"
                            class="w-9 h-9 flex items-center justify-center text-[#9EA9B9] cursor-not-allowed select-none">
                            <svg class="w-4 h-4 stroke-[2.2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </nav>
@endif
