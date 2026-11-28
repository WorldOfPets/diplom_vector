<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'egg', 'source', 'found_at'])]
class EasterEggFind extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'egg' => 'integer',
            'found_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
