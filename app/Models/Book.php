<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'publisher',
        'publish_year',
        'copies',
        'available_copies',
    ];

    protected function casts(): array
    {
        return [
            'publish_year' => 'integer',
            'copies' => 'integer',
            'available_copies' => 'integer',
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
