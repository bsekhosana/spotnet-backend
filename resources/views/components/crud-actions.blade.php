@props(['model'])

@php
    $modelClass = get_class($model);
    $modelName = strtolower(class_basename($modelClass));
    $pluralModelName = Str::plural($modelName);
@endphp

<div class="btn-group" role="group">
    <!-- Show Button -->
    @if(Route::has("admin.{$pluralModelName}.show"))
        <a href="{{ route("admin.{$pluralModelName}.show", $model) }}"
           class="btn btn-sm btn-outline-primary"
           title="View {{ Str::title($modelName) }}">
            <i class="fas fa-eye"></i>
        </a>
    @endif

    <!-- Edit Button -->
    @if(Route::has("admin.{$pluralModelName}.edit"))
        <a href="{{ route("admin.{$pluralModelName}.edit", $model) }}"
           class="btn btn-sm btn-outline-warning"
           title="Edit {{ Str::title($modelName) }}">
            <i class="fas fa-edit"></i>
        </a>
    @endif

    <!-- Delete Button -->
    @if(Route::has("admin.{$pluralModelName}.destroy"))
        <button type="button"
                class="btn btn-sm btn-outline-danger"
                title="Delete {{ Str::title($modelName) }}"
                onclick="confirmDelete('{{ route("admin.{$pluralModelName}.destroy", $model) }}', '{{ Str::title($modelName) }}')">
            <i class="fas fa-trash"></i>
        </button>
    @endif
</div>

<script>
function confirmDelete(url, modelName) {
    if (confirm(`Are you sure you want to delete this ${modelName}? This action cannot be undone.`)) {
        // Create a form to submit the DELETE request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add method spoofing for DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);

        // Submit the form
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
