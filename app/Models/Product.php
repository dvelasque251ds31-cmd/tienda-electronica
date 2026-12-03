<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public const GARANTIAS = [
        0  => 'Sin garantía',
        3  => '3 meses',
        6  => '6 meses',
        12 => '12 meses (1 año)',
        24 => '24 meses (2 años)',
        36 => '36 meses (3 años)',
    ];

    protected $fillable = [
        'category_id',
        'brand_id',
        'sku',
        'name',
        'model',
        'description',
        'purchase_price',
        'sale_price',
        'stock',
        'min_stock',
        'warranty_months',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price'  => 'decimal:2',
            'sale_price'      => 'decimal:2',
            'stock'           => 'integer',
            'min_stock'       => 'integer',
            'warranty_months' => 'integer',
            'is_active'       => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeDeCategoria(Builder $query, ?string $categoryId): Builder
    {
        return $query->when($categoryId, fn ($q, $id) => $q->where('category_id', $id));
    }

    public function scopeDeMarca(Builder $query, ?string $brandId): Builder
    {
        return $query->when($brandId, fn ($q, $id) => $q->where('brand_id', $id));
    }

    public function scopeStockBajo(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
}