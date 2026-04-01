<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbl_portfolios extends Model
{
    protected $fillable = ['category_id', 'caption', 'description', 'image','sort_order'];
    public function category()
    {
        return $this->belongsTo(Tbl_categories::class, 'category_id');
    }
}
