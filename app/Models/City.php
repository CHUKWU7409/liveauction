<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class City extends Model
{
   protected $fillable = ['name', 'state', 'slug', 'is_active'];

protected function casts(): array
{
    return ['is_active' => 'boolean'];
}
public function users(): HasMany
{
    return $this->hasMany(User::class);
}

public function listings(): HasMany
{
    return $this->hasMany(Listing::class);
}

}
