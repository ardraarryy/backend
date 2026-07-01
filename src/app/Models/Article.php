<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'type',
        'status',
        'is_featured',
        'is_breaking',
        'is_trending',
        'views',
        'published_at',
        'release_date',
        'trailer_url',
        'director',
        'producer',
        'duration',
        'rating',
        'cast',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_breaking' => 'boolean',
        'is_trending' => 'boolean',
        'views' => 'integer',
        'published_at' => 'datetime',
        'release_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============ SCOPES ============
    
    /**
     * Scope untuk artikel yang sudah dipublikasikan
     * Status = published, published_at tidak null, dan sudah <= sekarang
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
    
    /**
     * Scope untuk tipe artikel biasa
     */
    public function scopeArticle($query)
    {
        return $query->where('type', 'article');
    }
    
    /**
     * Scope untuk tipe rilis film
     */
    public function scopeRelease($query)
    {
        return $query->where('type', 'release');
    }
    
    /**
     * Scope untuk artikel yang sudah dipublish dan type article
     * Shortcut untuk kombinasi yang sering dipakai
     */
    public function scopePublishedArticles($query)
    {
        return $query->published()->article();
    }
    
    /**
     * Scope untuk artikel yang sudah dipublish dan type release
     */
    public function scopePublishedReleases($query)
    {
        return $query->published()->release();
    }

    // ============ RELATIONSHIPS ============

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('status', 'approved');
    }

    // ============ ACCESSORS ============
    
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(storage_path('app/public/' . $this->image))) {
            return asset('storage/' . $this->image);
        }
        
        return 'https://placehold.co/800x450/1a1a2e/ffffff?text=No+Image';
    }
    
    public function getFormattedViewsAttribute(): string
    {
        if ($this->views >= 1000000) {
            return number_format($this->views / 1000000, 1) . 'M';
        }
        if ($this->views >= 1000) {
            return number_format($this->views / 1000, 1) . 'K';
        }
        return (string) $this->views;
    }

    // ============ BOOT METHOD ============
    
    protected static function booted()
    {
        // Auto-set published_at when status changes to published
        static::saving(function ($article) {
            if ($article->status === 'published' && is_null($article->published_at)) {
                $article->published_at = now();
            }
            
            // Set default type if not set
            if (is_null($article->type)) {
                $article->type = 'article';
            }
            
            // Generate excerpt from content if not provided
            if (empty($article->excerpt) && !empty($article->content)) {
                $article->excerpt = strip_tags(substr($article->content, 0, 200)) . '...';
            }
        });
    }
}
