<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioStrenght extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function portfolio()
    {
        return $this->belongsTo(Product::class, 'portfolio_id');
    }
}
