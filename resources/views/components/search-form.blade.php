@props([
    'searchPlaceholder' => 'Search...',
    'searchValue' => '',
    'filters' => [],
    'showClearButton' => true
])

<form method="get">
    <div class="row g-2">
        <!-- Search Input -->
        <div class="col-md-4 col-xl-5">
            <div class="input-group input-group-joined">
                <span class="input-group-text">
                    <i class="fas fa-fw fa-magnifying-glass"></i>
                </span>
                <input type="text"
                       class="form-control ps-0"
                       id="search"
                       name="search"
                       placeholder="{{ $searchPlaceholder }}"
                       value="{{ $searchValue }}">
            </div>
        </div>

        <!-- Dynamic Filters -->
        @foreach($filters as $filter)
            <div class="col-md-4 col-xl-3">
                @if(isset($filter['type']) && $filter['type'] === 'select')
                    <select id="{{ $filter['name'] }}"
                            name="{{ $filter['name'] }}"
                            class="form-control">
                        <option value="">{{ $filter['placeholder'] ?? 'All ' . ucfirst($filter['name']) }}</option>
                        @foreach($filter['options'] as $value => $title)
                            <option value="{{ $value }}"
                                    {{ request($filter['name']) == $value ? 'selected' : '' }}>
                                {{ $title }}
                            </option>
                        @endforeach
                    </select>
                @elseif(isset($filter['type']) && $filter['type'] === 'text')
                    <input type="text"
                           class="form-control"
                           id="{{ $filter['name'] }}"
                           name="{{ $filter['name'] }}"
                           placeholder="{{ $filter['placeholder'] ?? ucfirst($filter['name']) }}"
                           value="{{ request($filter['name']) }}">
                @endif
            </div>
        @endforeach

        <!-- Action Buttons -->
        <div class="col-md-4 col-xl-2">
            <div class="d-flex gap-1">
                <button type="submit" class="btn btn-primary-soft flex-fill" title="Search">
                    <i class="fas fa-fw fa-search me-1"></i>Search
                </button>
                @if($showClearButton)
                    <a href="{{ url()->current() }}" class="btn btn-primary-soft flex-fill" title="Clear">
                        <i class="fas fa-fw fa-times me-1"></i>Clear
                    </a>
                @endif
            </div>
        </div>
    </div>
</form>
