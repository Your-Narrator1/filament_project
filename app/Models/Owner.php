<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Owner extends Model
{
    protected $fillable = [
        'name',
        'contact_number',
        'address',
        'active',
    ];

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class);
    }
}
