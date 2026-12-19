@props(['book', 'size' => ''])
{{-- Shows the uploaded cover, or a colourful placeholder with the first letter --}}
@if ($book->cover)
    <div class="cover {{ $size }}">
        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" loading="lazy">
    </div>
@else
    <div class="cover ph {{ $size }} g{{ $book->category_id ? $book->category_id % 6 : 6 }}">
        <span>{{ strtoupper(mb_substr($book->title, 0, 1)) }}</span>
    </div>
@endif
