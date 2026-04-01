<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tbl_services extends Model
{
    protected $table = 'tbl_services';
    protected $fillable = ['caption', 'content', 'short_description', 'icon','slug','sort_order'];

    public function images()
    {
        return $this->hasMany(ServiceImage::class, 'service_id');
    }
}
