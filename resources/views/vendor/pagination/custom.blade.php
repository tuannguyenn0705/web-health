@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center">
        <div class="inline-flex flex-col items-center">
            <p class="text-xs text-[#5B7472] mb-3">
                Showing
                <span class="font-semibold font-mono text-[#0C2B2E]">{{ $paginator->firstItem() ?? 0 }}</span>
                to
                <span class="font-semibold font-mono text-[#0C2B2E]">{{ $paginator->lastItem() ?? 0 }}</span>
                of
                <span class="font-semibold font-mono text-[#0C2B2E]">{{ $paginator->total() }}</span>
                results
            </p>

            <div class="flex items-center justify-center gap-1.5">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Previous"
                          class="w-9 h-9 rounded-full border border-[#DCE8E6] bg-white text-[#5B7472]/40 flex items-center justify-center text-sm select-none cursor-default">
                        &lsaquo;
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous"
                       class="w-9 h-9 rounded-full border border-[#DCE8E6] bg-white text-[#2A4446] hover:bg-[#EDF7F4] hover:border-[#0A6E63] hover:text-[#0C2B2E] flex items-center justify-center text-sm transition select-none">
                        &lsaquo;
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true"
                              class="w-9 h-9 rounded-full border border-[#DCE8E6] bg-white text-[#5B7472] flex items-center justify-center text-xs select-none">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="w-9 h-9 rounded-full bg-[#0C2B2E] border border-[#0C2B2E] text-white font-mono font-semibold text-xs flex items-center justify-center select-none">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Go to page {{ $page }}"
                                   class="w-9 h-9 rounded-full border border-[#DCE8E6] bg-white text-[#2A4446] font-mono font-medium text-xs hover:bg-[#EDF7F4] hover:border-[#0A6E63] hover:text-[#0C2B2E] flex items-center justify-center transition select-none">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"
                       class="w-9 h-9 rounded-full border border-[#DCE8E6] bg-white text-[#2A4446] hover:bg-[#EDF7F4] hover:border-[#0A6E63] hover:text-[#0C2B2E] flex items-center justify-center text-sm transition select-none">
                        &rsaquo;
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Next"
                          class="w-9 h-9 rounded-full border border-[#DCE8E6] bg-white text-[#5B7472]/40 flex items-center justify-center text-sm select-none cursor-default">
                        &rsaquo;
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
