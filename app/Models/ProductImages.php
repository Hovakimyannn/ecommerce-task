<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImages extends Model
{
    public const IMAGE_DIRECTORY = 'products';

    use HasFactory;

    protected $fillable = [
        'product_id',
        'path',
    ];

    public $timestamps = false;

    /**
     * @return Attribute
     */
    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->path ? Storage::url(self::IMAGE_DIRECTORY .'/' . $this->path) : null
        );
    }

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
