<div class="grid grid-cols-3 w-full">
    <div class="flex items-center justify-between w-full py-3 bg-white">
        <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-600">
                {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} de {{ $paginator->total() }}
            </span>
            <div class="relative inline-block text-left">
                <select
                    @if(empty($ajaxTarget)) onchange="changePerPage(this.value)" @endif
                    class="block w-full py-1 pl-3 pr-8 text-sm text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                >
                    @foreach([5, 10, 20] as $perPage)
                        <option value="{{ $perPage }}" {{ (request('per_page') == $perPage || (!request()->has('per_page') && $perPage == 10)) ? 'selected' : '' }}>
                            {{ $perPage }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    @if ($paginator->hasPages())
        <nav aria-label="Page navigation" class="flex items-center justify-center">
            <ul class="inline-flex items-center -space-x-px">
                @if ($paginator->onFirstPage())
                    <li aria-disabled="true" class="h-10 w-10">
                        <span class="block px-3 py-2 ml-0 leading-tight text-gray-300 bg-white rounded-l-lg"><</span>
                    </li>
                @else
                    <li class="h-10 w-10">
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="block px-3 py-2 ml-0 leading-tight text-gray-600 bg-white rounded-l-lg hover:bg-gray-100 hover:text-gray-700"><</a>
                    </li>
                @endif

                @php
                    $start = max($paginator->currentPage() - 1, 1);
                    $end = min($start + 2, $paginator->lastPage());
                    if ($end - $start < 2 && $paginator->lastPage() >= 3) {
                        $start = max($end - 2, 1);
                    }
                @endphp

                @for ($i = $start; $i <= $end; $i++)
                    @if ($i == $paginator->currentPage())
                        <li aria-current="page" class="h-10 w-10">
                            <span class="block z-10 px-3 py-2 leading-tight text-gray-700 bg-gray-100 text-center rounded-md">{{ $i }}</span>
                        </li>
                    @else
                        <li class="h-10 w-10">
                            <a href="{{ $paginator->url($i) }}" class="block px-3 py-2 leading-tight text-gray-600 bg-white hover:bg-gray-100 hover:text-gray-700">{{ $i }}</a>
                        </li>
                    @endif
                @endfor

                @if ($paginator->hasMorePages())
                    <li class="h-10 w-10">
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="block px-3 py-2 leading-tight text-gray-600 bg-white rounded-r-lg hover:bg-gray-100 hover:text-gray-700">></a>
                    </li>
                @else
                    <li aria-disabled="true" class="h-10 w-10">
                        <span class="block px-3 py-2 leading-tight text-gray-300 bg-white rounded-r-lg">></span>
                    </li>
                @endif
            </ul>
        </nav>
    @endif
</div>

@once
    @push('scripts')
        <script>
            function changePerPage(value) {
                const url = new (window.URL || URL)(window.location.href);
                url.searchParams.set('per_page', value);
                url.searchParams.set('page', 1);
                window.location.href = url.href;
            }
        </script>
    @endpush
@endonce
