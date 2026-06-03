<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Gate;

class Product extends Model
{
    use Hasfactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'media_id',
    ];

    protected $with = ['media'];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'created_at' => 'datetime:Y.m.d. H:i:s',
        'updated_at' => 'datetime:Y.m.d. H:i:s',
    ];

    public function isEditableBy(User $user): bool
    {
        return Gate::forUser($user)->allows('update-product', $this);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id', 'id');
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'media_id', 'id');
    }

    public function unitPrice(): string
    {
        return number_format($this->price, 2, ',', ' ');

        // return Number::format($this->price, 2);
    }

    public function getImageUrl()
    {
        $media = $this->image()->first();

        return $media !== null ?
            asset("resources/images/products/$media->custom_file_name.$media->file_extension") :
            asset('resources/images/products/no-product-image.png');
    }

    public function getImagePath()
    {
        if ($this->image !== null) {
            return "resources/images/products/$this->image";
        }

        $media = $this->media;

        return $media !== null ?
            "resources/images/products/$media->custom_file_name.$media->file_extension" :
            'resources/images/products/no-product-image.png';
    }
}
