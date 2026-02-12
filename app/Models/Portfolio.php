<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(ProductSubCategory::class, 'sub_category_id');
    }

    public function galleries()
    {
        return $this->hasMany(PortfolioGallery::class, 'portfolio_id');
    }

    public function clients()
    {
        return $this->hasMany(PivotClient::class, 'portfolio_id');
    }

    public function view()
    {
        return $this->hasMany(PortfolioView::class, 'portfolio_id');
    }
}
