<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsType extends Model
{
    use HasFactory;

    protected $fillable = ['news_type_name'];

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }
}
