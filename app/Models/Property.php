<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id','title','slug','description','listing_type','property_type','status',
        'address','city','state','country','zip_code','latitude','longitude',
        'price','currency','price_per_sqm','price_negotiable',
        'bedrooms','bathrooms','surface_area','land_area','floor_number','total_floors',
        'parking_spaces','construction_year','energy_class','ges_class',
        'features','cover_image','images','virtual_tour_url','video_url',
        'is_featured','views_count','favorites_count','published_at',
    ];

    protected $casts = [
        'features'        => 'array',
        'images'          => 'array',
        'price'           => 'decimal:2',
        'price_per_sqm'   => 'decimal:2',
        'surface_area'    => 'decimal:2',
        'land_area'       => 'decimal:2',
        'price_negotiable' => 'boolean',
        'is_featured'     => 'boolean',
        'published_at'    => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $p) {
            if (empty($p->slug)) {
                $p->slug = Str::slug($p->title) . '-' . Str::random(6);
            }
            if ($p->surface_area && $p->price) {
                $p->price_per_sqm = round($p->price / $p->surface_area, 2);
            }
        });
        static::updating(function (self $p) {
            if ($p->isDirty(['price', 'surface_area']) && $p->surface_area) {
                $p->price_per_sqm = round($p->price / $p->surface_area, 2);
            }
        });
    }

    // ── Relationships ────────────────────────────────────────────
    public function owner()       { return $this->belongsTo(User::class, 'user_id'); }
    public function rentalDetail(){ return $this->hasOne(RentalDetail::class); }
    public function inquiries()   { return $this->hasMany(Inquiry::class); }
    public function visits()      { return $this->hasMany(Visit::class); }
    public function favoritedBy() { return $this->belongsToMany(User::class, 'favorites')->withTimestamps(); }

    // ── Scopes ───────────────────────────────────────────────────
    public function scopeActive(Builder $q): Builder   { return $q->where('status', 'active')->whereNotNull('published_at'); }
    public function scopeFeatured(Builder $q): Builder { return $q->where('is_featured', true); }
    public function scopeForSale(Builder $q): Builder  { return $q->where('listing_type', 'sale'); }
    public function scopeForRent(Builder $q): Builder  { return $q->where('listing_type', 'rental'); }

    public function scopeWithFilters(Builder $q, array $f): Builder
    {
        if (!empty($f['listing_type']))  $q->where('listing_type',  $f['listing_type']);
        if (!empty($f['property_type'])) $q->where('property_type', $f['property_type']);
        if (!empty($f['country']))       $q->where('country', $f['country']);
        if (!empty($f['city']))          $q->where('city', 'like', "%{$f['city']}%");
        if (!empty($f['min_price']))     $q->where('price', '>=', $f['min_price']);
        if (!empty($f['max_price']))     $q->where('price', '<=', $f['max_price']);
        if (!empty($f['min_surface']))   $q->where('surface_area', '>=', $f['min_surface']);
        if (!empty($f['max_surface']))   $q->where('surface_area', '<=', $f['max_surface']);
        if (!empty($f['bedrooms']))      $q->where('bedrooms', '>=', $f['bedrooms']);
        if (!empty($f['energy_class']))  $q->where('energy_class', $f['energy_class']);
        return $q;
    }

    // ── Accessors ────────────────────────────────────────────────

    /**
     * Resolve a raw stored path or external URL to a usable URL.
     * Seeded properties use full https:// Unsplash URLs — those pass through.
     * Uploaded files are stored as relative paths — those get asset('storage/...').
     */
    private function resolveImageUrl(?string $path): ?string
    {
        if (!$path) return null;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return asset('storage/' . ltrim($path, '/'));
    }

    /**
     * Returns all gallery images as fully resolved URLs.
     * Deduplicates and filters nulls.
     */
    public function getGalleryImagesAttribute(): array
    {
        $paths = array_filter(
            array_merge([$this->cover_image], (array) $this->images)
        );

        return array_values(array_unique(
            array_filter(array_map(fn ($p) => $this->resolveImageUrl($p), $paths))
        ));
    }

    /**
     * The primary image URL — always a valid, fully-resolved URL.
     * Falls back to null (no image) so blade can show a placeholder.
     */
    public function getMainImageAttribute(): ?string
    {
        return $this->resolveImageUrl($this->cover_image);
    }

    public function getFormattedPriceAttribute(): string
    {
        $sym = match($this->currency) {
            'EUR'   => '€',
            'USD'   => '$',
            'GBP'   => '£',
            'CHF'   => 'CHF',
            default => $this->currency,
        };
        return number_format($this->price, 0, ',', ' ') . ' ' . $sym;
    }

    public function getIsRentalAttribute(): bool  { return $this->listing_type === 'rental'; }
    public function getRouteKeyName(): string      { return 'slug'; }
    public function incrementViews(): void         { $this->increment('views_count'); }
    public function publish(): void                { $this->update(['status' => 'active', 'published_at' => now()]); }
    public function archive(): void                { $this->update(['status' => 'archived']); }
}