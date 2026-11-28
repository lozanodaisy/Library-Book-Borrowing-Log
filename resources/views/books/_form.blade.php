@foreach ([
    'title' => 'Title',
    'author' => 'Author',
    'isbn' => 'ISBN',
    'category' => 'Category',
    'copies_available' => 'Copies Available',
] as $field => $label)
    <div class="mb-3">
        <label class="form-label">{{ $label }}</label>
        <input type="{{ $field === 'copies_available' ? 'number' : 'text' }}"
               name="{{ $field }}"
               value="{{ old($field, $book->$field ?? ($field === 'copies_available' ? 1 : '')) }}"
               class="form-control @error($field) is-invalid @enderror">
        @error($field)
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<button class="btn btn-primary">Save</button>
<a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>