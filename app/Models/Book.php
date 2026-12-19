<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id'];

    /** Columns the "Sort by" dropdown is allowed to use. */
    public const SORTS = [
        'title'  => ['Title (A-Z)', 'title', 'asc'],
        'author' => ['Author (A-Z)', 'author', 'asc'],
        'newest' => ['Recently added', 'id', 'desc'],
        'year_desc' => ['Year (newest first)', 'year', 'desc'],
        'year_asc'  => ['Year (oldest first)', 'year', 'asc'],
    ];

    /**
     * Full URL of the cover. Sample covers live in public/images/covers,
     * uploaded ones are in storage/app/public/covers.
     */
    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover) {
            return null;
        }

        return str_starts_with($this->cover, 'images/')
            ? asset($this->cover)
            : asset('storage/' . $this->cover);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * One place for every filter on the Books page, so the table view,
     * the grid view and the CSV export all behave exactly the same.
     */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            // search (grouped, so it never breaks the other filters)
            ->when($f['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            // "show only" one category ("none" = books with no category)
            ->when($f['category'] ?? null, function ($q, $category) {
                $category === 'none'
                    ? $q->whereNull('category_id')
                    : $q->where('category_id', $category);
            })
            // "hide" one or more categories, e.g. filter out Fiction
            ->when(! empty($f['exclude']), function ($q) use ($f) {
                $q->where(function ($q) use ($f) {
                    $q->whereNull('category_id')
                        ->orWhereNotIn('category_id', $f['exclude']);
                });
            })
            ->when($f['year_from'] ?? null, fn ($q, $y) => $q->where('year', '>=', $y))
            ->when($f['year_to'] ?? null, fn ($q, $y) => $q->where('year', '<=', $y))
            ->when(($f['cover'] ?? null) === 'with', fn ($q) => $q->whereNotNull('cover'))
            ->when(($f['cover'] ?? null) === 'without', fn ($q) => $q->whereNull('cover'));
    }

    public function scopeSortBy(Builder $query, ?string $sort): Builder
    {
        [, $column, $direction] = self::SORTS[$sort] ?? self::SORTS['title'];

        return $query->orderBy($column, $direction)->orderBy('id');
    }
}
