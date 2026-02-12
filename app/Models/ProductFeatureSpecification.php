<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductFeatureSpecification extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function productFeature()
    {
        return $this->belongsTo(ProductFeature::class, 'product_feature_id');
    }
}
