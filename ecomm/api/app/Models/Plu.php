<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plu extends Model
{
    /** @use HasFactory<\Database\Factories\ProductsFactory> */
    use HasFactory,
        HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'price',
        'sku',
        'slug',
        'stock',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'integer'
        ];
    }

    public function orderDetails()
    {
        return $this->morphedByMany(
            OrderDetail::class,
            'model',
            'model_has_plus',
            'plu_id',
            'model_id',
        );
    }

    public function products()
    {
        return $this->morphedByMany(
            Product::class,
            'model',
            'model_has_plus',
            'plu_id',
            'model_id',
        );
    }

    public function productVariants()
    {
        return $this->morphedByMany(
            ProductVariant::class,
            'model',
            'model_has_plus',
            'plu_id',
            'model_id',
        );
    }

    #[Scope]
    public function whereHasVariantsKeyValue(Builder $query, $value)
    {
        foreach ($value as $k => $v) {
            $query->whereHas(
                'productVariants',
                function (Builder $q) use ($k, $v) {
                    $q->where('key', '=', $k)->where('value', '=', $v);
                }
            );
        }

        return $query;
    }
}
