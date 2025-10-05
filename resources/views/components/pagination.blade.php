@props(['models', 'appends'])

@if($models->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted">
            Showing {{ $models->firstItem() }} to {{ $models->lastItem() }} of {{ $models->total() }} results
        </div>

        <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm mb-0">
                {{-- Previous Page Link --}}
                @if ($models->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">Previous</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $models->previousPageUrl() }}{{ $appends ? '&' . http_build_query($appends) : '' }}" rel="prev">Previous</a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($models->getUrlRange(1, $models->lastPage()) as $page => $url)
                    @if ($page == $models->currentPage())
                        <li class="page-item active" aria-current="page">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}{{ $appends ? '&' . http_build_query($appends) : '' }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($models->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $models->nextPageUrl() }}{{ $appends ? '&' . http_build_query($appends) : '' }}" rel="next">Next</a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">Next</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
@endif
