<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    public function Category(): BelongsTo
    {

        return $this->belongsTo(Category::class, 'category_id');
    }
}

