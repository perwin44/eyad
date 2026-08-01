<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(100);

        $this->addMediaConversion('small')
            ->width(480);

        $this->addMediaConversion('large')
            ->width(1200);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, foreignKey: 'created_by');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(related: Department::class);
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(related: Category::class);
    }

    public function options(): HasManyThrough
    {
        return $this->hasManyThrough(
            VariationTypeOption::class, // Target model
            VariationType::class,       // Intermediate model
            'product_id',               // Foreign key on VariationType table
            'variation_type_id',        // Foreign key on Option table
            'id',                       // Local key on Product table
            'id'                        // Local key on VariationType table
        );
    }

    public function variationTypes(): HasMany
    {
        return $this->hasMany(VariationType::class);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class,'product_id');
    }

    public function getPriceForOptions($optionIds = [])
    {
        $optionIds = array_values($optionIds);
        sort($optionIds);
        
        foreach ($this->variations as $variation) {
            $a = $variation->variation_type_option_ids;
            sort($a);
            
            if ($optionIds == $a) {
                return $variation->price !== null ? $variation->price : $this->price;
            }
        }
        
        return $this->price;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getImageForOptions(array $optionIds = null)
    {
        if ($optionIds) {
            $optionIds = array_values($optionIds);
            sort($optionIds);

            $options = VariationTypeOption::whereIn('id', $optionIds)->get();

            foreach ($options as $option) {
                $image = $option->getFirstMediaUrl('images', 'small');
                if ($image) {
                    return $image;
                }
            }
        }

        return $this->getFirstMediaUrl('images', 'small');
    }

    public function getPriceForFirstOptions(): float
    {
        $firstOptions = $this->getFirstOptionsMap();

        if ($firstOptions) {
            return $this->getPriceForOptions($firstOptions);
        }

        return $this->price;
    }

    public function getFirstImageUrl($collectionName = 'images', $conversion = 'small'): string
    {
        if ($this->options->count() > 0) {
            foreach ($this->options as $option) {
                $imageUrl = $option->getFirstMediaUrl($collectionName, $conversion);
                if ($imageUrl) {
                    return $imageUrl;
                }
            }
        }

        return $this->getFirstMediaUrl($collectionName, $conversion);
    }   

    public function getImages()
    {
        if ($this->options->count() > 0) {
            foreach ($this->options as $option) {
                /** @var VariationTypeOption $option */
                $images = $option->getMedia('images');
                if ($images) {
                    return $images;
                }
            }
        }

        return $this->getMedia('images');
    }

  public function getFirstOptionsMap(): array
{
    return $this->variationTypes
        ->mapWithKeys(fn ($type) => [
            $type->id => $type->options->first()?->id
        ])
        ->filter()
        ->toArray();
}

    public function getImagesForOptions(array $optionIds = null)
    {
        if ($optionIds) {
            $optionIds = array_values($optionIds);
            $options = VariationTypeOption::whereIn( 'id', $optionIds)->get();

            foreach ($options as $option) {
                $images = $option->getMedia('images');
                if ($images) {
                    return $images;
                }
            }
        }
        return $this->getMedia('images');
    }

    public function getAllVariationImages()
    {
        $images = collect();
        
        // Add main product images
        $images = $images->merge($this->getMedia('images'));
        
        // Add images from variation options
        foreach ($this->options as $option) {
            $optionImages = $option->getMedia('images');
            if ($optionImages && $optionImages->count() > 0) {
                $images = $images->merge($optionImages);
            }
        }
        
        // Remove duplicates (if same image appears multiple times)
        return $images->unique('id');
    }

    // NEW HELPER: Map images to associated option ID and price for JS data attributes
    public function getImageOptionMapping()
    {
        $mapping = [];
        
        // Main product image (no option, base price)
        $mainImageUrl = $this->getFirstMediaUrl('images', 'small');
        if ($mainImageUrl) {
            $mapping[$mainImageUrl] = [
                'option_id' => null,
                'price' => $this->price
            ];
        }
        
        // Variation option images
        foreach ($this->options as $option) {
            $optionImages = $option->getMedia('images');
            foreach ($optionImages as $image) {
                $imageUrl = $image->getUrl('small');
                if ($imageUrl) {
                    $matchedVariation = $this->getMatchedVariation([$option->id]);
                    $price = $matchedVariation?->price ?? $this->price;
                    
                    $mapping[$imageUrl] = [
                        'option_id' => $option->id,
                        'price' => $price
                    ];
                }
            }
        }
        
        return $mapping;
    }

    public function getOnlyVariationImages()
    {
        $images = collect();
        
        // Get ONLY images from variation options (NOT main product images)
        foreach ($this->options as $option) {
            $optionImages = $option->getMedia('images');
            if ($optionImages && $optionImages->count() > 0) {
                $images = $images->merge($optionImages);
            }
        }
        
        // Remove duplicates
        return $images->unique('id');
    }

    public function getVariationTypeByName(string $name): ?VariationType
    {
        return $this->variationTypes->firstWhere('name', $name);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /** Check if product have discount */
    public function hasDiscount(): bool
    {
        return $this->offer_price && $this->offer_price < $this->price;
    }

    public function finalPrice(): float
    {
        $base = $this->getPriceForFirstOptions();

        if ($this->hasDiscount()) {
            return $this->offer_price;
        }

        return $base;
    }

    public function originalPrice(): ?float
    {
        if ($this->hasDiscount()) {
            return $this->getPriceForFirstOptions();
        }

        return null;
    }

    public function calculateDiscountPercent($originalPrice, $discountPrice)
    {
        $discountAmount = $originalPrice - $discountPrice;
        $discountPercent = ($discountAmount / $originalPrice) * 100;

        return round($discountPercent);
    }
    public function discountPercent(): int
    {
        if (!$this->hasDiscount()) {
            return 0;
        }

        $discountAmount = $this->price - $this->offer_price;
        return round(($discountAmount / $this->price) * 100);
    }

    public function getMatchedVariation(?array $optionIds)
    {
        if (empty($optionIds)) {
            return null;
        }

         // Normalize: wrap single value in array
        if (!is_array($optionIds)) {
            $optionIds = [(int) $optionIds];
        }

        sort($optionIds);

        return $this->variations->first(function ($variation) use ($optionIds) {
            $ids = $variation->variation_type_option_ids;

            if (is_string($ids)) {
                $ids = json_decode($ids, true);
            }

            sort($ids);

            return $ids === $optionIds;
        });
    }
}

