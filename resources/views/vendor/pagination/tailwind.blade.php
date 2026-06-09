@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between mt-6">

        {{-- Mobile: Prev / Next only --}}
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-400 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg cursor-not-allowed">
                &laquo; Prev
            </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    &laquo; Prev
                </a>
            @endif

            <span class="text-sm text-slate-600 dark:text-slate-400 self-center">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    Next &raquo;
                </a>
            @else
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-400 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg cursor-not-allowed">
                Next &raquo;
            </span>
            @endif
        </div>

        {{-- Desktop: full page numbers --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                Showing
                <span class="font-semibold text-slate-900 dark:text-white">{{ $paginator->firstItem() }}</span>
                to
                <span class="font-semibold text-slate-900 dark:text-white">{{ $paginator->lastItem() }}</span>
                of
                <span class="font-semibold text-slate-900 dark:text-white">{{ $paginator->total() }}</span>
                results
            </p>

            <div class="flex items-center gap-1">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center justify-center w-9 h-9 text-sm text-slate-400 border border-slate-200 dark:border-slate-700 rounded-lg cursor-not-allowed bg-white dark:bg-slate-800">
                    &laquo;
                </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                       class="inline-flex items-center justify-center w-9 h-9 text-sm text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/20 hover:border-orange-300 hover:text-orange-600 transition-colors bg-white dark:bg-slate-800">
                        &laquo;
                    </a>
                @endif

                {{-- Page numbers --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="inline-flex items-center justify-center w-9 h-9 text-sm text-slate-400 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800">
                        {{ $element }}
                    </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="inline-flex items-center justify-center w-9 h-9 text-sm font-semibold text-white bg-orange-600 border border-orange-600 rounded-lg">
                                {{ $page }}
                            </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex items-center justify-center w-9 h-9 text-sm text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/20 hover:border-orange-300 hover:text-orange-600 transition-colors bg-white dark:bg-slate-800">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                       class="inline-flex items-center justify-center w-9 h-9 text-sm text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-orange-50 dark:hover:bg-orange-900/20 hover:border-orange-300 hover:text-orange-600 transition-colors bg-white dark:bg-slate-800">
                        &raquo;
                    </a>
                @else
                    <span class="inline-flex items-center justify-center w-9 h-9 text-sm text-slate-400 border border-slate-200 dark:border-slate-700 rounded-lg cursor-not-allowed bg-white dark:bg-slate-800">
                    &raquo;
                </span>
                @endif
            </div>
        </div>

    </nav>
@endif
