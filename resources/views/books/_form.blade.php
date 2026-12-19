{{-- Shared by create + edit. $book is only set when editing. --}}
<div class="upload">
    <div id="preview">
        @if (isset($book))
            <x-book-cover :book="$book" />
        @else
            <div class="cover ph g6"><span>?</span></div>
        @endif
    </div>
    <div style="flex:1">
        <label style="margin:0">{{ isset($book) ? 'New cover photo (leave empty to keep this one)' : 'Cover photo' }}
            <input type="file" name="cover" id="cover-input" accept="image/*">
        </label>
        @error('cover')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>
</div>

<label>Title
    <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" @error('title') aria-invalid="true" @enderror>
</label>
@error('title')
    <small class="error">{{ $message }}</small>
@enderror

<label>Author
    <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" @error('author') aria-invalid="true" @enderror>
</label>
@error('author')
    <small class="error">{{ $message }}</small>
@enderror

<div class="form-grid">
    <div>
        <label>Year
            <input type="text" name="year" value="{{ old('year', $book->year ?? '') }}" @error('year') aria-invalid="true" @enderror>
        </label>
        @error('year')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>
    <div>
        <label>Category
            <select name="category_id">
                <option value="">-- Choose a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id ?? null) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        @error('category_id')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        // live preview of the chosen cover photo
        document.getElementById('cover-input').addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            document.getElementById('preview').innerHTML =
                '<div class="cover"><img src="' + URL.createObjectURL(file) + '" alt="preview"></div>';
        });
    </script>
@endpush
