<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionLine extends Model
{
    protected $table = 'production_line';
    protected $primaryKey = 'production_line_id';
    public $timestamps = false;
    protected $fillable = ['created', 'createdby', 'updated', 'updatedby', 'isactive', 'name', 'description'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'production_line_id', 'production_line_id');
    }
}
