<?php

namespace App\Models;

use Illuminate\Database\Eloquent\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = ['customer_name', 'sale_date'];

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
